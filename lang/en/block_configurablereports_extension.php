<?php
// --- line chart / pie chart ---
// これらのキーを lang/en/block_configurablereports_extension.php に追記する

// プラグイン表示名
$string['line'] = 'Line chart';
$string['pie']  = 'Pie chart';

// line 系列ヘッダ（bar で使っている line_series_* を Extension に追加）
$string['line_series_field'] = 'Column';
$string['line_series_agg']   = 'Aggregation';
$string['line_series_label'] = 'Legend label (optional)';
$string['line_series_y2']    = 'Y2 axis';

// line Chart.js オプション
$string['line_smooth']        = 'Smooth curves';
$string['line_smooth_help']   = 'Display lines as smooth curves instead of straight segments.';
$string['line_filled']        = 'Fill area';
$string['line_filled_help']   = 'Fill the area below each line.';
$string['line_dualaxis']      = 'Split Y axes';
$string['line_dualaxis_help'] = 'Display Y1 on the left axis and Y2 on the right axis. Useful when the two series have very different value ranges.';

// pie Chart.js オプション
$string['pie_doughnut']      = 'Doughnut style';
$string['pie_doughnut_help'] = 'Display as a doughnut chart instead of a pie chart.';