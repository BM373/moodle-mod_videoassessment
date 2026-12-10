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
 * Tests for the rubric import from a spreadsheet.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_videoassessment;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/grade/grading/lib.php');
require_once($CFG->dirroot . '/mod/videoassessment/lib.php');

/**
 * 2026-12 request #2: "Is it possible to upload rubric content from an excel
 * sheet template?"
 *
 * @covers \mod_videoassessment\rubric_import
 */
final class rubric_import_test extends \advanced_testcase {
    /** Heading row of the template; parse() skips it. */
    const HEADING = ['Criterion', 'Level 1', 'Points', 'Level 2', 'Points', 'Level 3', 'Points'];

    /**
     * Create an activity, logged in as its teacher.
     *
     * @param array $settings Activity field overrides.
     * @return va
     */
    private function make_activity(array $settings = []): va {
        global $PAGE;

        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('videoassessment', $settings + [
            'course' => $course->id,
            'name' => 'Speech 1',
            'ratingteacher' => 60,
            'ratingself' => 20,
            'ratingpeer' => 20,
            'ratingclass' => 0,
        ]);
        $cm = get_coursemodule_from_instance('videoassessment', $activity->id, $course->id, false, MUST_EXIST);
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->setUser($teacher);

        $PAGE->set_url('/mod/videoassessment/rubric/import.php', ['id' => $cm->id]);
        return new va(\context_module::instance($cm->id), $cm, $course);
    }

    /**
     * The rubric saved in a grading area: criterion => [level => points].
     *
     * @param va $va Activity.
     * @param string $area Grading area.
     * @return array|null Null when the area has no rubric.
     */
    private function rubric_in(va $va, string $area): ?array {
        $manager = get_grading_manager($va->context, 'mod_videoassessment', $area);
        $definition = $manager->get_controller('rubric')->get_definition();
        if (empty($definition->rubric_criteria)) {
            return null;
        }
        $rubric = [];
        foreach ($definition->rubric_criteria as $criterion) {
            foreach ($criterion['levels'] as $level) {
                $rubric[$criterion['description']][$level['definition']] = (float) $level['score'];
            }
        }
        return $rubric;
    }

    /**
     * Rows of a valid template.
     *
     * @return array[]
     */
    private static function valid_rows(): array {
        return [
            self::HEADING,
            ['Clear voice', 'Cannot hear', 0, 'Good voice', 10, 'Excellent voice', 20],
            [null, null, null, null, null, null, null],
            ['Eye contact', 'None', '0', 'Sometimes', '2.5', null, null],
        ];
    }

    /**
     * Each row is a criterion; blank rows and unused level columns are skipped.
     */
    public function test_parse_reads_one_criterion_per_row(): void {
        $this->resetAfterTest();

        $result = rubric_import::parse(self::valid_rows());

        $this->assertSame([], $result['errors']);
        $this->assertSame([
            ['description' => 'Clear voice', 'levels' => [
                ['definition' => 'Cannot hear', 'score' => 0.0],
                ['definition' => 'Good voice', 'score' => 10.0],
                ['definition' => 'Excellent voice', 'score' => 20.0],
            ]],
            ['description' => 'Eye contact', 'levels' => [
                ['definition' => 'None', 'score' => 0.0],
                ['definition' => 'Sometimes', 'score' => 2.5],
            ]],
        ], $result['criteria']);
    }

    /**
     * Spaces around text are dropped and points may be numbers or text.
     */
    public function test_parse_trims_text_and_reads_whole_float_cells(): void {
        $this->resetAfterTest();

        $result = rubric_import::parse([
            self::HEADING,
            ['  Clear voice ', ' Low ', 5.0, 'High', ' 15 '],
        ]);

        $this->assertSame([], $result['errors']);
        $this->assertSame('Clear voice', $result['criteria'][0]['description']);
        $this->assertSame('Low', $result['criteria'][0]['levels'][0]['definition']);
        $this->assertSame(15.0, $result['criteria'][0]['levels'][1]['score']);
    }

