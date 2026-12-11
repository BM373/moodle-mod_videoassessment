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

use mod_videoassessment\rubric_import as importer;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Upload form of the rubric import page (2026-12 request #2).
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rubric_import extends \moodleform {
    /**
     * Define the file picker and the buttons.
     *
     * Custom data: 'cmid' (int) and 'hasrubric' (bool, whether the import
     * replaces a rubric the activity already has).
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('hidden', 'id', $this->_customdata['cmid']);
        $mform->setType('id', PARAM_INT);

        $types = array_map(fn($extension) => '.' . $extension, array_keys(importer::READERS));
        $mform->addElement('filepicker', 'rubricfile', get_string('rubricimportfile', 'mod_videoassessment'), null, [
            'accepted_types' => $types,
            'maxbytes' => importer::MAX_BYTES,
        ]);
        $mform->addHelpButton('rubricfile', 'rubricimportfile', 'mod_videoassessment');
        $mform->addRule('rubricfile', null, 'required', null, 'client');

        if (!empty($this->_customdata['hasrubric'])) {
            $mform->addElement(
                'static',
                'replacewarning',
                '',
                \html_writer::div(get_string('rubricimportreplaces', 'mod_videoassessment'), 'alert alert-warning mb-0')
            );
        }

        $this->add_action_buttons(true, get_string('rubricimportbutton', 'mod_videoassessment'));
    }
}
