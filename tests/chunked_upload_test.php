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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/videoassessment/bulkupload/lib.php');

/**
 * Tests for the piece-by-piece upload from phones.
 *
 * Learners on iPhones could not upload videos of 20 to 60 MB: the single
 * request broke and the upload started again from nothing. These tests pin
 * how the pieces are joined, how a piece sent twice or out of place is
 * handled, and the limits.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_videoassessment\chunked_upload
 */
final class chunked_upload_test extends \advanced_testcase {
    /**
     * Write a piece to a temporary file, as PHP does with an uploaded file.
     *
     * @param string $content
     * @return string Path.
     */
    private function piece(string $content): string {
        $path = make_request_directory() . '/piece';
        file_put_contents($path, $content);
        return $path;
    }

    /**
     * An activity, for the folders and the limits.
     *
     * @param array $course Course settings.
     * @return array{course: \stdClass, cm: \stdClass}
     */
    private function activity(array $course = []): array {
        $course = $this->getDataGenerator()->create_course($course);
        $va = $this->getDataGenerator()->create_module('videoassessment', ['course' => $course->id]);
        $cm = get_coursemodule_from_instance('videoassessment', $va->id, $course->id, false, MUST_EXIST);
        return ['course' => $course, 'cm' => $cm];
    }

    /**
     * The pieces become the original file in the activity's upload folder.
     *
     * @return void
     */
    public function test_pieces_are_joined_into_the_upload_folder(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $video = random_string(1000) . "\0\xff" . random_string(500);
        $upload = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 0);

        $this->assertSame(0, $upload->received());
        $this->assertSame(400, $upload->append(0, strlen($video), $this->piece(substr($video, 0, 400))));
        $this->assertSame(800, $upload->append(400, strlen($video), $this->piece(substr($video, 400, 400))));
        $this->assertSame(strlen($video), $upload->append(800, strlen($video), $this->piece(substr($video, 800))));
        $this->assertSame(strlen($video), $upload->received());

