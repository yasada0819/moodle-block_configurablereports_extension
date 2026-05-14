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
 * Configurable Reports Extension
 *
 * This is not a standalone block. It is an extension plugin for
 * block_configurable_reports, providing Chart.js graph plugins,
 * additional permission plugins, and template renderer.
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

/**
 * Class block_configurablereports_extension
 *
 * Stub block class. This plugin is not a displayable block;
 * it exists solely as an extension for block_configurable_reports.
 */
class block_configurablereports_extension extends block_base {

    public function init(): void {
        $this->title = get_string('pluginname', 'block_configurablereports_extension');
    }

    public function get_content(): stdClass {
        $this->content = new stdClass();
        $this->content->text = '';
        return $this->content;
    }

    /**
     * このブロックはページに配置できない（Extension専用）.
     * applicable_formats は少なくとも1エントリが必要なため my => false を返す.
     */
    public function applicable_formats(): array {
        return ['my' => false];
    }

    public function has_config(): bool {
        return true;
    }

    public function _self_test(): bool {
        return true;
    }
}
