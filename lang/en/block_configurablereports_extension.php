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

$string['pluginname'] = 'Configurable Reports Extension (legacy)';

// --- Extension component settings ---
$string['heading_components']      = 'Extension components';
$string['heading_components_desc'] = 'Enable or disable each component of the Extension independently.';

$string['use_plot']        = 'Enable plot (graph) plugins';
$string['use_plot_desc']   = 'When enabled, graph plugins from this Extension will be used instead of the built-in pChart plugins.';

$string['use_template']      = 'Enable template renderer';
$string['use_template_desc'] = 'When enabled, the Extension template renderer (GUI builder etc.) will be used.';

$string['use_permissions']      = 'Enable permission plugins';
$string['use_permissions_desc'] = 'When enabled, permission plugins from this Extension (e.g. Course custom field) will be available.';

// --- coursecustomfield permission plugin ---
$string['coursecustomfield']             = 'Course custom field value';
$string['coursecustomfield_shortname']   = 'Custom field';
$string['coursecustomfield_value']       = 'Expected value';
$string['coursecustomfield_value_help']  = 'Enter the value to match. For checkboxes, use 1 (checked) or 0 (unchecked). For select fields, use the option value (not the label).';
$string['coursecustomfield_error_field'] = 'The specified custom field shortname does not exist.';

// --- graph library ---
$string['heading_graph']      = 'Graph engine';
$string['graphlibrary']       = 'Graph library';
$string['graphlibrary_desc']  = 'Select the library used to render graphs. Chart.js renders interactively in the browser; pChart renders as a PNG image (legacy).';

// --- template editor ---
$string['templateeditor']         = 'Template editor';
$string['templateeditor_desc']    = 'Select the template editor mode.';
$string['templateeditor_classic'] = 'Classic (text editor)';
$string['templateeditor_gui']     = 'GUI builder';

// --- common plot keys ---
$string['label_field']          = 'Label field';
$string['label_field_help']     = 'The field that provides names for the things represented in the graph';
$string['width']                = 'Width';
$string['height']               = 'Height';
$string['head_data']            = 'Graph data';
$string['head_size']            = 'Graph size';
$string['head_chartjs_options'] = 'Chart.js options';
$string['nahandling']           = 'Handle missing values (NA)';
$string['nahandling_help']      = 'How to treat non-numeric or missing values when aggregating.';
$string['nahandling_exclude']   = 'Exclude from aggregation (default)';
$string['nahandling_zero']      = 'Treat as zero';

$string['show_legend']      = 'Show legend';
$string['show_legend_help'] = 'Display the chart legend. Uncheck to hide the legend and reduce clutter, especially when there are many series.';

// --- aggregation ---
$string['aggregation_none']   = 'None (raw values)';
$string['aggregation_count']  = 'Count';
$string['aggregation_sum']    = 'Sum';
$string['aggregation_avg']    = 'Average';
$string['aggregation_min']    = 'Min';
$string['aggregation_q1']     = 'Q1 (25th percentile)';
$string['aggregation_median'] = 'Median (Q2)';
$string['aggregation_q3']     = 'Q3 (75th percentile)';
$string['aggregation_max']    = 'Max';


// --- radar chart ---
$string['radar']               = 'Radar chart';
$string['radar_scalemin']      = 'Scale minimum';
$string['radar_scalemin_help'] = 'Minimum value of the radar scale. Leave blank for auto.';
$string['radar_scalemax']      = 'Scale maximum';
$string['radar_scalemax_help'] = 'Maximum value of the radar scale. Leave blank for auto. e.g. 100 for percentage scores.';
$string['radar_series_field']  = 'Column';
$string['radar_series_agg']    = 'Aggregation';
$string['radar_series_label']  = 'Legend label (optional)';

// --- bar chart ---
$string['bar'] = 'Bar chart';

$string['bardirection']            = 'Bar direction';
$string['bardirection_help']       = 'Select the direction of the bars.';
$string['bardirection_vertical']   = 'Vertical';
$string['bardirection_horizontal'] = 'Horizontal';

$string['bargrouping']         = 'Grouping';
$string['bargrouping_help']    = 'Select how multiple datasets are displayed.';
$string['bargrouping_grouped'] = 'Grouped (side by side)';
$string['bargrouping_stacked'] = 'Stacked';

$string['reversedatasets']      = 'Reverse dataset order';
$string['reversedatasets_help'] = 'Reverse the stacking order of datasets.';

$string['histogram']      = 'Histogram mode';
$string['histogram_help'] = 'Remove gaps between bars (useful for frequency distributions).';

// --- line chart ---
$string['line'] = 'Line chart';

$string['line_series_field'] = 'Column';
$string['line_series_agg']   = 'Aggregation';
$string['line_series_label'] = 'Legend label (optional)';
$string['line_series_y2']    = 'Y2 axis';

$string['line_smooth']        = 'Smooth curves';
$string['line_smooth_help']   = 'Display lines as smooth curves instead of straight segments.';
$string['line_filled']        = 'Fill area';
$string['line_filled_help']   = 'Fill the area below each line.';
$string['line_dualaxis']      = 'Split Y axes';
$string['line_dualaxis_help'] = 'Display Y1 on the left axis and Y2 on the right axis. Useful when the two series have very different value ranges.';

// --- pie chart ---
$string['pie'] = 'Pie chart';

