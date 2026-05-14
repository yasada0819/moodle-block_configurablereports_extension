<?php
// --- line chart / pie chart ---
// これらのキーを lang/ja/block_configurablereports_extension.php に追記する

// プラグイン表示名
$string['line'] = '折れ線グラフ';
$string['pie']  = '円グラフ';

// line 系列ヘッダ
$string['line_series_field'] = '列';
$string['line_series_agg']   = '集計方法';
$string['line_series_label'] = '凡例ラベル（任意）';
$string['line_series_y2']    = 'Y2軸';

// line Chart.js オプション
$string['line_smooth']        = 'スムーズ曲線';
$string['line_smooth_help']   = '直線の代わりに滑らかな曲線で結びます。';
$string['line_filled']        = 'エリア塗りつぶし';
$string['line_filled_help']   = '折れ線の下の領域を塗りつぶします。';
$string['line_dualaxis']      = 'Y軸を分ける';
$string['line_dualaxis_help'] = 'Y軸1を左軸、Y軸2を右軸として分けて表示します。値の範囲が大きく異なる場合に有用です。';

// pie Chart.js オプション
$string['pie_doughnut']      = 'ドーナツスタイル';
$string['pie_doughnut_help'] = '円グラフの代わりにドーナツチャートとして表示します。';