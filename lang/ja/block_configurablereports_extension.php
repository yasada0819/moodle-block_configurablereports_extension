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

$string['pluginname'] = 'Configurable Reports 拡張（旧版）';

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
$string['label_field']          = 'ラベル列';
$string['label_field_help']     = 'グラフの軸の名前を提供する列を選択します';
$string['width']                = '幅';
$string['height']               = '高さ';
$string['head_data']            = 'グラフデータ';
$string['head_size']            = 'グラフサイズ';
$string['head_chartjs_options'] = 'Chart.js オプション';
$string['nahandling']           = '欠損値（NA）の扱い';
$string['nahandling_help']      = '集計時に数値以外または欠損値をどう扱うかを選択します。';
$string['nahandling_exclude']   = '集計から除外（デフォルト）';
$string['nahandling_zero']      = '0として扱う';

$string['show_legend']      = '凡例を表示する';
$string['show_legend_help'] = 'グラフの凡例を表示します。系列が多い場合はチェックを外すと見やすくなります。凡例を非表示にした場合も、マウスオーバーで各系列の値を確認できます。';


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
$string['radar']               = 'レーダーチャート';
$string['radar_scalemin']      = 'スケール最小値';
$string['radar_scalemin_help'] = 'レーダーのスケール最小値。空白で自動。';
$string['radar_scalemax']      = 'スケール最大値';
$string['radar_scalemax_help'] = 'レーダーのスケール最大値。空白で自動。例：パーセンテージの場合は 100。';
$string['radar_series_field']  = '列';
$string['radar_series_agg']    = '集計方法';
$string['radar_series_label']  = '凡例ラベル（任意）';

// --- 棒グラフ ---
$string['bar'] = '棒グラフ';

$string['bardirection']            = '棒の向き';
$string['bardirection_help']       = '棒グラフの向きを選択します。';
$string['bardirection_vertical']   = '縦';
$string['bardirection_horizontal'] = '横';

$string['bargrouping']         = 'グループ分け';
$string['bargrouping_help']    = '複数の系列を横並べにするか積み上げにするかを選択します。';
$string['bargrouping_grouped'] = '横並べ';
$string['bargrouping_stacked'] = '積み上げ';

$string['reversedatasets']      = '系列の順番を逆にする';
$string['reversedatasets_help'] = '積み上げ順を逆にします。';

$string['histogram']      = 'ヒストグラムモード';
$string['histogram_help'] = '棒と棒の間の隙間をなくします（度数分布表などに有用）。';

// --- 折れ線グラフ ---
$string['line'] = '折れ線グラフ';

$string['line_series_field'] = '列';
$string['line_series_agg']   = '集計方法';
$string['line_series_label'] = '凡例ラベル（任意）';
$string['line_series_y2']    = 'Y2軸';

$string['line_smooth']        = 'スムーズ曲線';
$string['line_smooth_help']   = '直線の代わりに滑らかな曲線で結びます。';
$string['line_filled']        = 'エリア塗りつぶし';
$string['line_filled_help']   = '折れ線の下の領域を塗りつぶします。';
$string['line_dualaxis']      = 'Y軸を分ける';
$string['line_dualaxis_help'] = 'Y軸1を左軸、Y軸2を右軸として分けて表示します。値の範囲が大きく異なる場合に有用です。';

// --- 円グラフ ---
$string['pie'] = '円グラフ';

$string['pie_doughnut']      = 'ドーナツスタイル';
$string['pie_doughnut_help'] = '円グラフの代わりにドーナツチャートとして表示します。';

// --- 散布図 / バブルチャート ---
$string['scatter'] = '散布図 / バブルチャート';

$string['scatter_label_none']       = 'なし（1系列）';
$string['scatter_label_field']      = '色分け列（任意）';
$string['scatter_label_field_help'] = '点のグループ化・色分けに使用する列を選択します。「なし」を選択すると全点を同色で表示します。';
$string['scatter_x_field']          = 'X軸列';
$string['scatter_x_field_help']     = 'X軸の値として使用する数値列を選択します。';
$string['scatter_y_field']          = 'Y軸列';
$string['scatter_y_field_help']     = 'Y軸の値として使用する数値列を選択します。';
$string['scatter_r_field']          = 'バブルサイズ列（任意）';
$string['scatter_r_field_help']     = 'バブルサイズに使用する数値列を選択します。「なし」を選択すると固定サイズの散布図として表示されます。';
$string['scatter_rscale']           = 'バブルサイズのスケーリング';
$string['scatter_rscale_auto']      = '自動（最大値に合わせてスケール）';
$string['scatter_rscale_manual']    = '手動（生の値をそのまま使用）';
$string['scatter_rdefault']         = 'デフォルトの点 / バブルサイズ';
$string['scatter_rdefault_help']    = 'バブル列が未選択のときの点のサイズ。自動スケーリング時の最大バブルサイズにも使用されます。';

