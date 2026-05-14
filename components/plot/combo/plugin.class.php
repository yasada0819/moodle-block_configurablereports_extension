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
 * Configurable Reports Extension — combo chart (bar + line) plugin
 *
 * Chart.js 専用（pChart 非対応）。
 * graphlibrary 設定に関わらず常に Chart.js で描画する。
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;
require_once($CFG->dirroot . '/blocks/configurable_reports/plugin.class.php');

/**
 * Class plugin_combo
 */
class plugin_combo extends plugin_base {

    public function init(): void {
        $this->fullname  = get_string('combo', 'block_configurablereports_extension');
        $this->form      = true;
        $this->ordering  = true;
        $this->reporttypes = ['courses', 'sql', 'users', 'timeline', 'categories'];
    }

    public function summary(object $data): string {
        return get_string('combo', 'block_configurablereports_extension');
    }

    /**
     * Execute
     *
     * combo は Chart.js 専用。graphlibrary 設定に関わらず常に HTML を返す。
     */
    public function execute($id, $data, $finalreport) {
        if (empty($finalreport)) {
            return '';
        }

        $width       = !empty($data->width)       ? (int)$data->width    : 900;
        $height      = !empty($data->height)      ? (int)$data->height   : 500;
        $bargrouping = !empty($data->bargrouping) ? $data->bargrouping   : 'grouped';
        $smooth      = !empty($data->smooth);
        $filled      = !empty($data->filled);
        $dualaxis    = !empty($data->dualaxis);

        [$labelidx] = explode(',', $data->label_field);
        $labelidx   = (int)$labelidx;

        $barfields  = !empty($data->bar_fields)
            ? (is_array($data->bar_fields)  ? $data->bar_fields  : [$data->bar_fields])
            : [];
        $linefields = !empty($data->line_fields)
            ? (is_array($data->line_fields) ? $data->line_fields : [$data->line_fields])
            : [];

        if (empty($barfields) && empty($linefields)) {
            return '';
        }

        // 列定義を解析
        $barcols  = [];
        $bardata  = [];
        foreach ($barfields as $f) {
            [$idx, $name] = explode(',', $f);
            $barcols[]        = ['idx' => (int)$idx, 'name' => $name];
            $bardata[$name]   = [];
        }

        $linecols = [];
        $linedata = [];
        foreach ($linefields as $f) {
            [$idx, $name] = explode(',', $f);
            $linecols[]       = ['idx' => (int)$idx, 'name' => $name];
            $linedata[$name]  = [];
        }

        $labels = [];
        foreach ($finalreport as $r) {
            $labels[] = $r[$labelidx];
            foreach ($barcols as $col) {
                $bardata[$col['name']][]  = (isset($r[$col['idx']]) && is_numeric($r[$col['idx']]))
                    ? (float)$r[$col['idx']] : 0;
            }
            foreach ($linecols as $col) {
                $linedata[$col['name']][] = (isset($r[$col['idx']]) && is_numeric($r[$col['idx']]))
                    ? (float)$r[$col['idx']] : 0;
            }
        }

        $barpalette = [
            ['bg' => 'rgba(54,  162, 235, 0.8)', 'border' => 'rgba(54,  162, 235, 1)'],
            ['bg' => 'rgba(75,  192, 192, 0.8)', 'border' => 'rgba(75,  192, 192, 1)'],
            ['bg' => 'rgba(255, 205, 86,  0.8)', 'border' => 'rgba(255, 205, 86,  1)'],
            ['bg' => 'rgba(153, 102, 255, 0.8)', 'border' => 'rgba(153, 102, 255, 1)'],
        ];
        $linepalette = [
            ['bg' => 'rgba(255, 99,  132, 0.4)', 'border' => 'rgba(255, 99,  132, 1)'],
            ['bg' => 'rgba(255, 159, 64,  0.4)', 'border' => 'rgba(255, 159, 64,  1)'],
            ['bg' => 'rgba(201, 203, 207, 0.4)', 'border' => 'rgba(201, 203, 207, 1)'],
            ['bg' => 'rgba(255, 99,  255, 0.4)', 'border' => 'rgba(255, 99,  255, 1)'],
        ];

        $datasets = [];
        $stacked  = ($bargrouping === 'stacked');

        $colorindex = 0;
        foreach ($bardata as $name => $values) {
            $color   = $barpalette[$colorindex % count($barpalette)];
            $dataset = [
                'type'            => 'bar',
                'label'           => $name,
                'data'            => $values,
                'backgroundColor' => $color['bg'],
                'borderColor'     => $color['border'],
                'borderWidth'     => 1,
                'yAxisID'         => 'y',
            ];
            if ($stacked) {
                $dataset['stack'] = 'bar';
            }
            $datasets[] = $dataset;
            $colorindex++;
        }

        $colorindex = 0;
        foreach ($linedata as $name => $values) {
            $color      = $linepalette[$colorindex % count($linepalette)];
            $datasets[] = [
                'type'            => 'line',
                'label'           => $name,
                'data'            => $values,
                'borderColor'     => $color['border'],
                'backgroundColor' => $filled ? $color['bg'] : 'transparent',
                'borderWidth'     => 2,
                'tension'         => $smooth ? 0.4 : 0.0,
                'fill'            => $filled,
                'yAxisID'         => $dualaxis ? 'y2' : 'y',
                'pointRadius'     => 4,
            ];
            $colorindex++;
        }

        $yaxis = ['beginAtZero' => true, 'position' => 'left'];
        if ($stacked) {
            $yaxis['stacked'] = true;
        }
        $scales = ['y' => $yaxis];

        if ($dualaxis && !empty($linedata)) {
            $scales['y2'] = [
                'beginAtZero' => true,
                'position'    => 'right',
                'grid'        => ['drawOnChartArea' => false],
            ];
        }

        $chartconfig = json_encode([
            'type' => 'bar',
            'data' => [
                'labels'   => $labels,
                'datasets' => $datasets,
            ],
            'options' => [
                'responsive'          => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'legend' => ['position' => 'top'],
                ],
                'scales' => $scales,
            ],
        ], JSON_UNESCAPED_UNICODE);

        $canvasid = 'cr_combo_' . $id . '_' . substr(md5(uniqid('', true)), 0, 8);

        $html  = '<div style="position:relative; width:' . $width . 'px; height:' . $height . 'px;">';
        $html .= '<canvas id="' . $canvasid . '"'
               . ' data-chartjs-config="' . htmlspecialchars($chartconfig, ENT_QUOTES, 'UTF-8') . '"'
               . ' class="cr-chartjs-pending"></canvas>';
        $html .= '</div>';

        return $html;
    }

    public function get_series(): array {
        return [];
    }
}