$string['pie_doughnut']      = 'Doughnut style';
$string['pie_doughnut_help'] = 'Display as a doughnut chart instead of a pie chart.';

// --- scatter / bubble chart ---
$string['scatter'] = 'Scatter / Bubble chart';

$string['scatter_label_none']       = 'None (single series)';
$string['scatter_label_field']      = 'Color group column (optional)';
$string['scatter_label_field_help'] = 'Select a column to group and color-code the points. Leave as "None" to display all points in a single color.';
$string['scatter_x_field']          = 'X axis column';
$string['scatter_x_field_help']     = 'Select a numeric column to use as the X axis value.';
$string['scatter_y_field']          = 'Y axis column';
$string['scatter_y_field_help']     = 'Select a numeric column to use as the Y axis value.';
$string['scatter_r_field']          = 'Bubble size column (optional)';
$string['scatter_r_field_help']     = 'Select a numeric column to use as bubble size. Leave as "None" to display as a scatter plot with fixed point size.';
$string['scatter_rscale']           = 'Bubble size scaling';
$string['scatter_rscale_auto']      = 'Auto (scale to max)';
$string['scatter_rscale_manual']    = 'Manual (use raw value)';
$string['scatter_rdefault']         = 'Default point / bubble size';
$string['scatter_rdefault_help']    = 'Point size when no bubble column is selected. Also used as the maximum bubble size in auto scaling.';

// --- combo chart (bar + line) ---
$string['combo'] = 'Combo chart (bar + line)';

$string['combo_bar_fields']       = 'Bar chart series';
$string['combo_bar_fields_help']  = 'Select one or more columns to display as bar charts.';
$string['combo_line_fields']      = 'Line chart series';
$string['combo_line_fields_help'] = 'Select one or more columns to display as line charts.';
$string['combo_bargrouping']      = 'Bar grouping';
$string['combo_bargrouping_help'] = 'Select how multiple bar series are displayed.';
$string['combo_dualaxis']         = 'Dual Y axis';
$string['combo_dualaxis_help']    = 'Use separate Y axes for bar (left) and line (right) series. Useful when the value ranges differ significantly.';

// --- tiled chart ---
$string['tiledchart'] = 'Tiled chart';

$string['tiledchart_group_field']      = 'Group column (tile key)';
$string['tiledchart_group_field_help'] = 'The column used to split data into tiles. One chart is generated per unique value.';
$string['tiledchart_x_field']          = 'X axis / label column';
$string['tiledchart_x_field_help']     = 'bar/line/area: X axis label. pie/doughnut: slice label. radar: axis name.';

$string['tiledchart_charttype']    = 'Chart type';
$string['tiledchart_type_bar']     = 'Bar';
$string['tiledchart_type_line']    = 'Line';
$string['tiledchart_type_area']    = 'Area';
$string['tiledchart_type_pie']     = 'Pie';
$string['tiledchart_type_doughnut'] = 'Doughnut';
$string['tiledchart_type_radar']   = 'Radar';

$string['tiledchart_columns']      = 'Columns per row';
$string['tiledchart_columns_help'] = 'Number of tiles per row. "Auto" uses the tile width setting to determine how many fit.';
$string['tiledchart_columns_auto'] = 'Auto';

$string['tiledchart_tilewidth']      = 'Tile width (px)';
$string['tiledchart_tilewidth_help'] = 'Width of each tile in pixels. Used when columns is set to Auto.';
$string['tiledchart_tileheight']      = 'Tile height (px)';
$string['tiledchart_tileheight_help'] = 'Height of each tile in pixels.';

// --- tiled scatter / bubble chart ---
$string['tiledscatter'] = 'Tiled scatter / bubble chart';

// --- pivot chart ---
$string['pivotchart'] = 'Pivot chart';

$string['pivotchart_x_field']           = 'X-axis column';
$string['pivotchart_x_field_help']      = 'Column whose distinct values become the X-axis labels (e.g. student name, date).';
$string['pivotchart_series_field']      = 'Series column (colour)';
$string['pivotchart_series_field_help'] = 'Column whose distinct values become the series (colours), e.g. subject, category. Each unique value in this column becomes one bar/line colour.';
$string['pivotchart_value_field']       = 'Value column';
$string['pivotchart_value_field_help']  = 'Numeric column to plot on the Y-axis.';
$string['pivotchart_value_agg']         = 'Aggregation';
$string['pivotchart_value_agg_help']    = 'How to aggregate when multiple rows share the same X / series combination. Use "Sum" for totals, "Average" for means, "Count" to count rows regardless of the value column.';

// --- tiled pivot chart ---
$string['tiledpivot'] = 'Tiled pivot chart';

$string['tiledpivot_tile_field']      = 'Tile column';
$string['tiledpivot_tile_field_help'] = 'Column whose distinct values determine how tiles are split (e.g. year, class). Each unique value becomes one tile.';


// --- template GUI builder ---
$string['template_ph_graphs']     = 'All graphs (##graphs##)';
$string['template_ph_table']      = 'Report table (##reporttable##)';
$string['template_ph_reportname'] = 'Report name (##reportname##)';
$string['template_ph_pagination'] = 'Pagination (##pagination##)';
$string['template_ph_export']     = 'Export options (##exportoptions##)';
$string['template_gui_loading']   = 'Loading GUI builder...';