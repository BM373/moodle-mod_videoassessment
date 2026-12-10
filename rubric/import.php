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
 * Make the activity's rubric from a spreadsheet (2026-12 request #2).
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_videoassessment;

use mod_videoassessment\form\rubric_import as rubric_import_form;

require_once('../../../config.php');
require_once($CFG->dirroot . '/mod/videoassessment/locallib.php');

// The page class below runs require_login() again with the course and module.
require_login();

/**
 * Page controller of the rubric import.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page_rubric_import extends page {
    /**
     * Send the template, or show the upload form and import the uploaded file.
     *
     * @return void
     */
    public function execute() {
        require_capability('moodle/grade:managegradingforms', $this->va->context);
        $import = new rubric_import($this->va);

        if (optional_param('action', '', PARAM_ALPHA) === 'template') {
            $import->build_template()->xls();
            exit();
        }

        $inuse = $import->is_rubric_in_use();
        $form = new rubric_import_form($this->url, [
            'cmid' => $this->va->cm->id,
            'hasrubric' => $import->has_rubric(),
        ]);
        if ($form->is_cancelled()) {
            redirect($import->get_manage_url());
        }

        $errors = [];
        if (!$inuse && $form->get_data()) {
            $path = $form->save_temp_file('rubricfile');
            if ($path === false) {
                $errors[] = va::str('rubricimportunreadable');
            } else {
                try {
                    $result = rubric_import::parse(rubric_import::read_file($path, $form->get_new_filename('rubricfile')));
                    $errors = $result['errors'];
                } catch (\moodle_exception $e) {
                    $errors[] = $e->getMessage();
                } finally {
                    @unlink($path);
                }
            }
            if (!$errors) {
                $import->save($result['criteria']);
                redirect(
                    $import->get_manage_url(),
                    va::str('rubricimported', count($result['criteria'])),
                    null,
                    \core\output\notification::NOTIFY_SUCCESS
                );
            }
        }

        echo $this->header();
        echo $this->output->heading(va::str('rubricimport'));

        if ($errors) {
            echo $this->output->notification(
                va::str('rubricimportfailed') . \html_writer::alist($errors),
                \core\output\notification::NOTIFY_ERROR,
                false
            );
        }

        if ($inuse) {
            echo $this->output->notification(
                va::str('rubricimportinuse'),
                \core\output\notification::NOTIFY_WARNING,
                false
            );
            echo $this->output->continue_button($import->get_manage_url());
        } else {
            echo \html_writer::div(format_text(va::str('rubricimportintro'), FORMAT_MARKDOWN), 'mb-3');
            echo \html_writer::div(
                \html_writer::link(
                    new \moodle_url($this->url, ['action' => 'template']),
                    $this->output->pix_icon('i/export', '') . va::str('rubricimporttemplate'),
                    ['class' => 'btn btn-secondary']
                ),
                'mb-4'
            );
            $form->display();
        }

        echo $this->output->footer();
    }
}

$page = new page_rubric_import('/mod/videoassessment/rubric/import.php');
$page->execute();