    /**
     * Templates with a mistake, and the message for it.
     *
     * @return array
     */
    public static function invalid_rows(): array {
        return [
            'no criterion' => [['', 'Low', 0, 'High', 10], 'err_nodescription'],
            'level without description' => [['Voice', '', 5, 'High', 10], 'err_nodefinition'],
            'points missing' => [['Voice', 'Low', '', 'High', 10], 'err_scoreformat'],
            'points not a number' => [['Voice', 'Low', 'ten', 'High', 10], 'err_scoreformat'],
            'negative points' => [['Voice', 'Low', -5, 'High', 10], 'err_scoreformat'],
            'one level' => [['Voice', 'Low', 0], 'err_mintwolevels'],
            'same points' => [['Voice', 'Low', 5, 'High', '5'], 'err_novariations'],
        ];
    }

    /**
     * Each mistake is reported once, with the spreadsheet row it is on.
     *
     * @dataProvider invalid_rows
     * @param array $row The faulty row.
     * @param string $error Identifier of the rubric editor's message.
     */
    public function test_parse_reports_the_row_of_a_mistake(array $row, string $error): void {
        $this->resetAfterTest();

        $result = rubric_import::parse([self::HEADING, ['Fine', 'Low', 0, 'High', 10], $row]);

        $this->assertSame([], $result['criteria']);
        $this->assertSame([
            get_string('rubricimportrowerror', 'mod_videoassessment', (object) [
                'row' => 3,
                'error' => get_string($error, 'gradingform_rubric'),
            ]),
        ], $result['errors']);
    }

    /**
     * A template with nothing under the headings is refused.
     */
    public function test_parse_needs_a_criterion(): void {
        $this->resetAfterTest();

        $this->assertSame(
            [get_string('err_nocriteria', 'gradingform_rubric')],
            rubric_import::parse([self::HEADING, [null, null]])['errors']
        );
        $this->assertSame(
            [get_string('err_nocriteria', 'gradingform_rubric')],
            rubric_import::parse([])['errors']
        );
    }

    /**
     * The import reads what Excel and LibreOffice save.
     *
     * @return array
     */
    public static function formats(): array {
        return ['xlsx' => ['Xlsx', 'xlsx'], 'ods' => ['Ods', 'ods']];
    }

    /**
     * A saved workbook reads back as rows, with formulas worked out.
     *
     * @dataProvider formats
     * @param string $writer PhpSpreadsheet writer.
     * @param string $extension File extension.
     */
    public function test_read_file_reads_the_first_sheet(string $writer, string $extension): void {
        $this->resetAfterTest();

        $spreadsheet = new Spreadsheet();
        // Strict null comparison, or fromArray() leaves the 0 out.
        $spreadsheet->getActiveSheet()->fromArray([
            self::HEADING,
            ['Clear voice', 'Cannot hear', 0, 'Good voice', '=5*2'],
        ], null, 'A1', true);
        $spreadsheet->createSheet()->setCellValue('A1', 'Not read');
        $path = make_request_directory() . '/upload';
        IOFactory::createWriter($spreadsheet, $writer)->save($path);

        $rows = rubric_import::read_file($path, 'My rubric.' . strtoupper($extension));
        $result = rubric_import::parse($rows);

        $this->assertSame('Clear voice', $rows[1][0]);
        $this->assertSame([], $result['errors']);
        $this->assertSame(0.0, $result['criteria'][0]['levels'][0]['score']);
        $this->assertSame(10.0, $result['criteria'][0]['levels'][1]['score']);
    }

