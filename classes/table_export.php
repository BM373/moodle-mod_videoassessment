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
 * Table export utility for video assessment data.
 *
 * Collects cells sheet by sheet and sends them as an Excel workbook or, for
 * the first sheet only, as CSV. Integer and float values become number cells,
 * so totals paste into another spreadsheet as numbers; everything else is
 * written as text.
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class table_export {
    /**
     * The sheets in the order they are written.
     *
     * Each one holds its name, its cells indexed by row and column, the
     * number of rows and columns it spans, and its column widths.
     *
     * @var array[]
     */
    private $sheets = [];

    /**
     * Index of the sheet that set() writes to.
     *
     * @var int
     */
    private $current = -1;

    /**
     * Default filename for exported files.
     *
     * @var string
     */
    public $filename = 'rubric.xls';

    /**
     * Start a new sheet; set() writes to it from now on.
     *
     * @param string $name Sheet name shown on the workbook tab.
     * @return void
     */
    public function add_sheet(string $name): void {
        $this->sheets[] = ['name' => $name, 'data' => [], 'rows' => 0, 'columns' => 0, 'widths' => []];
        $this->current = count($this->sheets) - 1;
    }

    /**
     * Widen columns of the current sheet in the Excel workbook.
     *
     * @param int $first First column index (0-based)
     * @param int $last Last column index (0-based)
     * @param float $width Width in characters
     * @return void
     */
    public function set_column_width(int $first, int $last, float $width): void {
        if ($this->current < 0) {
            $this->add_sheet(get_string('pluginname', 'gradingform_rubric'));
        }
        $this->sheets[$this->current]['widths'][] = [$first, $last, $width];
    }

    /**
     * Set a value at specific row and column position of the current sheet.
     *
     * Without a sheet yet, one named "Rubric" is started first.
     *
     * @param int $row Row index (0-based)
     * @param int $column Column index (0-based)
     * @param string|int|float|null $value Value to store at the position
     * @return void
     */
    public function set($row, $column, $value) {
        if ($this->current < 0) {
            $this->add_sheet(get_string('pluginname', 'gradingform_rubric'));
        }
        $sheet = &$this->sheets[$this->current];
        $sheet['data'][$row][$column] = $value;
        $sheet['rows'] = max($sheet['rows'], $row + 1);
        $sheet['columns'] = max($sheet['columns'], $column + 1);
    }

    /**
     * The value stored at a position, or null when the cell is empty.
     *
     * @param int $row Row index (0-based)
     * @param int $column Column index (0-based)
     * @param int $sheet Sheet index (0-based)
     * @return string|int|float|null
     */
    public function get(int $row, int $column, int $sheet = 0) {
        return $this->sheets[$sheet]['data'][$row][$column] ?? null;
    }

    /**
     * The names of the sheets, in order.
     *
     * @return string[]
     */
    public function get_sheet_names(): array {
        return array_column($this->sheets, 'name');
    }

    /**
     * The number of rows a sheet spans.
     *
     * @param int $sheet Sheet index (0-based)
     * @return int
     */
    public function get_row_count(int $sheet = 0): int {
        return $this->sheets[$sheet]['rows'] ?? 0;
    }

    /**
     * Export table data to Excel format.
     *
     * Generates an Excel workbook with one worksheet per sheet and sends it
     * to the browser for download.
     *
     * @return void
     */
    public function xls() {
        global $CFG;
        require_once($CFG->libdir . '/excellib.class.php');

        $workbook = new \MoodleExcelWorkbook('-');
        $workbook->send($this->filename);

        foreach ($this->sheets as $sheet) {
            $xls = $workbook->add_worksheet($sheet['name']);
            foreach ($sheet['data'] as $row => $cells) {
                foreach ($cells as $column => $value) {
                    if (is_int($value) || is_float($value)) {
                        $xls->write_number($row, $column, $value);
                    } else if ($value !== null) {
                        $xls->write_string($row, $column, $value);
                    }
                }
            }
            foreach ($sheet['widths'] as [$first, $last, $width]) {
                $xls->set_column($first, $last, $width);
            }
        }

        $workbook->close();
    }

    /**
     * Export the first sheet to CSV format.
     *
     * Generates CSV output with proper escaping for special characters
     * and sends it directly to the browser with UTF-8 encoding. A CSV file
     * holds one table, so further sheets are left out.
     *
     * @return void
     */
    public function csv() {
        header('Content-Type: text/plain; charset=UTF-8');
        echo $this->to_csv();
    }

    /**
     * The first sheet as CSV text.
     *
     * @return string
     */
    public function to_csv(): string {
        $o = '';
        $sheet = $this->sheets[0] ?? ['data' => [], 'rows' => 0, 'columns' => 0];

        for ($row = 0; $row < $sheet['rows']; $row++) {
            for ($column = 0; $column < $sheet['columns']; $column++) {
                if (isset($sheet['data'][$row][$column])) {
                    $value = (string) $sheet['data'][$row][$column];
                    if (preg_match('/[,"\n]/', $value)) {
                        $value = '"' . str_replace('"', '""', $value) . '"';
                    }
                    $o .= $value;
                }
                if ($column < $sheet['columns'] - 1) {
                    $o .= ',';
                }
            }
            $o .= "\n";
        }

        return $o;
    }
}
