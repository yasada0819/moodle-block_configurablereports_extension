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
 * Configurable Reports Extension — pie chart form
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->libdir . '/formslib.php');

/**
 * Class pie_form
 *
 * pChart / Chart.js 共通フォーム。
 * データ設定（areaname / areavalue / group / カラーパレット）は両モード共通。
 * Chart.js 固有オプション（doughnut）は pChart モードでは無視される。
 */
class pie_form extends moodleform {

    public function definition(): void {
        global $CFG;

        $mform   =& $this->_form;
        $options = [];
        $report  = $this->_customdata['report'];
        $ext     = 'block_configurablereports_extension';

        // 列オプションの構築
        if ($report->type !== 'sql') {
            $components = cr_unserialize($this->_customdata['report']->components);
            if (!is_array($components) || empty($components['columns']['elements'])) {
                throw new moodle_exception('nocolumns');
            }
            foreach ($components['columns']['elements'] as $c) {
                if (!empty($c['summary'])) {
                    $options[] = $c['summary'];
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
                            $options[$i] = str_replace('_', ' ', $colname);
                            $i++;
                        }
                        break;
                    }
                    $rs->close();
                }
            }
        }

        // --- データ設定（pChart / Chart.js 共通） ---
        $mform->addElement('header', 'crformheader',
            get_string('coursefield', 'block_configurable_reports'), '');

        $mform->addElement('select', 'areaname',
            get_string('pieareaname', 'block_configurable_reports'), $options);
        $mform->addElement('select', 'areavalue',
            get_string('pieareavalue', 'block_configurable_reports'), $options);
        $mform->addElement('checkbox', 'group',
            get_string('groupvalues', 'block_configurable_reports'));

        // --- サイズ設定 ---
        $mform->addElement('header', 'size', get_string('head_size', $ext));

        $mform->addElement('text', 'width', get_string('width', $ext));
        $mform->setDefault('width', 500);
        $mform->setType('width', PARAM_INT);

        $mform->addElement('text', 'height', get_string('height', $ext));
        $mform->setDefault('height', 500);
        $mform->setType('height', PARAM_INT);

        // --- Chart.js オプション（pChart では無視される） ---
        $mform->addElement('header', 'chartjsoptions', get_string('head_chartjs_options', $ext));

        $mform->addElement('advcheckbox', 'doughnut', get_string('pie_doughnut', $ext));
        $mform->setDefault('doughnut', 0);
        $mform->addHelpButton('doughnut', 'pie_doughnut', $ext);

        // --- カラーパレット（既存・変更なし） ---
        $mform->addElement('header', 'legendheader',
            get_string('legendheader', 'block_configurable_reports'), '');
        $mform->addElement('static', 'legendheaderdesc',
            get_string('description', 'block_configurable_reports'),
            get_string('legendheaderdesc', 'block_configurable_reports'));

        $repeatarray   = [];
        $repeatarray[] = $mform->createElement('text', 'piechart_label',
            get_string('piechart_label', 'block_configurable_reports', '{no}'));
        $repeatarray[] = $mform->createElement('text', 'piechart_label_color',
            get_string('piechart_label_color', 'block_configurable_reports', '{no}'));
        $mform->setType('piechart_label',       PARAM_TEXT);
        $mform->setType('piechart_label_color', PARAM_TEXT);

        $this->repeat_elements(
            $repeatarray, 3, [],
            'piechart_label_repeats', 'piechart_add_colors', 1,
            get_string('piechart_add_colors', 'block_configurable_reports'),
            true
        );

        $mform->addElement('header', 'generalcolorpaletteheader',
            get_string('generalcolorpalette', 'block_configurable_reports'), '');
        $mform->addElement('textarea', 'generalcolorpalette',
            get_string('generalcolorpalette', 'block_configurable_reports'),
            'rows="10" cols="7"');
        $mform->addHelpButton('generalcolorpalette', 'generalcolorpalette', 'block_configurable_reports');

        $this->add_action_buttons(true, get_string('add'));
    }

    public function validation($data, $files): array {
        $errors = [];

        $length = count($data['piechart_label']);
        for ($i = 0; $i < $length; $i++) {
            if (!empty($data['piechart_label'][$i])) {
                if (empty($data['piechart_label_color'][$i]) ||
                    !preg_match('/^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/', $data['piechart_label_color'][$i])) {
                    $errors["piechart_label_color[$i]"] = get_string('invalidcolorcode', 'block_configurable_reports');
                }
            }
        }

        if (!empty($data['generalcolorpalette'])) {
            foreach (explode(PHP_EOL, $data['generalcolorpalette']) as $color) {
                if (!empty($color) && !preg_match('/^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/', trim($color))) {
                    $errors['generalcolorpalette'] = get_string('invalidcolorcode', 'block_configurable_reports');
                }
            }
        }

        return $errors;
    }
}