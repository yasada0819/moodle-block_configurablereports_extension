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
 * Configurable Reports Extension plugin
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

$plugin->version   = 2026121600;
$plugin->requires  = 2024042200; // Moodle 4.4+
$plugin->component = 'block_configurablereports_extension';
$plugin->maturity  = MATURITY_ALPHA;
$plugin->release   = '0.1.2';

// 対応する block_configurable_reports のバージョン範囲.
// block_configurable_reports 5.2.0 (chartjs branch) 以上を想定.
$plugin->extensionlabel = 'ChartJS + Permissions Extension';
