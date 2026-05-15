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
 * Configurable Reports Extension — template renderer
 *
 * 本家の print_template() から委譲される。
 * templateeditor 設定（block_configurablereports_extension/templateeditor）に応じて
 * classic または GUI モードで出力する。
 *
 * 呼び出し規約:
 *   print_template_extension(report_base $reportclass, object $config, moodle_page $moodlepage)
 *
 * @package    block_configurablereports_extension
 * @copyright  2026 yasada0819
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

/**
 * print_template_extension
 *
 * @param report_base   $reportclass  本家の report_* インスタンス
 * @param object        $config       テンプレート設定（header/footer/gui_layout 等）
 * @param moodle_page   $moodlepage
 */
function print_template_extension(report_base $reportclass, object $config, moodle_page $moodlepage): void {
    $extname = get_config('block_configurable_reports', 'activeextension') ?: 'extension';
    $templateeditor = get_config('block_configurablereports_' . $extname, 'templateeditor');

    if ($templateeditor === 'gui'
        && !empty($config->editormode)
        && $config->editormode === 'gui'
        && !empty($config->gui_layout)) {
        _print_template_gui($reportclass, $config, $moodlepage);
    } else {
        _print_template_classic($reportclass, $config, $moodlepage);
    }
}

/**
 * _print_template_classic
 *
 * 従来のテキストエリアで作成されたテンプレートを処理する。
 * ##graphs## および ##graph:N## プレースホルダーを含む
 * header / footer を preg_split で分割し、グラフ部分だけ
 * format_text() を通さずに出力する。
 *
 * @param report_base  $r
 * @param object       $config
 * @param moodle_page  $moodlepage
 */
function _print_template_classic(report_base $r, object $config, moodle_page $moodlepage): void {
    global $OUTPUT;

    $pagecontents = [];
    $pagecontents['header'] = (isset($config->header) && $config->header) ? $config->header : '';
    $pagecontents['footer'] = (isset($config->footer) && $config->footer) ? $config->footer : '';

    $recordtpl = (isset($config->record) && $config->record) ? $config->record : '';

    $calculations = '';
    if (!empty($r->finalreport->calcs->data[0])) {
        $calculations = html_writer::table($r->finalreport->calcs);
    }

    $pagination = '';
    if ($r->config->pagination) {
        $page = optional_param('page', 0, PARAM_INT);
        $postfiltervars = '';
        $request = array_merge($_POST, $_GET);
        if ($request) {
            foreach ($request as $key => $val) {
                if (strpos($key, 'filter_') !== false) {
                    $key = s(clean_param($key, PARAM_CLEANHTML));
                    if (is_array($val)) {
                        foreach ($val as $k => $v) {
                            $k = s(clean_param($k, PARAM_CLEANHTML));
                            $v = s(clean_param($v, PARAM_CLEANHTML));
                            $postfiltervars .= "&amp;{$key}[$k]=" . $v;
                        }
                    } else {
                        $val = s(clean_param($val, PARAM_CLEANHTML));
                        $postfiltervars .= "&amp;$key=" . $val;
                    }
                }
            }
        }

        $r->totalrecords = count($r->finalreport->table->data);
        $pagingbar = new paging_bar(
            $r->totalrecords,
            $page,
            $r->config->pagination,
            "viewreport.php?id=" . s($r->config->id) . "&courseid=" . ((int) $r->config->courseid) .
            "$postfiltervars&amp;"
        );
        $pagingbar->pagevar = 'page';
        $pagination = $OUTPUT->render($pagingbar);
    }

    // --- グラフHTML を事前に生成 ---
    $graphmap = [];
    $graphmap['##graphs##'] = $r->print_graphs(true);

    $allgraphs = $r->get_graphs($r->finalreport->table->data);
    foreach ($allgraphs as $n => $g) {
        $graphhtml = '<div class="centerpara">';
        if (str_starts_with(trim($g), '<')) {
            $graphhtml .= $g . '<br />';
        } else {
            $graphhtml .= '<img src="' . $g . '" alt="' . s($r->config->name) . '"><br />';
        }
        $graphhtml .= '</div>';
        $graphmap['##graph:' . ($n + 1) . '##'] = $graphhtml;
    }

    // グラフ以外のプレースホルダーを先に展開.
    $search = [
        '##reportname##',
        '##reportsummary##',
        '##exportoptions##',
        '##calculationstable##',
        '##pagination##',
    ];
    $replace = [
        format_string($r->config->name),
        format_text($r->config->summary),
        $r->print_export_options(true),
        $calculations,
        $pagination,
    ];

    foreach ($pagecontents as $key => $p) {
        if ($p) {
            $pagecontents[$key] = str_ireplace($search, $replace, $p);
        }
    }

    if ($r->config->jsordering) {
        $r->add_jsordering($moodlepage);
    }
    $r->print_filters();

    // Chart.js AMD モジュールを登録.
    if (!empty($allgraphs)) {
        $haschartjs = false;
        foreach ($allgraphs as $g) {
            if (str_starts_with(trim($g), '<')) {
                $haschartjs = true;
                break;
            }
        }
        if ($haschartjs) {
            global $PAGE;
            $PAGE->requires->js_call_amd('block_configurablereports_extension/chartrenderer', 'initAll');
        }
    }

    echo "<div id=\"printablediv\">\n";

    foreach (['header', 'footer'] as $section) {
        if (!$pagecontents[$section]) {
            continue;
        }

        $text = is_array($pagecontents[$section])
            ? $pagecontents[$section]['text']
            : $pagecontents[$section];
        $fmt = is_array($pagecontents[$section])
            ? $pagecontents[$section]['format']
            : FORMAT_HTML;

        // グラフプレースホルダーのパターンで分割.
        $pattern = '/(##graphs##|##graph:\d+##)/';
        $parts   = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as $part) {
            if (isset($graphmap[$part])) {
                echo $graphmap[$part];
            } else {
                echo format_text($part, $fmt);
            }
        }

        if ($section === 'header') {
            if ($r->config->displaytotalrecords) {
                $a = new stdClass();
                $a->totalrecords = $r->totalrecords;
                echo html_writer::tag('div',
                    get_string('totalrecords', 'block_configurable_reports', $a),
                    ['id' => 'totalrecords']
                );
            }

            if ($recordtpl) {
                if ($r->config->pagination) {
                    $page = optional_param('page', 0, PARAM_INT);
                    $r->totalrecords = count($r->finalreport->table->data);
                    $r->finalreport->table->data =
                        array_slice($r->finalreport->table->data, $page * $r->config->pagination, $r->config->pagination);
                }

                foreach ($r->finalreport->table->data as $row) {
                    $recordtext = is_array($recordtpl) ? $recordtpl['text'] : $recordtpl;
                    foreach ($r->finalreport->table->head as $key => $c) {
                        $recordtext = str_ireplace("[[$c]]", $row[$key], $recordtext);
                    }
                    echo format_text($recordtext, FORMAT_HTML);
                }
            }
        }
    }

    echo "</div>\n";

    if ($r->config->displayprintbutton) {
        echo '<div class="centerpara"><br />';
        echo $OUTPUT->pix_icon('print', get_string('printreport', 'block_configurable_reports'), 'block_configurable_reports');
        echo "&nbsp;<a href=\"javascript: printDiv('printablediv')\">".get_string('printreport', 'block_configurable_reports')."</a>";
        echo "</div>\n";
    }
}

