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
 * Configurable Reports Extension — tiled scatter / bubble chart form
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->libdir . '/formslib.php');

/**
 * Class tiledscatter_form
 */
class tiledscatter_form extends moodleform {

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

        $noneoptions = array_merge(
            ['none' => get_string('scatter_label_none', $ext)],
            $options
        );

        // --- データ設定 ---
        $mform->addElement('header', 'crformheader', get_string('head_data', $ext), '');

        $mform->addElement('select', 'group_field',
            get_string('tiledchart_group_field', $ext), $options);
        $mform->addHelpButton('group_field', 'tiledchart_group_field', $ext);

        $mform->addElement('select', 'label_field',
            get_string('scatter_label_field', $ext), $noneoptions);
        $mform->setDefault('label_field', 'none');
        $mform->addHelpButton('label_field', 'scatter_label_field', $ext);

        $mform->addElement('select', 'x_field',
            get_string('scatter_x_field', $ext), $options);
        $mform->addHelpButton('x_field', 'scatter_x_field', $ext);

        $mform->addElement('select', 'y_field',
            get_string('scatter_y_field', $ext), $options);
        $mform->addHelpButton('y_field', 'scatter_y_field', $ext);

        $mform->addElement('select', 'r_field',
            get_string('scatter_r_field', $ext), $noneoptions);
        $mform->setDefault('r_field', 'none');
        $mform->addHelpButton('r_field', 'scatter_r_field', $ext);

        $mform->addElement('select', 'rscale',
            get_string('scatter_rscale', $ext), [
                'auto'   => get_string('scatter_rscale_auto',   $ext),
                'manual' => get_string('scatter_rscale_manual', $ext),
            ]);
        $mform->setDefault('rscale', 'auto');

        $mform->addElement('text', 'rdefault',
            get_string('scatter_rdefault', $ext));
        $mform->setDefault('rdefault', 5);
        $mform->setType('rdefault', PARAM_INT);
        $mform->addHelpButton('rdefault', 'scatter_rdefault', $ext);

        // --- グラフ設定 ---
        $mform->addElement('header', 'chartjsoptions', get_string('head_chartjs_options', $ext));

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
        $mform->setDefault('tileheight', 400);
        $mform->setType('tileheight', PARAM_INT);
        $mform->addHelpButton('tileheight', 'tiledchart_tileheight', $ext);

        $this->add_action_buttons(true, get_string('add'));
    }
}