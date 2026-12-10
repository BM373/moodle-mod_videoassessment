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

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/grade/grading/lib.php');
require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');

/**
 * Rubric import from a spreadsheet (2026-12 request #2).
 *
 * The teacher fills in a template with one row per criterion: the criterion
 * in the first column, then a level description and its points in each pair
 * of columns after it. The first row holds the headings and is skipped. The
 * rubric is saved in the teacher's grading area, where the activity's rubric
 * is always made, and in the self, peer and class areas, which otherwise get
 * a copy of it from videoassessment_auto_duplicate_rubric().
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rubric_import {
    /** Grading area the activity's rubric is made in. */
    const SOURCE_AREA = 'beforeteacher';

    /** Grading areas that share the imported rubric. */
    const RUBRIC_AREAS = ['beforeteacher', 'beforeself', 'beforepeer', 'beforeclass'];

    /**
     * File extensions the import reads, with the PhpSpreadsheet reader for each.
     *
     * Moodle ships PhpSpreadsheet without the reader for old .xls files.
     */
    const READERS = ['xlsx' => 'Xlsx', 'ods' => 'Ods'];

    /** Largest file the import accepts, in bytes. */
    const MAX_BYTES = 1048576;

    /** Most rows read from the sheet; a rubric never comes near it. */
    const MAX_ROWS = 500;

    /** Most columns read from the sheet. */
    const MAX_COLUMNS = 201;

    /** Level columns the template offers at least. */
    const TEMPLATE_LEVELS = 5;

    /** @var va */
    private $va;

    /**
     * Constructor.
     *
     * @param va $va The activity.
     */
    public function __construct(va $va) {
        $this->va = $va;
    }

    /**
     * Read the first sheet of a spreadsheet file into rows of cell values.
     *
     * @param string $path Where the uploaded file is stored.
     * @param string $filename The name it was uploaded with; its extension picks the reader.
     * @return array[] Rows (0-based) of cell values (0-based), null for empty cells.
     * @throws \moodle_exception rubricimportunreadable when the file is not a spreadsheet it can read.
     */
    public static function read_file(string $path, string $filename): array {
        $extension = \core_text::strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!isset(self::READERS[$extension])) {
            throw new \moodle_exception('rubricimportunreadable', 'mod_videoassessment');
        }

        try {
            $reader = IOFactory::createReader(self::READERS[$extension]);
            $reader->setReadDataOnly(true);
            $sheet = $reader->load($path)->getSheet(0);
            $lastrow = $sheet->getHighestDataRow();
            $lastcolumn = $sheet->getHighestDataColumn();
            if ($lastrow > self::MAX_ROWS || Coordinate::columnIndexFromString($lastcolumn) > self::MAX_COLUMNS) {
                throw new \moodle_exception('rubricimporttoolarge', 'mod_videoassessment');
            }
            return $sheet->rangeToArray('A1:' . $lastcolumn . $lastrow, null, true, false, false);
        } catch (\moodle_exception $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new \moodle_exception('rubricimportunreadable', 'mod_videoassessment', '', null, $e->getMessage());
        }
    }

    /**
     * Turn the rows of the template into rubric criteria, or say what is wrong.
     *
     * The checks are those of the rubric editor, so whatever this accepts
     * the editor can open and save again.
     *
     * @param array[] $rows Rows as read_file() returns them; the first is the heading row.
     * @return array 'criteria': list of ['description' => string, 'levels' => list of
     *     ['definition' => string, 'score' => float]]; 'errors': list of messages,
     *     each starting with the spreadsheet row it is about.
     */
    public static function parse(array $rows): array {
        $criteria = [];
        $errors = [];
        $rowfailed = false;
        $error = function (int $row, string $identifier) use (&$errors, &$rowfailed): void {
            $rowfailed = true;
            $message = get_string('rubricimportrowerror', 'mod_videoassessment', (object) [
                'row' => $row,
                'error' => get_string($identifier, 'gradingform_rubric'),
            ]);
            if (!in_array($message, $errors)) {
                $errors[] = $message;
            }
        };

        foreach (array_slice(array_values($rows), 1) as $index => $cells) {
            $rownumber = $index + 2;
            $cells = array_values((array) $cells);
            $description = self::cell_text($cells[0] ?? null);

            $levels = [];
            $rowfailed = false;
            $hascontent = $description !== '';
            for ($column = 1; $column < count($cells); $column += 2) {
                $definition = self::cell_text($cells[$column]);
                $points = $cells[$column + 1] ?? null;
                if ($definition === '' && self::cell_text($points) === '') {
                    continue;
                }
                $hascontent = true;
                if ($definition === '') {
                    $error($rownumber, 'err_nodefinition');
                    continue;
                }
                $score = self::parse_score($points);
                if ($score === null) {
                    $error($rownumber, 'err_scoreformat');
                    continue;
                }
                $levels[] = ['definition' => $definition, 'score' => $score];
            }

            if (!$hascontent) {
                continue;
            }
            if ($description === '') {
                $error($rownumber, 'err_nodescription');
            }
            if ($rowfailed) {
                // A level with a mistake is left out, so counting the rest would add a second, misleading error.
                continue;
            }
            if (count($levels) < 2) {
                $error($rownumber, 'err_mintwolevels');
            } else if (count(array_unique(array_column($levels, 'score'))) === 1) {
                $error($rownumber, 'err_novariations');
            }
            $criteria[] = ['description' => $description, 'levels' => $levels];
        }

        // Points are never negative and differ within a criterion, so the
        // maximum is always above zero (the editor's err_totalscore).
        if (!$errors && !$criteria) {
            $errors[] = get_string('err_nocriteria', 'gradingform_rubric');
        }

        return ['criteria' => $errors ? [] : $criteria, 'errors' => $errors];
    }

    /**
     * The text of a cell, trimmed; numbers written without trailing zeros.
     *
     * @param mixed $value Cell value.
     * @return string
     */
    private static function cell_text($value): string {
        if ($value === null || is_bool($value)) {
            return '';
        }
        if (is_float($value) && floor($value) == $value && abs($value) < PHP_INT_MAX) {
            return (string) (int) $value;
        }
        return trim((string) $value);
    }

    /**
     * The points of a level: a number of zero or more, or null when it is not one.
     *
     * @param mixed $value Cell value.
     * @return float|null
     */
    private static function parse_score($value): ?float {
        if (is_int($value) || is_float($value)) {
            $score = (float) $value;
        } else {
            $score = unformat_float(self::cell_text($value), true);
            if ($score === null || $score === false) {
                return null;
            }
        }
        return (is_finite($score) && $score >= 0) ? $score : null;
    }

    /**
     * Whether a saved assessment uses the activity's rubric.
     *
     * Replacing the rubric then would leave those assessments pointing at
     * criteria that no longer exist, so the import refuses.
     *
     * @return bool
     */
    public function is_rubric_in_use(): bool {
        global $DB;

        [$areasql, $params] = $DB->get_in_or_equal(self::RUBRIC_AREAS, SQL_PARAMS_NAMED);
        $params += [
            'contextid' => $this->va->context->id,
            'component' => 'mod_videoassessment',
            'active' => \gradingform_instance::INSTANCE_STATUS_ACTIVE,
            'needupdate' => \gradingform_instance::INSTANCE_STATUS_NEEDUPDATE,
        ];

        return $DB->record_exists_sql(
            "SELECT gi.id
               FROM {grading_instances} gi
               JOIN {grading_definitions} gd ON gd.id = gi.definitionid
               JOIN {grading_areas} ga ON ga.id = gd.areaid
              WHERE ga.contextid = :contextid
                AND ga.component = :component
                AND ga.areaname $areasql
                AND gi.status IN (:active, :needupdate)",
            $params
        );
    }

    /**
     * The rubric controller of a grading area, made ready for rubrics.
     *
     * @param string $area Grading area; the teacher's by default.
     * @return \gradingform_rubric_controller
     */
    private function get_controller(string $area = self::SOURCE_AREA): \gradingform_rubric_controller {
        $manager = get_grading_manager($this->va->context, 'mod_videoassessment', $area);
        if ($manager->get_active_method() !== 'rubric') {
            $manager->set_active_method('rubric');
        }
        return $manager->get_controller('rubric');
    }

    /**
     * Whether the activity already has a rubric that the import would replace.
     *
     * @return bool
     */
    public function has_rubric(): bool {
        $definition = $this->get_controller()->get_definition();
        return !empty($definition->rubric_criteria);
    }

    /**
     * The grading page of the teacher's area, where the rubric is shown and edited.
     *
     * @return \moodle_url
     */
    public function get_manage_url(): \moodle_url {
        return new \moodle_url('/grade/grading/manage.php', ['areaid' => $this->get_controller()->get_areaid()]);
    }

    /**
     * Save criteria as the rubric of the teacher, self, peer and class assessments.
     *
     * Each area keeps its rubric's name, description and display options; a
     * new rubric is named after the activity. Every area is written here
     * rather than left to videoassessment_auto_duplicate_rubric(), which copies
     * the most recently changed rubric and could pick a stale one changed in
     * the same second.
     *
     * @param array $criteria Criteria as parse() returns them.
     * @return void
     * @throws \moodle_exception rubricimportinuse when a saved assessment uses the rubric.
     */
    public function save(array $criteria): void {
        global $DB;

        if ($this->is_rubric_in_use()) {
            throw new \moodle_exception('rubricimportinuse', 'mod_videoassessment');
        }

        $newcriteria = [];
        $levelid = 1;
        foreach (array_values($criteria) as $index => $criterion) {
            $levels = [];
            foreach ($criterion['levels'] as $level) {
                $levels['NEWID' . $levelid++] = [
                    'score' => $level['score'],
                    'definition' => $level['definition'],
                    'definitionformat' => FORMAT_MOODLE,
                ];
            }
            $newcriteria['NEWID' . ($index + 1)] = [
                'sortorder' => $index + 1,
                'description' => $criterion['description'],
                'descriptionformat' => FORMAT_MOODLE,
                'levels' => $levels,
            ];
        }

        $name = $this->get_controller()->get_definition()->name ?? '';
        if ($name === '') {
            $name = $this->va->va->name;
        }

        $transaction = $DB->start_delegated_transaction();
        foreach (self::RUBRIC_AREAS as $area) {
            $controller = $this->get_controller($area);
            $definition = $controller->get_definition_for_editing();
            if (empty($definition->name)) {
                $definition->name = $name;
            }
            if (!isset($definition->description_editor)) {
                $definition->description_editor = [
                    'text' => '',
                    'format' => FORMAT_HTML,
                    'itemid' => file_get_unused_draft_itemid(),
                ];
            }
            $definition->status = \gradingform_controller::DEFINITION_STATUS_READY;
            $definition->rubric['criteria'] = $newcriteria;
            $controller->update_definition($definition);
        }
        $transaction->allow_commit();
    }

    /**
     * The rows of the template: the activity's rubric, or an example when it has none.
     *
     * @return array[] Rows of cell values; numbers for points.
     */
    public function template_rows(): array {
        $criteria = [];
        $definition = $this->get_controller()->get_definition();
        if (!empty($definition->rubric_criteria)) {
            foreach ($definition->rubric_criteria as $criterion) {
                $levels = [];
                foreach ($criterion['levels'] as $level) {
                    $levels[] = ['definition' => $level['definition'], 'score' => (float) $level['score']];
                }
                $criteria[] = ['description' => $criterion['description'], 'levels' => $levels];
            }
        } else {
            $examplelevels = [];
            foreach ([5, 10, 15, 20] as $index => $score) {
                $examplelevels[] = [
                    'definition' => get_string('rubricimportexamplelevel' . ($index + 1), 'mod_videoassessment'),
                    'score' => (float) $score,
                ];
            }
            foreach ([1, 2] as $number) {
                $criteria[] = [
                    'description' => get_string('rubricimportexamplecriterion' . $number, 'mod_videoassessment'),
                    'levels' => $examplelevels,
                ];
            }
        }

        $levelcount = max(self::TEMPLATE_LEVELS, ...array_map(fn($c) => count($c['levels']), $criteria));
        $heading = [get_string('rubricimportcriterion', 'mod_videoassessment')];
        for ($number = 1; $number <= $levelcount; $number++) {
            $heading[] = get_string('rubricimportlevel', 'mod_videoassessment', $number);
            $heading[] = get_string('rubricimportpoints', 'mod_videoassessment');
        }

        $rows = [$heading];
        foreach ($criteria as $criterion) {
            $row = [$criterion['description']];
            foreach ($criterion['levels'] as $level) {
                $row[] = $level['definition'];
                $score = $level['score'];
                $row[] = floor($score) == $score ? (int) $score : $score;
            }
            $rows[] = $row;
        }
        return $rows;
    }

    /**
     * Build the template workbook.
     *
     * @return table_export
     */
    public function build_template(): table_export {
        $table = new table_export();
        $table->filename = get_string('rubricimporttemplatefile', 'mod_videoassessment', $this->va->cm->name);
        $table->add_sheet(get_string('pluginname', 'gradingform_rubric'));
        $rows = $this->template_rows();
        $table->set_column_width(0, 0, 40);
        for ($column = 1; $column < count($rows[0]); $column += 2) {
            $table->set_column_width($column, $column, 30);
            $table->set_column_width($column + 1, $column + 1, 8);
        }
        foreach ($rows as $rownumber => $cells) {
            foreach ($cells as $column => $value) {
                $table->set($rownumber, $column, $value);
            }
        }
        return $table;
    }
}