        $helper = new \videoassessment_bulkupload((int)$cm->id);
        $tmpname = $upload->finish(strlen($video), 'IMG_0001.MOV', $helper);
        $this->assertMatchesRegularExpression('/^\d+\.MOV$/', $tmpname);
        $this->assertSame($video, file_get_contents($helper->get_tempdir() . '/upload/' . $tmpname));
        $this->assertSame(0, $upload->received(), 'The joined file is moved, not copied.');
    }

    /**
     * A piece sent again after its answer was lost is not added twice, and a
     * piece that skips ahead is not added; the answer says where to go on.
     *
     * @return void
     */
    public function test_repeated_or_skipped_pieces_are_not_added(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $upload = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 0);

        $this->assertSame(3, $upload->append(0, 9, $this->piece('abc')));
        $this->assertSame(3, $upload->append(0, 9, $this->piece('abc')), 'Sent again.');
        $this->assertSame(3, $upload->append(6, 9, $this->piece('ghi')), 'Skipped ahead.');
        $this->assertSame(6, $upload->append(3, 9, $this->piece('def')));
        $this->assertSame(9, $upload->append(6, 9, $this->piece('ghi')));

        $helper = new \videoassessment_bulkupload((int)$cm->id);
        $tmpname = $upload->finish(9, 'clip.mp4', $helper);
        $this->assertSame('abcdefghi', file_get_contents($helper->get_tempdir() . '/upload/' . $tmpname));
    }

    /**
     * Each user's upload is separate, even with the same id.
     *
     * @return void
     */
    public function test_uploads_of_different_users_are_separate(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $id = 'abcdef0123456789abcdef0123456789';
        (new chunked_upload((int)$cm->id, 7, $id, 0))->append(0, 6, $this->piece('abc'));
        $this->assertSame(0, (new chunked_upload((int)$cm->id, 8, $id, 0))->received());
    }

    /**
     * A file larger than allowed is refused before anything is written, and
     * a piece that goes past the announced size is refused.
     *
     * @return void
     */
    public function test_limits(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $upload = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 10);

        try {
            $upload->append(0, 11, $this->piece('a'));
            $this->fail('A file over the limit must be refused.');
        } catch (\moodle_exception $e) {
            $this->assertSame('uploadtoolarge', $e->errorcode);
        }
        $this->assertSame(0, $upload->received());

        $upload->append(0, 4, $this->piece('abc'));
        try {
            $upload->append(3, 4, $this->piece('de'));
            $this->fail('A piece past the end must be refused.');
        } catch (\moodle_exception $e) {
            $this->assertSame('invaliduploadedfile', $e->errorcode);
        }
        $this->assertSame(3, $upload->received());
    }

    /**
     * The form cannot be finished while pieces are missing.
     *
     * @return void
     */
    public function test_finish_needs_every_piece(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $upload = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 0);
        $upload->append(0, 6, $this->piece('abc'));
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('uploadincomplete', 'videoassessment'));
        $upload->finish(6, 'clip.mp4', new \videoassessment_bulkupload((int)$cm->id));
    }

    /**
     * A finished upload keeps its answer, so a repeated submission does not
     * make a second video.
     *
     * @return void
     */
    public function test_finished_upload_keeps_its_answer(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $upload = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 0);
        $this->assertNull($upload->done_response());
        $upload->mark_done('{"action":""}');
        $again = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 0);
        $this->assertSame('{"action":""}', $again->done_response());
    }

    /**
     * The lock held while a video is saved is released when the upload is
     * marked done, or on request; releasing twice does no harm.
     *
     * PHPUnit fails a test that leaves a lock unreleased.
     *
     * @return void
     */
    public function test_saving_lock_is_released(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $upload = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 0);
        $upload->lock_for_saving();
        $upload->lock_for_saving();
        $upload->mark_done('{"action":""}');
        $upload->release();

        $again = new chunked_upload((int)$cm->id, 7, 'abcdef0123456789abcdef0123456789', 0);
        $again->lock_for_saving();
        $this->assertSame('{"action":""}', $again->done_response());
        $again->release();
        $again->release();
    }

    /**
     * Upload ids come from the browser, so only plain ones are accepted.
     *
     * @dataProvider invalid_id_provider
     * @param string $id
     * @return void
     */
    public function test_invalid_upload_ids_are_refused(string $id): void {
        $this->expectException(\moodle_exception::class);
        new chunked_upload(1, 7, $id, 0);
    }

    /**
     * Upload ids that must be refused.
     *
     * @return array
     */
    public static function invalid_id_provider(): array {
        return [
            'empty' => [''],
            'too short' => ['abc123'],
            'path' => ['../../../../etc/passwd0000'],
            'too long' => [str_repeat('a', 65)],
        ];
    }

    /**
     * Pieces of an upload abandoned more than a day ago are removed when
     * another upload starts; recent ones stay.
     *
     * @return void
     */
    public function test_abandoned_pieces_are_removed(): void {
        $this->resetAfterTest();
        ['cm' => $cm] = $this->activity();
        $old = new chunked_upload((int)$cm->id, 7, 'old0123456789abcdef0123456789ab', 0);
        $recent = new chunked_upload((int)$cm->id, 8, 'new0123456789abcdef0123456789ab', 0);
        $old->append(0, 6, $this->piece('abc'));
        $old->mark_done('{}');
        $recent->append(0, 6, $this->piece('abc'));
        foreach (glob(make_temp_directory('videoassessment/' . $cm->id . '/chunks') . '/7-*') as $path) {
            touch($path, time() - chunked_upload::STALE_AFTER - 60);
        }

        $starting = new chunked_upload((int)$cm->id, 9, 'start123456789abcdef0123456789a', 0);
        $starting->append(0, 3, $this->piece('xyz'));

        $this->assertSame(0, $old->received());
        $this->assertNull($old->done_response());
        $this->assertSame(3, $recent->received());
    }

    /**
     * Pieces fit in one request under PHP's limits.
     *
     * @return void
     */
    public function test_piece_size_fits_php_limits(): void {
        $size = chunked_upload::chunk_bytes();
        $this->assertGreaterThanOrEqual(chunked_upload::MIN_CHUNK_SIZE, $size);
        $this->assertLessThanOrEqual(chunked_upload::CHUNK_SIZE, $size);
        $phplimit = get_max_upload_file_size();
        if ($phplimit > chunked_upload::MIN_CHUNK_SIZE * 2) {
            $this->assertLessThan($phplimit, $size);
        }
    }

    /**
     * The limit is the one the upload form uses: the course's maximum
     * upload size applies to learners.
     *
     * @return void
     */
    public function test_limit_follows_the_course(): void {
        $this->resetAfterTest();
        ['course' => $course, 'cm' => $cm] = $this->activity(['maxbytes' => 1048576]);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->assertSame(1048576, chunked_upload::max_bytes($cm, $course, $student));
        $upload = chunked_upload::for_user($cm, $course, $student, 'abcdef0123456789abcdef0123456789');
        $this->expectException(\moodle_exception::class);
        $upload->check_total(1048577);
    }

    /**
     * The phone form is accepted without the file once the pieces are on the
     * server; without pieces and without a file it is still refused.
     *
     * The form used to require the file on phones, so the final submission
     * of a piece-by-piece upload re-rendered the form and saved nothing.
     *
     * @return void
     */
    public function test_phone_form_accepts_submission_of_uploaded_pieces(): void {
        global $PAGE;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $record = $this->getDataGenerator()->create_module('videoassessment', [
            'course' => $course->id, 'allowyoutube' => 0, 'allowvideoupload' => 1, 'allowvideorecord' => 0,
        ]);
        $cm = get_coursemodule_from_instance('videoassessment', $record->id, $course->id, false, MUST_EXIST);
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'student'));
        \core_useragent::instance(true, 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) '
            . 'AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1');
        $this->assertTrue(va::uses_mobile_upload());
        $PAGE->set_url('/mod/videoassessment/view.php', ['id' => $cm->id]);
        $va = new va(\context_module::instance($cm->id), $cm, $course);
        $submit = ['id' => $cm->id, 'action' => 'upload', 'mobile' => 1, 'upload' => 0, 'timing' => 'before'];

        form\video_upload::mock_submit($submit + [
            'chunkupload' => 'abcdef0123456789abcdef0123456789', 'chunkname' => 'IMG_0001.MOV', 'chunktotal' => 10,
        ]);
        $this->assertNotNull((new form\video_upload(null, (object)['va' => $va]))->get_data());

        unset($_POST['chunkupload'], $_POST['chunkname'], $_POST['chunktotal']);
        form\video_upload::mock_submit($submit);
        $this->assertNull((new form\video_upload(null, (object)['va' => $va]))->get_data());
    }

    /**
     * The phone form loads the piece-by-piece upload, and the old upload of
     * the whole file in one request is gone.
     *
     * @return void
     */
    public function test_phone_form_uses_piece_upload(): void {
        $root = __DIR__ . '/..';
        $form = file_get_contents($root . '/classes/form/video_upload.php');
        $this->assertStringContainsString("'mod_videoassessment/mobile_upload'", $form);
        $this->assertStringNotContainsString('init_mobile_upload_progress_bar', $form);
        $js = file_get_contents($root . '/amd/src/mobile_upload.js');
        $this->assertStringContainsString("data.delete('mobilevideo')", $js, 'The final submission must not send the file again.');
        $this->assertStringContainsString('wakeLock', $js);
        $old = file_get_contents($root . '/amd/src/videoassessment.js');
        $this->assertStringNotContainsString('init_mobile_upload_progress_bar', $old);
    }
}
