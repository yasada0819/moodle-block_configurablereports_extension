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
 * Configurable Reports Extension — radar chart form
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;
require_once($CFG->libdir . '/formslib.php');

/**
 * Class radar_form
 */
class radar_form extends moodleform {

    public function definition(): void {
        global $CFG;

        $mform =& $this->_form;
        $options = [];
        $report = $this->_customdata['report'];

        if ($report->type !== 'sql') {
            $components = cr_unserialize($this->_customdata['report']->components);
            if (!is_array($components) || empty($components['columns']['elements'])) {
                throw new moodle_exception('nocolumns');
            }
            $columns = $components['columns']['elements'];
            $i = 0;
            foreach ($columns as $c) {
                if (!empty($c['summary'])) {
                    $key = "$i," . $c['summary'];
                    $options[$key] = str_replace('_', ' ', $c['summary']);
                    $i++;
                }
            }
        } else {
            require_once($CFG->dirroot . '/blocks/configurable_reports/report.class.php');
            require_once($CFG->dirroot . '/blocks/configurable_reports/reports/' . $report->type . '/report.class.php');
            $reportclassname = 'report_' . $report->type;
            $reportclass = new $reportclassname($report);
            $components = cr_unserialize($report->components);
            $config = $components['customsql']['config'] ?? new stdclass;
            if (isset($config->querysql)) {
                $sql = $config->querysql;
                $sql = $reportclass->prepare_sql($sql);
                if ($rs = $reportclass->execute_query($sql)) {
                    foreach ($rs as $row) {
                        $i = 0;
                        foreach ($row as $colname => $value) {
                            $key = "$i,$colname";
                            $options[$key] = str_replace('_', ' ', $colname);
                            $i++;
                        }
                        break;
                    }
                    $rs->close();
                }
            }
        }

        $ext = 'block_configurablereports_extension';

        // 集計方法の選択肢.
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

        $fieldoptions = array_merge(
            ['' => get_string('choose')],
            $options
        );

        // --- データ設定 ---
        $mform->addElement('header', 'crformheader',
            get_string('head_data', $ext), '');

        $mform->addElement('select', 'label_field',
            get_string('label_field', $ext), $options);
        $mform->addHelpButton('label_field', 'label_field', $ext);

        // 系列：固定5行、横並び.
        $mform->addElement('html',
            '<div class="form-group row">'
            . '<div class="col-md-3"><strong>' . get_string('radar_series_field', $ext) . '</strong></div>'
            . '<div class="col-md-3"><strong>' . get_string('radar_series_agg',   $ext) . '</strong></div>'
            . '<div class="col-md-4"><strong>' . get_string('radar_series_label', $ext) . '</strong></div>'
            . '</div>'
        );

        for ($i = 0; $i < 5; $i++) {
            $mform->addElement('html', '<div class="form-group row"><div class="col-md-1"><strong>' . ($i + 1) . '</strong></div><div class="col-md-3">');
            $mform->addElement('select', "series_field[$i]", '', $fieldoptions);
            $mform->addElement('html', '</div><div class="col-md-3">');
            $mform->addElement('select', "series_agg[$i]", '', $aggregations);
            $mform->addElement('html', '</div><div class="col-md-4">');
            $mform->addElement('text', "series_label[$i]", '', ['size' => 20]);
            $mform->addElement('html', '</div></div>');

            $mform->setType("series_label[$i]", PARAM_TEXT);
        }

        // --- サイズ設定 ---
        $mform->addElement('header', 'size',
            get_string('head_size', $ext));

        $mform->addElement('text', 'width', get_string('width', $ext));
        $mform->setDefault('width', 500);
        $mform->setType('width', PARAM_INT);

        $mform->addElement('text', 'height', get_string('height', $ext));
        $mform->setDefault('height', 500);
        $mform->setType('height', PARAM_INT);

        // --- Chart.js オプション ---
        $mform->addElement('header', 'chartjsoptions',
            get_string('head_chartjs_options', $ext));

        $mform->addElement('text', 'scalemin',
            get_string('radar_scalemin', $ext));
        $mform->setDefault('scalemin', '');
        $mform->setType('scalemin', PARAM_RAW);
        $mform->addHelpButton('scalemin', 'radar_scalemin', $ext);

        $mform->addElement('text', 'scalemax',
            get_string('radar_scalemax', $ext));
        $mform->setDefault('scalemax', '');
        $mform->setType('scalemax', PARAM_RAW);
        $mform->addHelpButton('scalemax', 'radar_scalemax', $ext);

        $nahandlings = [
            'exclude' => get_string('nahandling_exclude', $ext),
            'zero'    => get_string('nahandling_zero',    $ext),
        ];
        $mform->addElement('select', 'nahandling',
            get_string('nahandling', $ext), $nahandlings);
        $mform->setDefault('nahandling', 'exclude');
        $mform->addHelpButton('nahandling', 'nahandling', $ext);

        $this->add_action_buttons(true, get_string('add'));
    }
}