/**
 * _print_template_gui
 *
 * GUIビルダーで作成されたテンプレート（JSON）を解釈してHTMLを出力する。
 *
 * @param report_base  $r
 * @param object       $config
 * @param moodle_page  $moodlepage
 */
function _print_template_gui(report_base $r, object $config, moodle_page $moodlepage): void {
    $layout = json_decode($config->gui_layout, false);
    if (empty($layout) || empty($layout->rows)) {
        return;
    }

    // グラフHTMLを事前に生成.
    $graphmap = [];
    $graphmap['##graphs##'] = $r->print_graphs(true);

    $allgraphs = $r->get_graphs($r->finalreport->table->data);
    foreach ($allgraphs as $n => $g) {
        $graphhtml = '<div class="centerpara">';
        if (str_starts_with(trim($g), '<')) {
            $graphhtml .= $g . '<br />';
        } else {
            $graphhtml .= '<img src="' . $g . '" alt="' . s($r->config->name) . '"><br />';
        }
        $graphhtml .= '</div>';
        $graphmap['##graph:' . ($n + 1) . '##'] = $graphhtml;
    }

    // ##reporttable## 用.
    $tablehtml = '';
    if (!empty($r->finalreport->table->data)) {
        ob_start();
        cr_print_table($r->finalreport->table);
        $tablehtml = ob_get_clean();
    }
    $graphmap['##reporttable##'] = $tablehtml;

    // ##calculationstable## 用.
    $calcshtml = '';
    if (!empty($r->finalreport->calcs->data[0])) {
        $calcshtml = html_writer::table($r->finalreport->calcs);
    }
    $graphmap['##calculationstable##'] = $calcshtml;

    $graphmap['##reportname##']    = format_string($r->config->name);
    $graphmap['##reportsummary##'] = format_text($r->config->summary);

    // Chart.js AMD モジュールを登録.
    if (!empty($allgraphs)) {
        $haschartjs = false;
        foreach ($allgraphs as $g) {
            if (str_starts_with(trim($g), '<')) {
                $haschartjs = true;
                break;
            }
        }
        if ($haschartjs) {
            global $PAGE;
            $PAGE->requires->js_call_amd('block_configurablereports_extension/chartrenderer', 'initAll');
        }
    }

    if ($r->config->jsordering) {
        $r->add_jsordering($moodlepage);
    }
    $r->print_filters();

    // GUIモード用：グラフのcanvasをカラム幅に追従させる.
    echo '<style>
#printablediv canvas.cr-chartjs-pending,
#printablediv canvas[data-chartjs-config] {
    width: 100% !important;
    height: auto !important;
}
#printablediv [style*="position:relative"] {
    width: 100% !important;
    height: auto !important;
    min-height: 300px;
}
</style>' . "\n";

    echo '<div id="printablediv">' . "\n";

    foreach ($layout->rows as $row) {
        $cols  = (int)($row->cols ?? 1);
        $cells = $row->cells ?? [];

        echo '<div style="display:flex; gap:16px; margin-bottom:16px;">' . "\n";

        foreach ($cells as $cell) {
            $celltype  = $cell->type  ?? 'html';
            $cellvalue = $cell->value ?? '';

            $cellwidth = 'calc(' . (100 / $cols) . '% - ' . (16 * ($cols - 1) / $cols) . 'px)';
            echo '<div style="flex:0 0 ' . $cellwidth . '; min-width:0;">' . "\n";

            if ($celltype === 'placeholder' && isset($graphmap[$cellvalue])) {
                echo $graphmap[$cellvalue];
            } elseif ($celltype === 'placeholder') {
                echo htmlspecialchars($cellvalue);
            } else {
                echo format_text($cellvalue, FORMAT_HTML);
            }

            echo '</div>' . "\n";
        }

        echo '</div>' . "\n";
    }

    echo '</div>' . "\n";
}
