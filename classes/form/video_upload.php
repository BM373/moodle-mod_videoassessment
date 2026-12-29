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

namespace mod_videoassessment\form;

use mod_videoassessment\va;

defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Form for uploading videos for the videoassessment module.
 *
 * This form provides multiple upload methods including file upload,
 * YouTube URL input, and browser-based video recording capabilities.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class video_upload extends \moodleform {
    /**
     * Define the form structure and elements for video upload.
     *
     * Creates upload options for file upload, YouTube URL input, and
     * browser recording with mobile device support and progress indicators.
     *
     * @return void
     */
    protected function definition() {
        global $COURSE, $CFG, $PAGE, $USER;
        $mform = $this->_form;
        /** @var \mod_videoassessment\va $va */
        $va = $this->_customdata->va;

        // Resolve which upload methods are available as the logical AND
        // of the site-admin flags (Item #2) and the per-activity instance
        // flags. Consulting the instance flag alone would let an activity
        // created before a site admin disabled a feature keep offering it.
        $uploadoptions = \mod_videoassessment\upload_options::for_instance($va->va);
        $allowyoutube = $uploadoptions['external'];
        $allowvideoupload = $uploadoptions['upload'];
        $allowvideorecord = $uploadoptions['record'];

        // Default to YouTube (1) as the selected option.
        $defaultuploadtype = 1; // YouTube is always default when available.
        if (!$allowyoutube && $allowvideoupload) {
            $defaultuploadtype = 0; // File upload if YouTube not available.
        } else if (!$allowyoutube && !$allowvideoupload && $allowvideorecord) {
            $defaultuploadtype = 2; // Record if others not available.
        }

        $mobile = va::uses_mobile_upload();
        if ($mobile) {
            $mform->updateAttributes(['enctype' => 'multipart/form-data', "id" => "mobileform"]);
            $mform->addElement('hidden', 'mobile', 1);
            $mform->setType('mobile', PARAM_BOOL);
        } else {
            $mform->updateAttributes(["id" => "mform"]);
        }

        $mform->addElement('hidden', 'id', required_param('id', PARAM_INT));
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'instance', optional_param('instance', 0, PARAM_INT));
        $mform->setType('instance', PARAM_INT);
        $mform->setDefault('instance', $va->instance);
        $mform->addElement('hidden', 'action', 'upload');
        $mform->setType('action', PARAM_ALPHA);
        $mform->addElement('hidden', 'user', optional_param('user', 0, PARAM_INT));
        $mform->setType('user', PARAM_INT);
        $mform->addElement('hidden', 'timing', optional_param('timing', '', PARAM_ALPHA));
        $mform->setType('timing', PARAM_ALPHA);
        $mform->addElement('hidden', 'actionmodel', optional_param('actionmodel', 0, PARAM_INT), ['class' => 'actionmodel']);
        $mform->setType('actionmodel', PARAM_INT);
        $mform->addElement('header', 'uploadingvideo', get_string('uploadingvideo', 'videoassessment'));
        $mform->addHelpButton('uploadingvideo', 'uploadingvideo', 'videoassessment');

        // YouTube URL option (first).
        if ($allowyoutube) {
            global $PAGE;
            $mform->addElement('radio', 'upload', get_string('uploadyoutube', 'videoassessment'), '', 1);
            $mform->addHelpButton('upload', 'uploadyoutube', 'videoassessment');

            // Service selector (2026-06 request). It does not change how
            // the link is resolved (the backend auto-detects the
            // service); it just shows an example of the video URL to
            // paste, because users pasted platform home pages instead of
            // a real video link.
            $services = [
                'youtube' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'vimeo' => 'https://vimeo.com/123456789',
                'peertube' => 'https://tubes.apps.education.fr/w/abc123',
                'esuppod' => 'https://pod.esup-portail.org/video/0001-my-video/',
                'dailymotion' => 'https://www.dailymotion.com/video/x9abcde',
                'opencast' => 'https://opencast.example.org/play/abc-123',
                'other' => '',
            ];
            $options = '';
            foreach ($services as $key => $example) {
                $options .= \html_writer::tag(
                    'option',
                    get_string('videoservice_' . $key, 'videoassessment'),
                    ['value' => $key, 'data-example' => $example]
                );
            }
            $selecthtml = \html_writer::tag(
                'label',
                get_string('selectvideoservice', 'videoassessment'),
                ['for' => 'id_videoservice', 'class' => 'd-block fw-bold']
            )
                . \html_writer::tag('select', $options, [
                    'id' => 'id_videoservice',
                    'class' => 'custom-select form-select mb-1',
                ])
                . \html_writer::tag('div', '', [
                    'id' => 'videoservice-hint',
                    'class' => 'form-text text-muted mb-2',
                ]);
            $mform->addElement('html', $selecthtml);
            $PAGE->requires->js_call_amd('mod_videoassessment/external_link_service', 'init');

            if ($mobile) {
                $mform->addElement('text', 'mobileurl', '', ['size' => 40]);
                $mform->setType('mobileurl', PARAM_URL);
            } else {
                $mform->addElement('text', 'url', '', ['size' => 40]);
                $mform->setType('url', PARAM_URL);
            }
        }

        // Video file upload option (second).
        if ($allowvideoupload) {
            $mform->addElement('radio', 'upload', get_string('uploadfile', 'videoassessment'), '', 0);
            $mform->addHelpButton('upload', 'uploadfile', 'videoassessment');

            $maxbytes = $COURSE->maxbytes;
            if ($CFG->version < va::MOODLE_VERSION_23) {
                $acceptedtypes = ['*'];
            } else {
                $acceptedtypes = ['video', 'audio'];
            }

            if ($mobile) {
                $input = \html_writer::empty_tag(
                    'input',
                    [
                        'type' => 'file',
                        'id' => 'id_mobilevideo',
                        'name' => 'mobilevideo',
                        'accept' => 'video/*',
                    ]
                );
                $mform->addElement('static', 'mobilevideo', "", $input);
                // Phones send the file in pieces (mobile_upload.js), which
                // fills these in as the upload goes.
                $mform->addElement('html', self::mobile_progress_html());
                $PAGE->requires->js_call_amd('mod_videoassessment/mobile_upload', 'init', [[
                    'cmid' => (int)$va->cm->id,
                    'chunkurl' => (new \moodle_url('/mod/videoassessment/upload_chunk.php'))->out(false),
                    'chunksize' => \mod_videoassessment\chunked_upload::chunk_bytes(),
                    'maxbytes' => \mod_videoassessment\chunked_upload::max_bytes($va->cm, $va->course, $USER),
                    'maxsize' => display_size(\mod_videoassessment\chunked_upload::max_bytes($va->cm, $va->course, $USER)),
                ]]);
            } else {
                $str = va::str('video');
                $mform->addElement(
                    'filemanager',
                    'video',
                    "",
                    null,
                    [
                        'subdirs' => 0,
                        'maxbytes' => $maxbytes,
                        'maxfiles' => 1,
                        'accepted_types' => $acceptedtypes,
                    ]
                );
            }
        }

        // Video recording option (third).
        if ($allowvideorecord) {
            $mform->addElement('radio', 'upload', get_string('recordnewvideo', 'videoassessment'), '', 2);
            $mform->addHelpButton('upload', 'recordnewvideo', 'videoassessment');
            $startlabel = get_string('startrecoding', 'videoassessment');
            $pauselabel = get_string('pause', 'videoassessment');
            $recorderhtml = '<div id="recordrtc" class="recordrtc"><div id="record-content-div"></div>'
                . '<span id="btn-start-recording" class="btn btn-secondary">' . $startlabel . '</span>'
                . '<span id="btn-pause-recording" class="btn btn-secondary"'
                . ' style="display: none; font-size: 15px;">' . $pauselabel . '</span>'
                . '</span></div>';
            $mform->addElement('html', $recorderhtml);
            $spinner = "<div class='mdl-align upload-progress' style='display:none'>"
                . "<i class='icon fa fa-circle-o-notch fa-spin fa-fw' aria-hidden='true'></i><br/>"
                . "<h3>" . get_string('uploadingvideonotice', 'videoassessment') . "</h3>"
                . "</div><br/>";
            $mform->addElement('html', $spinner);

            $PAGE->requires->js('/mod/videoassessment/RecordRTC.js');
            $PAGE->requires->js('/mod/videoassessment/DetectRTC.js');
            $PAGE->requires->js_call_amd('mod_videoassessment/record', 'reCord', []);
        }

        // Set default upload type - must be after all radio buttons are added.
        $mform->setDefault('upload', $defaultuploadtype);

        $PAGE->requires->js_call_amd('mod_videoassessment/mod_form', 'initUploadTypeChange');
        $buttonarray = [];
        $buttonarray[] = &$mform->createElement('submit', 'submitbutton', get_string('upload'));
        $buttonarray[] = &$mform->createElement(
            'button',
            'cancelbutton',
            get_string('cancel'),
            ['onclick' => 'javascript :history.back(-1)']
        );
        $mform->addGroup($buttonarray, 'buttonar', '', [' '], false);
        $mform->closeHeaderBefore('buttonar');
    }

    /**
     * Validate form data for video upload requirements.
     *
     * Ensures that mobile uploads have either a file or URL provided
     * and returns validation errors for missing required data.
     *
     * @param array $data Form data to validate
     * @param array $files Uploaded files array
     * @return string[] Array of validation error messages
     */
    public function validation($data, $files) {
        $errors = [];

        // The in-browser record / iOS native-camera flow attaches the
        // recording as $_FILES['video'] (consumed by the isRecordVideo
        // branch of view_upload_video). The legacy "Mobile upload"
        // requirement only applies to the direct file-upload path, so
        // skip it when the record path is active — otherwise the
        // record-video POST fails validation, get_data() returns null,
        // the form re-renders, and the upload silently vanishes.
        if (optional_param('isRecordVideo', 0, PARAM_INT) == 1) {
            return $errors;
        }

        // Phones send the file in pieces to upload_chunk.php and then submit
        // the form without it. view_upload_video() checks that every piece
        // has arrived before it saves the video.
        if (optional_param('chunkupload', '', PARAM_ALPHANUM) !== '') {
            return $errors;
        }

        if (isset($data['mobile']) && empty($data['mobileurl'])) {
            if (empty($files['mobilevideo'])) {
                $errors['mobilevideo'] = va::str('erroruploadvideo');
            }
        }

        return $errors;
    }

    /**
     * Progress bar, status line and error box of the upload on phones.
     *
     * @return string HTML
     */
    private static function mobile_progress_html(): string {
        $bar = \html_writer::div(
            \html_writer::div('', 'progress-bar', [
                'role' => 'progressbar',
                'style' => 'width: 0%',
                'aria-valuemin' => 0,
                'aria-valuemax' => 100,
                'aria-valuenow' => 0,
                'aria-label' => get_string('uploadingvideo', 'videoassessment'),
            ]),
            'progress mb-2'
        );
        $progress = \html_writer::div(
            $bar
                . \html_writer::div('', 'va-mobile-upload-status', ['aria-live' => 'polite'])
                . \html_writer::div(get_string('mobileuploadkeepopen', 'videoassessment'), 'small text-muted mt-1'),
            'va-mobile-upload-progress my-3',
            ['hidden' => 'hidden']
        );
        $error = \html_writer::div('', 'alert alert-danger va-mobile-upload-error my-3', [
            'role' => 'alert',
            'hidden' => 'hidden',
        ]);
        return $progress . $error;
    }
}
