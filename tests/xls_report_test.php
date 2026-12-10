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
 * Tests for the "Download results in Excel" report.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_videoassessment;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/videoassessment/lib.php');

/**
 * 2026-12 request #1: "Existing excel download doesn't include totals. Can you
 * add a column with totals for each student for easy copy/paste?"
 *
 * @covers \mod_videoassessment\va::build_xls_report
 * @covers \mod_videoassessment\table_export
 */
final class xls_report_test extends \advanced_testcase {
    /** Column of the assessment's own total on the first sheet. */
    const ASSESSMENT_TOTAL = 6;

    /** Column of the learner's total on the first sheet. */
    const STUDENT_TOTAL = 7;

    /** Column of the ID number on the second sheet. */
    const ID = 0;

    /** Column of the name on the second sheet. */
    const NAME = 1;

    /** Column of the class average on the second sheet. */
    const CLASS_GRADE = 3;

    /** Column of the self-assessment on the second sheet. */
    const SELF = 4;

    /** Column of the peer average on the second sheet. */
    const PEER = 5;

    /** Column of the teacher's assessment on the second sheet. */
    const TEACHER = 6;

    /** Column of the total on the second sheet. */
    const TOTAL = 7;

    /** @var \stdClass */
    private $student;
    /** @var \stdClass */
    private $other;
    /** @var \stdClass */
    private $teacher;

    /**
     * An activity with two learners, a teacher and a rubric, logged in as the teacher.
     *
     * @return va
     */
    private function make_activity(): va {
        global $PAGE;

        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('videoassessment', [
            'course' => $course->id,
            'name' => 'Speech 1',
            'ratingteacher' => 80,
            'ratingself' => 20,
            'ratingpeer' => 0,
            'ratingclass' => 0,
            'delayedteachergrade' => 0,
        ]);
        $cm = get_coursemodule_from_instance('videoassessment', $activity->id, $course->id, false, MUST_EXIST);
        $generator = $this->getDataGenerator();
        $this->student = $generator->create_and_enrol($course, 'student', ['lastname' => 'Aoki', 'idnumber' => 'S001']);
        $this->other = $generator->create_and_enrol($course, 'student', ['lastname' => 'Baba', 'idnumber' => 'S002']);
        $this->teacher = $generator->create_and_enrol($course, 'editingteacher');
        $this->setUser($this->teacher);

        $PAGE->set_url('/mod/videoassessment/view.php', ['id' => $cm->id]);
        $va = new va(\context_module::instance($cm->id), $cm, $course);
        $generator->get_plugin_generator('gradingform_rubric')
            ->get_test_rubric($va->context, 'mod_videoassessment', 'beforeteacher');
        return $va;
    }

    /**
     * Save an assessment of the first learner the way view_assess() does.
     *
     * @param va $va Activity.
     * @param int $grader Assessor.
     * @param string $gradertype self, peer, teacher or class.
     * @param int $grade Score.
     */
    private function assess(va $va, int $grader, string $gradertype, int $grade): void {
        global $DB;

        $itemid = $va->get_grade_item('before' . $gradertype, $this->student->id, $grader);

        // The report lists only assessments with a rubric filling; the lowest level will do.
        $controller = (new rubric($va))->get_available_controller('before' . $gradertype);
        $criteria = [];
        foreach ($controller->get_definition()->rubric_criteria as $criterionid => $criterion) {
            $criteria[$criterionid] = ['levelid' => array_key_first($criterion['levels']), 'remark' => ''];
        }
        $controller->set_grade_range(make_grades_menu(100), true);
        $controller->create_instance($grader, $itemid)->submit_and_get_grade(['criteria' => $criteria], $itemid);

        $DB->insert_record('videoassessment_grades', (object) [
            'videoassessment' => $va->instance,
            'gradeitem' => $itemid,
            'timemarked' => time(),
            'grade' => $grade,
            'submissioncomment' => '',
        ]);
        $va->aggregate_grades($this->student->id);
    }

