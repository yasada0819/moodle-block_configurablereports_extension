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

$string['pluginname'] = 'Configurable Reports Extension';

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
$string['label_field']      = 'Label field';
$string['label_field_help'] = 'The field that provides names for the things represented in the graph';
$string['width']            = 'Width';
$string['height']           = 'Height';
$string['head_data']        = 'Graph data';
$string['head_size']        = 'Graph size';
$string['head_chartjs_options'] = 'Chart.js options';
$string['nahandling']         = 'Handle missing values (NA)';
$string['nahandling_help']    = 'How to treat non-numeric or missing values when aggregating.';
$string['nahandling_exclude'] = 'Exclude from aggregation (default)';
$string['nahandling_zero']    = 'Treat as zero';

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
$string['radar']             = 'Radar chart';
$string['radar_scalemin']      = 'Scale minimum';
$string['radar_scalemin_help'] = 'Minimum value of the radar scale. Leave blank for auto.';
$string['radar_scalemax']      = 'Scale maximum';
$string['radar_scalemax_help'] = 'Maximum value of the radar scale. Leave blank for auto. e.g. 100 for percentage scores.';
$string['radar_series_field']  = 'Column';
$string['radar_series_agg']    = 'Aggregation';
$string['radar_series_label']  = 'Legend label (optional)';
