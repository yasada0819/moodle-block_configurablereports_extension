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
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

$string['pluginname'] = 'Configurable Reports 拡張';

// --- Extension コンポーネント設定 ---
$string['heading_components']      = 'Extensionコンポーネント';
$string['heading_components_desc'] = '各コンポーネントを個別に有効・無効にできます。';

$string['use_plot']        = 'グラフプラグインを有効にする';
$string['use_plot_desc']   = '有効にすると、このExtensionのグラフプラグイン（Chart.js等）が組み込みのpChartの代わりに使用されます。';

$string['use_template']      = 'テンプレートレンダラーを有効にする';
$string['use_template_desc'] = '有効にすると、ExtensionのテンプレートレンダラーおよびGUIビルダーが使用されます。';

$string['use_permissions']      = '権限プラグインを有効にする';
$string['use_permissions_desc'] = '有効にすると、このExtensionの権限プラグイン（コースカスタムフィールド等）が使用できるようになります。';

// --- coursecustomfield 権限プラグイン ---
$string['coursecustomfield']             = 'コースカスタムフィールドの値';
$string['coursecustomfield_shortname']   = 'カスタムフィールド';
$string['coursecustomfield_value']       = '期待する値';
$string['coursecustomfield_value_help']  = '照合する値を入力してください。チェックボックス型は 1（オン）または 0（オフ）、セレクト型はラベルではなくオプション値を入力してください。';
$string['coursecustomfield_error_field'] = '指定したショートネームのカスタムフィールドが存在しません。';
