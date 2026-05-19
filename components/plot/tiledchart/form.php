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
 * Configurable Reports Extension — tiled chart form
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->libdir . '/formslib.php');

/**
 * Class tiledchart_form
 */
class tiledchart_form extends moodleform {

    public function definition(): void {
        global $CFG;

        $mform  =& $this->_form;
        $report = $this->_customdata['report'];
        $ext    = 'block_configurablereports_extension';

        // 列の選択肢を構築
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

        $mform->addElement('select', 'group_field',
            get_string('tiledchart_group_field', $ext), $options);
        $mform->addHelpButton('group_field', 'tiledchart_group_field', $ext);

        $mform->addElement('select', 'x_field',
            get_string('tiledchart_x_field', $ext), $options);
        $mform->addHelpButton('x_field', 'tiledchart_x_field', $ext);

        $fieldoptions = array_merge(['' => get_string('choose')], $options);

        // Y系列（固定5行）
        $mform->addElement('html',
            '<div class="form-group row">'
            . '<div class="col-md-3"><strong>' . get_string('line_series_field', $ext) . '</strong></div>'
            . '<div class="col-md-3"><strong>' . get_string('line_series_agg',   $ext) . '</strong></div>'
            . '<div class="col-md-4"><strong>' . get_string('line_series_label', $ext) . '</strong></div>'
            . '</div>'
        );

        for ($i = 0; $i < 5; $i++) {
            $mform->addElement('html', '<div class="form-group row"><div class="col-md-1"><strong>' . ($i + 1) . '</strong></div><div class="col-md-3">');
            $mform->addElement('select', "series_field[$i]", '', $fieldoptions);
            $mform->addElement('html', '</div><div class="col-md-3">');
            $mform->addElement('select', "series_agg[$i]",   '', $aggregations);
            $mform->addElement('html', '</div><div class="col-md-4">');
            $mform->addElement('text',   "series_label[$i]", '', ['size' => 20]);
            $mform->addElement('html', '</div></div>');
            $mform->setType("series_label[$i]", PARAM_TEXT);
        }

        // --- グラフ設定 ---
        $mform->addElement('header', 'chartjsoptions', get_string('head_chartjs_options', $ext));

        $mform->addElement('select', 'charttype',
            get_string('tiledchart_charttype', $ext), [
                'bar'      => get_string('tiledchart_type_bar',      $ext),
                'line'     => get_string('tiledchart_type_line',     $ext),
                'area'     => get_string('tiledchart_type_area',     $ext),
                'pie'      => get_string('tiledchart_type_pie',      $ext),
                'doughnut' => get_string('tiledchart_type_doughnut', $ext),
                'radar'    => get_string('tiledchart_type_radar',    $ext),
            ]);
        $mform->setDefault('charttype', 'bar');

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
        $mform->setDefault('tileheight', 280);
        $mform->setType('tileheight', PARAM_INT);
        $mform->addHelpButton('tileheight', 'tiledchart_tileheight', $ext);

        $mform->addElement('select', 'nahandling',
            get_string('nahandling', $ext), [
                'exclude' => get_string('nahandling_exclude', $ext),
                'zero'    => get_string('nahandling_zero',    $ext),
            ]);
        $mform->setDefault('nahandling', 'exclude');
        $mform->addHelpButton('nahandling', 'nahandling', $ext);

        $mform->addElement('advcheckbox', 'show_legend',
            get_string('show_legend', $ext));
        $mform->setDefault('show_legend', 1);
        $mform->addHelpButton('show_legend', 'show_legend', $ext);

        $this->add_action_buttons(true, get_string('add'));
    }
}
