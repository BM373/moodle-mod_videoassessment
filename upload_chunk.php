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

/**
 * Receives a video from a phone in pieces (see \mod_videoassessment\chunked_upload).
 *
 * POST id, sesskey, uploadid, total and, with a piece, offset and the file
 * field `chunk`. Without a piece it only reports how many bytes the server
 * has, so that an interrupted upload can go on from there. The answer is
 * JSON: {"received": bytes}.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('AJAX_SCRIPT', true);

require(__DIR__ . '/../../config.php');

$cmid = required_param('id', PARAM_INT);
$uploadid = required_param('uploadid', PARAM_ALPHANUM);
$total = required_param('total', PARAM_INT);
$offset = optional_param('offset', -1, PARAM_INT);

[$course, $cm] = get_course_and_cm_from_cmid($cmid, 'videoassessment');
require_login($course, false, $cm);
require_sesskey();
$context = context_module::instance($cm->id);
require_capability('mod/videoassessment:view', $context);
if (!has_any_capability(['mod/videoassessment:submit', 'mod/videoassessment:grade'], $context)) {
    throw new required_capability_exception($context, 'mod/videoassessment:submit', 'nopermissions', '');
}

$upload = \mod_videoassessment\chunked_upload::for_user($cm, $course, $USER, $uploadid);
if ($offset >= 0) {
    $piece = $_FILES['chunk'] ?? null;
    if (
        !$piece || (int)($piece['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        || !is_uploaded_file($piece['tmp_name'])
    ) {
        throw new moodle_exception('invaliduploadedfile', 'videoassessment');
    }
    $received = $upload->append($offset, $total, $piece['tmp_name']);
} else {
    $upload->check_total($total);
    $received = $upload->received();
}

echo json_encode(['received' => $received]);
