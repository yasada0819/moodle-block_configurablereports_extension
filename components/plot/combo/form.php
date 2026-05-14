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
 * Configurable Reports Extension — combo chart form
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->libdir . '/formslib.php');

/**
 * Class combo_form
 */
class combo_form extends moodleform {

    public function definition(): void {
        global $CFG;

        $mform  =& $this->_form;
        $options = [];
        $report  = $this->_customdata['report'];
        $ext     = 'block_configurablereports_extension';

        // 列の選択肢を構築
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

        // --- データ設定 ---
        $mform->addElement('header', 'crformheader', get_string('head_data', $ext), '');

        $mform->addElement('select', 'label_field',
            get_string('label_field', $ext), $options);
        $mform->addHelpButton('label_field', 'label_field', $ext);

        $barselect = $mform->addElement('select', 'bar_fields',
            get_string('combo_bar_fields', $ext), $options);
        $barselect->setMultiple(true);
        $mform->addHelpButton('bar_fields', 'combo_bar_fields', $ext);

        $lineselect = $mform->addElement('select', 'line_fields',
            get_string('combo_line_fields', $ext), $options);
        $lineselect->setMultiple(true);
        $mform->addHelpButton('line_fields', 'combo_line_fields', $ext);

        // --- サイズ設定 ---
        $mform->addElement('header', 'size', get_string('head_size', $ext));

        $mform->addElement('text', 'width', get_string('width', $ext));
        $mform->setDefault('width', 900);
        $mform->setType('width', PARAM_INT);

        $mform->addElement('text', 'height', get_string('height', $ext));
        $mform->setDefault('height', 500);
        $mform->setType('height', PARAM_INT);

        // --- Chart.js オプション ---
        $mform->addElement('header', 'chartjsoptions', get_string('head_chartjs_options', $ext));

        $mform->addElement('select', 'bargrouping',
            get_string('combo_bargrouping', $ext), [
                'grouped' => get_string('bargrouping_grouped', $ext),
                'stacked' => get_string('bargrouping_stacked', $ext),
            ]);
        $mform->setDefault('bargrouping', 'grouped');
        $mform->addHelpButton('bargrouping', 'combo_bargrouping', $ext);

        $mform->addElement('advcheckbox', 'smooth', get_string('line_smooth', $ext));
        $mform->setDefault('smooth', 0);
        $mform->addHelpButton('smooth', 'line_smooth', $ext);

        $mform->addElement('advcheckbox', 'filled', get_string('line_filled', $ext));
        $mform->setDefault('filled', 0);
        $mform->addHelpButton('filled', 'line_filled', $ext);

        $mform->addElement('advcheckbox', 'dualaxis', get_string('combo_dualaxis', $ext));
        $mform->setDefault('dualaxis', 0);
        $mform->addHelpButton('dualaxis', 'combo_dualaxis', $ext);

        $this->add_action_buttons(true, get_string('add'));
    }
}