    /**
     * The first-sheet rows of a learner.
     *
     * @param table_export $table Report.
     * @param \stdClass $user Learner.
     * @return int[] Row indexes.
     */
    private function rows_of(table_export $table, \stdClass $user): array {
        $rows = [];
        for ($row = 2; $row < $table->get_row_count(0); $row++) {
            if ($table->get($row, 0, 0) === $user->idnumber) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    /**
     * A learner cannot download everyone's scores through the action URL.
     */
    public function test_a_learner_cannot_build_the_report(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();
        $this->setUser($this->student);

        $this->expectException(\required_capability_exception::class);
        $va->build_xls_report();
    }

    /**
     * Each assessment row on the first sheet carries the learner's total.
     */
    public function test_every_row_of_a_learner_carries_the_total(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();
        $this->assess($va, $this->teacher->id, 'teacher', 90);
        $this->assess($va, $this->student->id, 'self', 50);

        $table = $va->build_xls_report();

        $this->assertSame(get_string('studenttotal', 'mod_videoassessment'), $table->get(1, self::STUDENT_TOTAL));
        $this->assertSame('Spelling is important', $table->get(1, self::STUDENT_TOTAL + 1));
        $rows = $this->rows_of($table, $this->student);
        $this->assertCount(2, $rows);
        $assessmenttotals = [];
        foreach ($rows as $row) {
            // 90 * 80% + 50 * 20% = 82, as a number cell.
            $this->assertSame(82, $table->get($row, self::STUDENT_TOTAL));
            $assessmenttotals[] = $table->get($row, self::ASSESSMENT_TOTAL);
        }
        sort($assessmenttotals);
        $this->assertSame([50, 90], $assessmenttotals);
    }

    /**
     * The second sheet has one row per learner, ready to copy.
     */
    public function test_the_totals_sheet_lists_each_learner_once(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();
        $this->assess($va, $this->teacher->id, 'teacher', 90);
        $this->assess($va, $this->student->id, 'self', 50);

        $table = $va->build_xls_report();

        $this->assertSame(
            [get_string('pluginname', 'gradingform_rubric'), get_string('totalssheet', 'mod_videoassessment')],
            $table->get_sheet_names()
        );
        $this->assertSame(get_string('teacher', 'mod_videoassessment') . ' (80%)', $table->get(1, self::TEACHER, 1));
        $this->assertSame(get_string('total', 'mod_videoassessment'), $table->get(1, self::TOTAL, 1));
        $this->assertSame(4, $table->get_row_count(1));

        // Same order as the first sheet: by last name.
        $this->assertSame('S001', $table->get(2, self::ID, 1));
        $this->assertSame(fullname($this->student), $table->get(2, self::NAME, 1));
        $this->assertNull($table->get(2, self::CLASS_GRADE, 1));
        $this->assertSame(50, $table->get(2, self::SELF, 1));
        $this->assertNull($table->get(2, self::PEER, 1));
        $this->assertSame(90, $table->get(2, self::TEACHER, 1));
        $this->assertSame(82, $table->get(2, self::TOTAL, 1));

        // A learner nobody has assessed is listed with empty cells.
        $this->assertSame('S002', $table->get(3, self::ID, 1));
        $this->assertNull($table->get(3, self::TEACHER, 1));
        $this->assertNull($table->get(3, self::TOTAL, 1));
    }

    /**
     * A total the grade table hides is left empty in the report too.
     */
    public function test_a_total_the_grade_table_hides_stays_empty(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();
        // Self-assessment is in use and the learner has not done it yet, so the
        // grade table shows "-" for the total.
        $this->assess($va, $this->teacher->id, 'teacher', 90);

        $table = $va->build_xls_report();

        $rows = $this->rows_of($table, $this->student);
        $this->assertNotEmpty($rows);
        foreach ($rows as $row) {
            $this->assertNull($table->get($row, self::STUDENT_TOTAL));
        }
        $this->assertSame(90, $table->get(2, self::TEACHER, 1));
        $this->assertNull($table->get(2, self::TOTAL, 1));
    }

    /**
     * The CSV variant has the first sheet with the new column.
     */
    public function test_csv_has_the_first_sheet_only(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();
        $this->assess($va, $this->teacher->id, 'teacher', 90);
        $this->assess($va, $this->student->id, 'self', 50);

        $csv = $va->build_xls_report()->to_csv();

        $lines = explode("\n", trim($csv));
        $this->assertStringContainsString(get_string('studenttotal', 'mod_videoassessment'), $lines[1]);
        $this->assertStringContainsString(',82,', $lines[2]);
        $this->assertCount(4, $lines);
    }
}