// --- コンボチャート（棒 + 折れ線） ---
$string['combo'] = 'コンボチャート（棒 + 折れ線）';

$string['combo_bar_fields']       = '棒グラフ系列';
$string['combo_bar_fields_help']  = '棒グラフとして表示する列を選択します（複数選択可）。';
$string['combo_line_fields']      = '折れ線系列';
$string['combo_line_fields_help'] = '折れ線グラフとして表示する列を選択します（複数選択可）。';
$string['combo_bargrouping']      = '棒のグループ分け';
$string['combo_bargrouping_help'] = '複数の棒グラフ系列の表示方法を選択します。';
$string['combo_dualaxis']         = 'Y軸を分ける';
$string['combo_dualaxis_help']    = '棒グラフを左軸、折れ線を右軸として分けます。値の範囲が大きく異なる場合に有用です。';

// --- タイルチャート ---
$string['tiledchart'] = 'タイルチャート';

$string['tiledchart_group_field']      = 'グループ列（タイルキー）';
$string['tiledchart_group_field_help'] = 'タイルの分割に使用する列。ユニークな値ごとに1つのグラフを生成します。';
$string['tiledchart_x_field']          = 'X軸 / ラベル列';
$string['tiledchart_x_field_help']     = 'bar/line/area: X軸ラベル。pie/doughnut: スライスのラベル。radar: 軸の名前。';

$string['tiledchart_charttype']     = 'グラフタイプ';
$string['tiledchart_type_bar']      = '棒グラフ';
$string['tiledchart_type_line']     = '折れ線グラフ';
$string['tiledchart_type_area']     = '面グラフ';
$string['tiledchart_type_pie']      = '円グラフ';
$string['tiledchart_type_doughnut'] = 'ドーナツ';
$string['tiledchart_type_radar']    = 'レーダー';

$string['tiledchart_columns']      = '1行あたりのタイル数';
$string['tiledchart_columns_help'] = '1行に並べるタイルの数。「自動」はタイル幅の設定に基づいて自動決定します。';
$string['tiledchart_columns_auto'] = '自動';

$string['tiledchart_tilewidth']       = 'タイルの幅（px）';
$string['tiledchart_tilewidth_help']  = '各タイルの幅（ピクセル）。列数が「自動」のときに使用されます。';
$string['tiledchart_tileheight']      = 'タイルの高さ（px）';
$string['tiledchart_tileheight_help'] = '各タイルの高さ（ピクセル）。';

// --- タイル散布図 / バブルチャート ---
$string['tiledscatter'] = 'タイル散布図 / バブルチャート';

// --- ピボットチャート ---
$string['pivotchart'] = 'ピボットチャート';

$string['pivotchart_x_field']           = 'X軸の列';
$string['pivotchart_x_field_help']      = 'X軸ラベルになる列を選択します（例：氏名、日付）。この列の値の種類がX軸の目盛りになります。';
$string['pivotchart_series_field']      = 'シリーズの列（色分け）';
$string['pivotchart_series_field_help'] = '棒や線の色分けに使う列を選択します（例：科目、カテゴリ）。この列の値の種類がそれぞれ1つの色（系列）になります。';
$string['pivotchart_value_field']       = '値の列';
$string['pivotchart_value_field_help']  = 'Y軸にプロットする数値列を選択します。';
$string['pivotchart_value_agg']         = '集計方法';
$string['pivotchart_value_agg_help']    = 'X軸とシリーズの組み合わせが複数行ある場合の集計方法を選択します。合計はSum、平均はAverage、行数をカウントするにはCountを選択してください（Countの場合は値列の内容を問わず行数をカウントします）。';

// --- タイルピボットチャート ---
$string['tiledpivot'] = 'タイルピボットチャート';

$string['tiledpivot_tile_field']      = 'タイル分割の列';
$string['tiledpivot_tile_field_help'] = 'タイルの分割単位になる列を選択します（例：年度、クラス）。この列の値の種類がそれぞれ1つのタイルになります。';


// --- テンプレート GUIビルダー ---
$string['template_ph_graphs']     = 'すべてのグラフ（##graphs##）';
$string['template_ph_table']      = 'レポートテーブル（##reporttable##）';
$string['template_ph_reportname'] = 'レポート名（##reportname##）';
$string['template_ph_pagination'] = 'ページング（##pagination##）';
$string['template_ph_export']     = 'エクスポートオプション（##exportoptions##）';
$string['template_gui_loading']   = 'GUIビルダーを読み込み中...';