    /**
     * A file that is not a workbook, or has another extension, is refused.
     */
    public function test_read_file_refuses_what_is_not_a_spreadsheet(): void {
        $this->resetAfterTest();

        $path = make_request_directory() . '/upload';
        file_put_contents($path, "Criterion,Level 1,Points\nVoice,Low,0\n");

        foreach (['rubric.xlsx', 'rubric.xls', 'rubric.csv', 'rubric'] as $filename) {
            try {
                rubric_import::read_file($path, $filename);
                $this->fail("{$filename} was read");
            } catch (\moodle_exception $e) {
                $this->assertSame('rubricimportunreadable', $e->errorcode, $filename);
            }
        }
    }

    /**
     * A sheet far larger than any rubric is not read.
     */
    public function test_read_file_refuses_a_huge_sheet(): void {
        $this->resetAfterTest();

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setCellValue('A' . (rubric_import::MAX_ROWS + 1), 'Far away');
        $path = make_request_directory() . '/upload';
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path);

        $this->expectExceptionMessage(get_string('rubricimporttoolarge', 'mod_videoassessment'));
        rubric_import::read_file($path, 'rubric.xlsx');
    }

    /**
     * The rubric is made for the teacher, self, peer and class assessments.
     */
    public function test_save_makes_the_rubric_of_every_assessment_type(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();
        $import = new rubric_import($va);
        $this->assertFalse($import->has_rubric());

        $import->save(rubric_import::parse(self::valid_rows())['criteria']);

        $expected = [
            'Clear voice' => ['Cannot hear' => 0.0, 'Good voice' => 10.0, 'Excellent voice' => 20.0],
            'Eye contact' => ['None' => 0.0, 'Sometimes' => 2.5],
        ];
        $this->assertSame($expected, $this->rubric_in($va, 'beforeteacher'));
        $this->assertSame($expected, $this->rubric_in($va, 'beforeself'));
        $this->assertSame($expected, $this->rubric_in($va, 'beforepeer'));
        $this->assertTrue($import->has_rubric());

        $controller = get_grading_manager($va->context, 'mod_videoassessment', 'beforeteacher')->get_controller('rubric');
        $this->assertSame('Speech 1', $controller->get_definition()->name);
        $this->assertTrue($controller->is_form_available());
        $this->assertSame('rubric', get_grading_manager($va->context, 'mod_videoassessment', 'beforeteacher')
            ->get_active_method());

        // The assess screen finds it.
        $rubric = new rubric($va);
        $this->assertNotNull($rubric->get_available_controller('beforeself'));
    }

    /**
     * An import replaces the criteria of an existing rubric but keeps its name.
     */
    public function test_save_replaces_the_criteria_and_keeps_the_rubric_settings(): void {
        global $DB;
        $this->resetAfterTest();
        $va = $this->make_activity();
        $controller = $this->getDataGenerator()->get_plugin_generator('gradingform_rubric')
            ->get_test_rubric($va->context, 'mod_videoassessment', 'beforeteacher');
        $DB->set_field('grading_definitions', 'name', 'Our rubric', ['id' => $controller->get_definition()->id]);
        $import = new rubric_import($va);
        $this->assertTrue($import->has_rubric());

        $import->save(rubric_import::parse([
            self::HEADING,
            ['Clear voice', 'Cannot hear', 0, 'Excellent voice', 20],
        ])['criteria']);

        $expected = ['Clear voice' => ['Cannot hear' => 0.0, 'Excellent voice' => 20.0]];
        $this->assertSame($expected, $this->rubric_in($va, 'beforeteacher'));
        $this->assertSame($expected, $this->rubric_in($va, 'beforeself'));
        $this->assertSame($expected, $this->rubric_in($va, 'beforepeer'));
        $this->assertSame(1, $DB->count_records('grading_definitions', ['areaid' => $controller->get_areaid()]));
        $this->assertSame('Our rubric', $DB->get_field('grading_definitions', 'name', ['areaid' => $controller->get_areaid()]));
    }

    /**
     * A saved assessment keeps its rubric: the import is refused.
     */
    public function test_an_assessment_with_the_rubric_stops_the_import(): void {
        global $DB, $USER;
        $this->resetAfterTest();
        $va = $this->make_activity();
        $import = new rubric_import($va);
        $import->save(rubric_import::parse(self::valid_rows())['criteria']);
        $definition = get_grading_manager($va->context, 'mod_videoassessment', 'beforepeer')
            ->get_controller('rubric')->get_definition();

        // An assessment form opened but not saved does not count.
        $instance = [
            'definitionid' => $definition->id,
            'raterid' => $USER->id,
            'itemid' => 1,
            'status' => \gradingform_instance::INSTANCE_STATUS_INCOMPLETE,
            'timemodified' => time(),
        ];
        $instanceid = $DB->insert_record('grading_instances', $instance);
        $this->assertFalse($import->is_rubric_in_use());

        $DB->set_field('grading_instances', 'status', \gradingform_instance::INSTANCE_STATUS_ACTIVE, ['id' => $instanceid]);
        $this->assertTrue($import->is_rubric_in_use());

        $this->expectExceptionMessage(get_string('rubricimportinuse', 'mod_videoassessment'));
        $import->save(rubric_import::parse(self::valid_rows())['criteria']);
    }

    /**
     * The training rubric is separate, so assessments with it do not count.
     */
    public function test_the_training_rubric_does_not_stop_the_import(): void {
        global $DB, $USER;
        $this->resetAfterTest();
        $va = $this->make_activity(['training' => 1]);
        $controller = $this->getDataGenerator()->get_plugin_generator('gradingform_rubric')
            ->get_test_rubric($va->context, 'mod_videoassessment', 'beforetraining');
        $DB->insert_record('grading_instances', [
            'definitionid' => $controller->get_definition()->id,
            'raterid' => $USER->id,
            'itemid' => 1,
            'status' => \gradingform_instance::INSTANCE_STATUS_ACTIVE,
            'timemodified' => time(),
        ]);

        $this->assertFalse((new rubric_import($va))->is_rubric_in_use());
    }

    /**
     * Without a rubric the template holds an example that imports as it is.
     */
    public function test_template_without_a_rubric_is_an_example_that_imports(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();

        $rows = (new rubric_import($va))->template_rows();

        $this->assertSame(get_string('rubricimportcriterion', 'mod_videoassessment'), $rows[0][0]);
        $this->assertCount(1 + 2 * rubric_import::TEMPLATE_LEVELS, $rows[0]);
        $this->assertSame(get_string('rubricimportexamplecriterion1', 'mod_videoassessment'), $rows[1][0]);
        $result = rubric_import::parse($rows);
        $this->assertSame([], $result['errors']);
        $this->assertCount(2, $result['criteria']);
    }

    /**
     * The template holds the current rubric, which imports back unchanged.
     */
    public function test_template_holds_the_current_rubric_for_a_round_trip(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();
        $import = new rubric_import($va);
        $criteria = rubric_import::parse(self::valid_rows())['criteria'];
        $import->save($criteria);

        $rows = $import->template_rows();

        $this->assertSame(['Clear voice', 'Cannot hear', 0, 'Good voice', 10, 'Excellent voice', 20], $rows[1]);
        $this->assertSame(['Eye contact', 'None', 0, 'Sometimes', 2.5], $rows[2]);
        $this->assertSame($criteria, rubric_import::parse($rows)['criteria']);
    }

    /**
     * The template workbook has one sheet with the rows and the activity name.
     */
    public function test_build_template_writes_one_sheet(): void {
        $this->resetAfterTest();
        $va = $this->make_activity();

        $table = (new rubric_import($va))->build_template();

        $this->assertSame([get_string('pluginname', 'gradingform_rubric')], $table->get_sheet_names());
        $this->assertSame(3, $table->get_row_count());
        $this->assertSame(5, $table->get(1, 2));
        $this->assertStringContainsString('Speech 1', $table->filename);
    }
}
