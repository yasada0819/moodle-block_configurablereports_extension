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
 * Configurable Reports Extension — settings
 *
 * block_configurable_reports の管理画面から include される想定。
 * （本家 settings.php の末尾で useextension=ON のとき読み込む）
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if ($ADMIN->fulltree) {

    // --- グラフエンジン ---

    $settings->add(new admin_setting_heading(
        'block_configurablereports_extension/heading_graph',
        get_string('heading_graph', 'block_configurablereports_extension'),
        ''
    ));

    $settings->add(new admin_setting_configselect(
        'block_configurablereports_extension/graphlibrary',
        get_string('graphlibrary', 'block_configurablereports_extension'),
        get_string('graphlibrary_desc', 'block_configurablereports_extension'),
        'pchart',
        [
            'pchart'  => 'pChart (default)',
            'chartjs' => 'Chart.js',
        ]
    ));

    // --- テンプレートエディタ ---

    $settings->add(new admin_setting_configselect(
        'block_configurablereports_extension/templateeditor',
        get_string('templateeditor', 'block_configurablereports_extension'),
        get_string('templateeditor_desc', 'block_configurablereports_extension'),
        'classic',
        [
            'classic' => get_string('templateeditor_classic', 'block_configurablereports_extension'),
            'gui'     => get_string('templateeditor_gui',     'block_configurablereports_extension'),
        ]
    ));

    // --- Extension コンポーネント個別 ON/OFF ---

    $settings->add(new admin_setting_heading(
        'block_configurablereports_extension/heading_components',
        get_string('heading_components', 'block_configurablereports_extension'),
        get_string('heading_components_desc', 'block_configurablereports_extension')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'block_configurablereports_extension/use_plot',
        get_string('use_plot', 'block_configurablereports_extension'),
        get_string('use_plot_desc', 'block_configurablereports_extension'),
        0  // デフォルト OFF
    ));

    $settings->add(new admin_setting_configcheckbox(
        'block_configurablereports_extension/use_template',
        get_string('use_template', 'block_configurablereports_extension'),
        get_string('use_template_desc', 'block_configurablereports_extension'),
        0  // デフォルト OFF
    ));

    $settings->add(new admin_setting_configcheckbox(
        'block_configurablereports_extension/use_permissions',
        get_string('use_permissions', 'block_configurablereports_extension'),
        get_string('use_permissions_desc', 'block_configurablereports_extension'),
        1  // デフォルト ON（permissionsは軽量・副作用が少ないため）
    ));

}
