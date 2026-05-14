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
