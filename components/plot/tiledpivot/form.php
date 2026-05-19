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
 * Configurable Reports Extension — tiled pivot chart form
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->libdir . '/formslib.php');

/**
 * Class tiledpivot_form
 */
class tiledpivot_form extends moodleform {

    public function definition(): void {
        global $CFG;

        $mform  =& $this->_form;
        $report = $this->_customdata['report'];
        $ext    = 'block_configurablereports_extension';

        $options = $this->get_column_options($report, $CFG);

        $aggregations = [
            'none'   => get_string('aggregation_none',   $ext),
            'count'  => get_string('aggregation_count',  $ext),
            'sum'    => get_string('aggregation_sum',    $ext),
            'avg'    => get_string('aggregation_avg',    $ext),
            'min'    => get_string('aggregation_min',    $ext),
            'q1'     => get_string('aggregation_q1',     $ext),
            'median' => get_string('aggregation_median', $ext),
            'q3'     => get_string('aggregation_q3',     $ext),
            'max'    => get_string('aggregation_max',    $ext),
        ];

        // --- データ設定 ---
        $mform->addElement('header', 'crformheader', get_string('head_data', $ext), '');

        $mform->addElement('select', 'tile_field',
            get_string('tiledpivot_tile_field', $ext), $options);
        $mform->addRule('tile_field', null, 'required', null, 'client');
        $mform->addHelpButton('tile_field', 'tiledpivot_tile_field', $ext);

        $mform->addElement('select', 'x_field',
            get_string('pivotchart_x_field', $ext), $options);
        $mform->addRule('x_field', null, 'required', null, 'client');
        $mform->addHelpButton('x_field', 'pivotchart_x_field', $ext);

        $mform->addElement('select', 'series_field',
            get_string('pivotchart_series_field', $ext), $options);
        $mform->addRule('series_field', null, 'required', null, 'client');
        $mform->addHelpButton('series_field', 'pivotchart_series_field', $ext);

        $mform->addElement('select', 'value_field',
            get_string('pivotchart_value_field', $ext), $options);
        $mform->addRule('value_field', null, 'required', null, 'client');
        $mform->addHelpButton('value_field', 'pivotchart_value_field', $ext);

        $mform->addElement('select', 'value_agg',
            get_string('pivotchart_value_agg', $ext), $aggregations);
        $mform->setDefault('value_agg', 'sum');
        $mform->addHelpButton('value_agg', 'pivotchart_value_agg', $ext);

        // --- グラフ設定 ---
        $mform->addElement('header', 'chartjsoptions', get_string('head_chartjs_options', $ext));

        $mform->addElement('select', 'charttype',
            get_string('tiledchart_charttype', $ext), [
                'bar'  => get_string('tiledchart_type_bar',  $ext),
                'line' => get_string('tiledchart_type_line', $ext),
                'area' => get_string('tiledchart_type_area', $ext),
            ]);
        $mform->setDefault('charttype', 'bar');

        $mform->addElement('select', 'bargrouping',
            get_string('bargrouping', $ext), [
                'grouped' => get_string('bargrouping_grouped', $ext),
                'stacked' => get_string('bargrouping_stacked', $ext),
            ]);
        $mform->setDefault('bargrouping', 'grouped');
        $mform->addHelpButton('bargrouping', 'bargrouping', $ext);

        $mform->addElement('select', 'tilecolumns',
            get_string('tiledchart_columns', $ext), [
                'auto' => get_string('tiledchart_columns_auto', $ext),
                '1' => '1', '2' => '2', '3' => '3',
                '4' => '4', '5' => '5', '6' => '6',
            ]);
        $mform->setDefault('tilecolumns', 'auto');
        $mform->addHelpButton('tilecolumns', 'tiledchart_columns', $ext);

        $mform->addElement('text', 'tilewidth',
            get_string('tiledchart_tilewidth', $ext));
        $mform->setDefault('tilewidth', 400);
        $mform->setType('tilewidth', PARAM_INT);
        $mform->addHelpButton('tilewidth', 'tiledchart_tilewidth', $ext);

        $mform->addElement('text', 'tileheight',
            get_string('tiledchart_tileheight', $ext));
        $mform->setDefault('tileheight', 300);
        $mform->setType('tileheight', PARAM_INT);
        $mform->addHelpButton('tileheight', 'tiledchart_tileheight', $ext);

        $mform->addElement('advcheckbox', 'show_legend',
            get_string('show_legend', $ext));
        $mform->setDefault('show_legend', 1);
        $mform->addHelpButton('show_legend', 'show_legend', $ext);

        $this->add_action_buttons(true, get_string('add'));
    }

    private function get_column_options($report, $CFG): array {
        $options = [];
        if ($report->type !== 'sql') {
            $components = cr_unserialize($this->_customdata['report']->components);
            if (!is_array($components) || empty($components['columns']['elements'])) {
                throw new moodle_exception('nocolumns');
            }
            $i = 0;
            foreach ($components['columns']['elements'] as $c) {
                if (!empty($c['summary'])) {
                    $options["$i," . $c['summary']] = str_replace('_', ' ', $c['summary']);
                    $i++;
                }
            }
        } else {
            require_once($CFG->dirroot . '/blocks/configurable_reports/report.class.php');
            require_once($CFG->dirroot . '/blocks/configurable_reports/reports/' . $report->type . '/report.class.php');
            $reportclassname = 'report_' . $report->type;
            $reportclass     = new $reportclassname($report);
            $components      = cr_unserialize($report->components);
            $config          = $components['customsql']['config'] ?? new stdclass;
            if (isset($config->querysql)) {
                $sql = $reportclass->prepare_sql($config->querysql);
                if ($rs = $reportclass->execute_query($sql)) {
                    foreach ($rs as $row) {
                        $i = 0;
                        foreach ($row as $colname => $value) {
                            $options["$i,$colname"] = str_replace('_', ' ', $colname);
                            $i++;
                        }
                        break;
                    }
                    $rs->close();
                }
            }
        }
        return $options;
    }
}
