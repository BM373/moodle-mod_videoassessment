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
 * Only teachers can download the results of an activity.
 *
 * "Download results in Excel" (view.php?action=downloadxls) had no check of
 * its own, so a learner who typed the address got every learner's scores
 * and comments.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_videoassessment\va
 */
final class results_download_access_test extends \advanced_testcase {
    /**
     * A learner asking for the Excel or CSV download is refused.
     *
     * @return void
     */
    public function test_learners_cannot_download_results(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $record = $this->getDataGenerator()->create_module('videoassessment', ['course' => $course->id]);
        $cm = get_coursemodule_from_instance('videoassessment', $record->id, $course->id, false, MUST_EXIST);
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'student'));
        $va = new va(\context_module::instance($cm->id), $cm, $course);

        $download = new \ReflectionMethod(va::class, 'download_xls_report');
        $download->setAccessible(true);
        $this->expectException(\required_capability_exception::class);
        $download->invoke($va);
    }
}
