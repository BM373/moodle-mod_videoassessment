<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace mod_videoassessment;

/**
 * A video file that a phone sends in pieces.
 *
 * Phones lose the connection during a long upload: the screen locks, the
 * learner switches to another app, or the network changes. When the whole
 * file goes in one request, a 50 MB video then starts again from nothing.
 * In pieces, the upload goes on from the last piece the server has.
 *
 * The pieces are appended to
 * `<tempdir>/videoassessment/<cmid>/chunks/<userid>-<uploadid>.part`. When the
 * last one is in, the upload form is submitted without the file and
 * {@see finish()} moves the joined file to where the upload handler expects it.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class chunked_upload {
    /** @var int Largest piece asked for: a few seconds of a phone's upload speed. */
    public const CHUNK_SIZE = 4194304;

    /** @var int Smallest piece asked for, however low the PHP limits are. */
    public const MIN_CHUNK_SIZE = 262144;

    /** @var int Room left in a request for the form fields around the piece. */
    private const REQUEST_OVERHEAD = 65536;

    /** @var int Pieces of an abandoned upload are removed after this many seconds. */
    public const STALE_AFTER = DAYSECS;

    /** @var int Seconds a repeated submission waits for the first one to be saved. */
    private const SAVE_WAIT = 120;

    /** @var int Course module id. */
    private $cmid;

    /** @var int The user who uploads. */
    private $userid;

    /** @var string Random id the browser gives the upload. */
    private $uploadid;

    /** @var int Largest file allowed, 0 for no limit. */
    private $maxbytes;

    /** @var \core\lock\lock|null Held while the video is saved. */
    private $lock = null;

    /**
     * Constructor.
     *
     * @param int $cmid Course module id.
     * @param int $userid The user who uploads.
     * @param string $uploadid Random id the browser gives the upload (16 to 64 letters and digits).
     * @param int $maxbytes Largest file allowed, 0 for no limit.
     * @throws \moodle_exception If the upload id is not valid.
     */
    public function __construct(int $cmid, int $userid, string $uploadid, int $maxbytes) {
        if (!preg_match('/^[A-Za-z0-9]{16,64}$/', $uploadid)) {
            throw new \moodle_exception('invaliduploadedfile', 'videoassessment');
        }
        $this->cmid = $cmid;
        $this->userid = $userid;
        $this->uploadid = $uploadid;
        $this->maxbytes = max(0, $maxbytes);
    }

    /**
     * The upload of a user in an activity, limited as the upload form limits files.
     *
     * @param \stdClass|\cm_info $cm Course module.
     * @param \stdClass $course Course.
     * @param \stdClass $user The user who uploads.
     * @param string $uploadid Random id the browser gives the upload.
     * @return self
     */
    public static function for_user($cm, \stdClass $course, \stdClass $user, string $uploadid): self {
        return new self((int)$cm->id, (int)$user->id, $uploadid, self::max_bytes($cm, $course, $user));
    }

    /**
     * Largest video file a user may upload to the activity.
     *
     * The same limit as the file picker on a computer: the site's, the course's
     * and PHP's, unless the user may ignore file size limits.
     *
     * @param \stdClass|\cm_info $cm Course module.
     * @param \stdClass $course Course.
     * @param \stdClass $user The user.
     * @return int Bytes, 0 for no limit.
     */
    public static function max_bytes($cm, \stdClass $course, \stdClass $user): int {
        global $CFG;
        $max = get_user_max_upload_file_size(
            \context_module::instance($cm->id),
            $CFG->maxbytes,
            $course->maxbytes,
            0,
            $user
        );
        return $max == USER_CAN_IGNORE_FILE_SIZE_LIMITS ? 0 : (int)$max;
    }

    /**
     * Size of the pieces the browser should send.
     *
     * At most {@see CHUNK_SIZE}, and small enough for PHP's upload_max_filesize
     * and post_max_size with the other form fields.
     *
     * @return int Bytes.
     */
    public static function chunk_bytes(): int {
        $phplimit = (int)get_max_upload_file_size();
        if ($phplimit <= 0) {
            return self::CHUNK_SIZE;
        }
        return max(self::MIN_CHUNK_SIZE, min(self::CHUNK_SIZE, $phplimit - self::REQUEST_OVERHEAD));
    }

    /**
     * Folder that holds the pieces of the activity's uploads.
     *
     * @param int $cmid Course module id.
     * @return string
     */
    private static function dir(int $cmid): string {
        return make_temp_directory('videoassessment/' . $cmid . '/chunks');
    }

    /**
     * File the pieces are joined in.
     *
     * @return string
     */
    private function path(): string {
        return self::dir($this->cmid) . '/' . $this->userid . '-' . $this->uploadid . '.part';
    }

    /**
     * File that records the answer to a finished upload.
     *
     * @return string
     */
    private function donepath(): string {
        return self::dir($this->cmid) . '/' . $this->userid . '-' . $this->uploadid . '.done';
    }

    /**
     * Bytes the server has so far.
     *
     * @return int
     */
    public function received(): int {
        $path = $this->path();
        clearstatcache(true, $path);
        return is_file($path) ? (int)filesize($path) : 0;
    }

    /**
     * Add a piece to the file.
     *
     * A piece is only added when it starts where the file ends. Otherwise the
     * browser sent it again after a lost answer, or skipped ahead, and the
     * returned size tells it where to go on from.
     *
     * @param int $offset Where the piece starts in the video file.
     * @param int $total Size of the whole video file.
     * @param string $piecepath The uploaded piece.
     * @return int Bytes the server has after this piece.
     * @throws \moodle_exception If the video is larger than allowed or the piece does not fit.
     */
    public function append(int $offset, int $total, string $piecepath): int {
        $this->check_total($total);
        if ($offset === 0) {
            self::remove_stale($this->cmid);
        }
        $path = $this->path();
        $file = fopen($path, 'c+b');
        if (!$file) {
            throw new \moodle_exception('invaliduploadedfile', 'videoassessment');
        }
        try {
            flock($file, LOCK_EX);
            fseek($file, 0, SEEK_END);
            $size = (int)ftell($file);
            if ($offset !== $size) {
                return $size;
            }
            $piecesize = (int)filesize($piecepath);
            if ($piecesize <= 0 || $size + $piecesize > $total) {
                throw new \moodle_exception('invaliduploadedfile', 'videoassessment');
            }
            $piece = fopen($piecepath, 'rb');
            stream_copy_to_stream($piece, $file);
            fclose($piece);
            fflush($file);
            return (int)ftell($file);
        } finally {
            flock($file, LOCK_UN);
            fclose($file);
        }
    }

    /**
     * Move the joined file to the activity's upload folder.
     *
     * @param int $total Size of the whole video file.
     * @param string $name The file's own name, for its extension.
     * @param \videoassessment_bulkupload $upload The activity's upload helper.
     * @return string Name of the file in `<tempdir>/upload/`.
     * @throws \moodle_exception If pieces are missing.
     */
    public function finish(int $total, string $name, \videoassessment_bulkupload $upload): string {
        $this->check_total($total);
        if ($total <= 0 || $this->received() !== $total) {
            throw new \moodle_exception('uploadincomplete', 'videoassessment');
        }
        $upload->create_temp_dirs();
        $tmpname = $upload->get_temp_name($name);
        if (!rename($this->path(), $upload->get_tempdir() . '/upload/' . $tmpname)) {
            throw new \moodle_exception('invaliduploadedfile', 'videoassessment');
        }
        return $tmpname;
    }

    /**
     * Hold the upload while its video is saved.
     *
     * The browser gives up waiting after a minute and submits the form again.
     * The second submission waits here until the first has saved the video,
     * then finds its answer with {@see self::done_response()}, instead of
     * finding the pieces already moved. The lock is released by
     * {@see self::mark_done()}, by {@see self::release()}, or when the request ends.
     *
     * @return void
     * @throws \moodle_exception If the first submission is still saving after the wait.
     */
    public function lock_for_saving(): void {
        if ($this->lock) {
            return;
        }
        $factory = \core\lock\lock_config::get_lock_factory('mod_videoassessment_upload');
        $lock = $factory->get_lock($this->cmid . '-' . $this->userid . '-' . $this->uploadid, self::SAVE_WAIT);
        if (!$lock) {
            throw new \moodle_exception('locktimeout');
        }
        $this->lock = $lock;
        \core_shutdown_manager::register_function([$this, 'release']);
    }

    /**
     * Release the lock taken by {@see self::lock_for_saving()}, if any.
     *
     * @return void
     */
    public function release(): void {
        if ($this->lock) {
            $this->lock->release();
            $this->lock = null;
        }
    }

    /**
     * Remember the answer to a finished upload, and release the lock.
     *
     * If the answer is lost on the way, the browser submits the form again,
     * and gets the same answer instead of a second video.
     *
     * @param string $response The JSON sent to the browser.
     * @return void
     */
    public function mark_done(string $response): void {
        file_put_contents($this->donepath(), $response);
        $this->release();
    }

    /**
     * The answer to an upload that is already finished.
     *
     * @return string|null The JSON sent the first time, or null if the upload is not finished.
     */
    public function done_response(): ?string {
        $path = $this->donepath();
        return is_file($path) ? (string)file_get_contents($path) : null;
    }

    /**
     * Refuse a video larger than the user may upload.
     *
     * @param int $total Size of the whole video file.
     * @return void
     * @throws \moodle_exception If it is too large.
     */
    public function check_total(int $total): void {
        if ($total < 0 || ($this->maxbytes > 0 && $total > $this->maxbytes)) {
            throw new \moodle_exception('uploadtoolarge', 'videoassessment', '', display_size($this->maxbytes));
        }
    }

    /**
     * Remove pieces and answers of uploads abandoned more than a day ago.
     *
     * Moodle's own clean-up removes temporary files after a week; videos are
     * large, so this happens sooner, whenever an upload starts.
     *
     * @param int $cmid Course module id.
     * @return int Number of files removed.
     */
    public static function remove_stale(int $cmid): int {
        $removed = 0;
        $before = time() - self::STALE_AFTER;
        foreach (glob(self::dir($cmid) . '/*') ?: [] as $path) {
            if (!preg_match('/\.(part|done)$/', $path) || filemtime($path) >= $before) {
                continue;
            }
            if (@unlink($path)) {
                $removed++;
            }
        }
        return $removed;
    }
}
