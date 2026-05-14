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

// --- グラフライブラリ ---
$string['heading_graph']      = 'グラフエンジン';
$string['graphlibrary']       = 'グラフライブラリ';
$string['graphlibrary_desc']  = 'グラフの描画に使用するライブラリを選択します。Chart.js はブラウザ上でインタラクティブに描画します。pChart は PNG 画像として描画します（レガシー）。';

// --- テンプレートエディタ ---
$string['templateeditor']         = 'テンプレートエディタ';
$string['templateeditor_desc']    = 'テンプレートエディタのモードを選択します。';
$string['templateeditor_classic'] = 'クラシック（テキストエディタ）';
$string['templateeditor_gui']     = 'GUIビルダー';

// --- 共通グラフキー ---
$string['label_field']      = 'ラベル列';
$string['label_field_help'] = 'グラフの軸の名前を提供する列を選択します';
$string['width']            = '幅';
$string['height']           = '高さ';
$string['head_data']        = 'グラフデータ';
$string['head_size']        = 'グラフサイズ';
$string['head_chartjs_options'] = 'Chart.js オプション';
$string['nahandling']         = '欠損値（NA）の扱い';
$string['nahandling_help']    = '集計時に数値以外または欠損値をどう扱うかを選択します。';
$string['nahandling_exclude'] = '集計から除外（デフォルト）';
$string['nahandling_zero']    = '0として扱う';

// --- 集計 ---
$string['aggregation_none']   = 'なし（生の値）';
$string['aggregation_count']  = '件数';
$string['aggregation_sum']    = '合計';
$string['aggregation_avg']    = '平均';
$string['aggregation_min']    = '最小値';
$string['aggregation_q1']     = 'Q1（第1四分位数）';
$string['aggregation_median'] = '中央値（Q2）';
$string['aggregation_q3']     = 'Q3（第3四分位数）';
$string['aggregation_max']    = '最大値';

// --- レーダーチャート ---
$string['radar']             = 'レーダーチャート';
$string['radar_scalemin']      = 'スケール最小値';
$string['radar_scalemin_help'] = 'レーダーのスケール最小値。空白で自動。';
$string['radar_scalemax']      = 'スケール最大値';
$string['radar_scalemax_help'] = 'レーダーのスケール最大値。空白で自動。例：パーセンテージの場合は 100。';
$string['radar_series_field']  = '列';
$string['radar_series_agg']    = '集計方法';
$string['radar_series_label']  = '凡例ラベル（任意）';
