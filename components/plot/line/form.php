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
 * Configurable Reports Extension — line chart form
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->libdir . '/formslib.php');

/**
 * Class line_form
 */
class line_form extends moodleform {

    public function definition(): void {
        global $CFG;

        $mform  =& $this->_form;
        $report = $this->_customdata['report'];

        $graphlibrary = get_config('block_configurablereports_extension', 'graphlibrary');

        if ($graphlibrary === 'chartjs') {
            $this->definition_chartjs($mform, $report, $CFG);
        } else {
            $this->definition_pchart($mform, $report, $CFG);
        }

        $this->add_action_buttons(true, get_string('add'));
    }

    // -------------------------------------------------------------------------
    // 列オプション構築（共通）
    // -------------------------------------------------------------------------

    private function get_column_options_indexed($report, $CFG): array {
        // Chart.js モード用：'index,colname' 形式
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

    private function get_column_options_simple($report, $CFG): array {
        // pChart モード用：数値インデックス形式
        $options = [0 => get_string('choose')];
        if ($report->type !== 'sql') {
            $components = cr_unserialize($this->_customdata['report']->components);
            if (!is_array($components) || empty($components['columns']['elements'])) {
                throw new moodle_exception('nocolumns');
            }
            foreach ($components['columns']['elements'] as $c) {
                $options[] = $c['summary'];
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
                        $i = 1;
                        foreach ($row as $colname => $value) {
                            $options[$i] = str_replace('_', ' ', $colname);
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

    // -------------------------------------------------------------------------
    // pChart フォーム（従来通り）
    // -------------------------------------------------------------------------

    private function definition_pchart($mform, $report, $CFG): void {
        $ext     = 'block_configurablereports_extension';
        $options = $this->get_column_options_simple($report, $CFG);

        $mform->addElement('header', 'crformheader', get_string('line', $ext), '');

        $mform->addElement('select', 'xaxis', get_string('xaxis', 'block_configurable_reports'), $options);
        $mform->addRule('xaxis', null, 'required', null, 'client');

        $mform->addElement('select', 'serieid', get_string('serieid', 'block_configurable_reports'), $options);
        $mform->addRule('serieid', null, 'required', null, 'client');

        $mform->addElement('select', 'yaxis', get_string('yaxis', 'block_configurable_reports'), $options);
        $mform->addRule('yaxis', null, 'required', null, 'client');

        $mform->addElement('checkbox', 'group', get_string('groupseries', 'block_configurable_reports'));
    }

    // -------------------------------------------------------------------------
    // Chart.js フォーム（X軸1列 + Y系列5行 + オプション）
    // -------------------------------------------------------------------------

    private function definition_chartjs($mform, $report, $CFG): void {
        $ext     = 'block_configurablereports_extension';
        $options = $this->get_column_options_indexed($report, $CFG);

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

        $fieldoptions = array_merge(['' => get_string('choose')], $options);

        $mform->addElement('header', 'crformheader', get_string('line', $ext), '');

        // X軸（必須・1列固定）
        $mform->addElement('select', 'xaxis', get_string('xaxis', 'block_configurable_reports'), $options);
        $mform->addRule('xaxis', null, 'required', null, 'client');

        // Y系列（固定5行）
        $mform->addElement('html',
            '<div class="form-group row">'
            . '<div class="col-md-3"><strong>' . get_string('line_series_field', $ext) . '</strong></div>'
            . '<div class="col-md-3"><strong>' . get_string('line_series_agg',   $ext) . '</strong></div>'
            . '<div class="col-md-3"><strong>' . get_string('line_series_label', $ext) . '</strong></div>'
            . '<div class="col-md-2"><strong>' . get_string('line_series_y2',    $ext) . '</strong></div>'
            . '</div>'
        );

        for ($i = 0; $i < 5; $i++) {
            $mform->addElement('html', '<div class="form-group row"><div class="col-md-1"><strong>' . ($i + 1) . '</strong></div><div class="col-md-3">');
            $mform->addElement('select',   "series_field[$i]", '', $fieldoptions);
            $mform->addElement('html', '</div><div class="col-md-3">');
            $mform->addElement('select',   "series_agg[$i]",   '', $aggregations);
            $mform->addElement('html', '</div><div class="col-md-3">');
            $mform->addElement('text',     "series_label[$i]", '', ['size' => 20]);
            $mform->addElement('html', '</div><div class="col-md-2">');
            $mform->addElement('checkbox', "series_y2[$i]",    '');
            $mform->addElement('html', '</div></div>');

            $mform->setType("series_label[$i]", PARAM_TEXT);
            $mform->setDefault("series_y2[$i]", 0);
        }

        // サイズ設定
        $mform->addElement('header', 'size', get_string('head_size', $ext));

        $mform->addElement('text', 'width', get_string('width', $ext));
        $mform->setDefault('width', 900);
        $mform->setType('width', PARAM_INT);

        $mform->addElement('text', 'height', get_string('height', $ext));
        $mform->setDefault('height', 500);
        $mform->setType('height', PARAM_INT);

        // Chart.js オプション
        $mform->addElement('header', 'chartjsoptions', get_string('head_chartjs_options', $ext));

        $mform->addElement('advcheckbox', 'smooth', get_string('line_smooth', $ext));
        $mform->setDefault('smooth', 0);
        $mform->addHelpButton('smooth', 'line_smooth', $ext);

        $mform->addElement('advcheckbox', 'filled', get_string('line_filled', $ext));
        $mform->setDefault('filled', 0);
        $mform->addHelpButton('filled', 'line_filled', $ext);

        $mform->addElement('advcheckbox', 'dualaxis', get_string('line_dualaxis', $ext));
        $mform->setDefault('dualaxis', 0);
        $mform->addHelpButton('dualaxis', 'line_dualaxis', $ext);

        $mform->addElement('select', 'nahandling', get_string('nahandling', $ext), [
            'exclude' => get_string('nahandling_exclude', $ext),
            'zero'    => get_string('nahandling_zero',    $ext),
        ]);
        $mform->setDefault('nahandling', 'exclude');
        $mform->addHelpButton('nahandling', 'nahandling', $ext);
    }

    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);

        $graphlibrary = get_config('block_configurablereports_extension', 'graphlibrary');
        if ($graphlibrary !== 'chartjs') {
            if ($data['xaxis'] == $data['yaxis']) {
                $errors['yaxis'] = get_string('xandynotequal', 'block_configurable_reports');
            }
        }

        return $errors;
    }
}