# Configurable Reports Extension

> **This plugin is no longer developed.** Its successor is [Configurable Reports Extension (block_cr_extension)](https://github.com/yasada0819/moodle-block_cr_extension), which draws the charts outside Configurable Reports, so Configurable Reports itself needs no change. Charts made with this plugin can be moved there with "Migrate legacy charts". This repository is kept read-only for reference.

[日本語](README_ja.md)

A Moodle block plugin that extends [Configurable Reports](https://github.com/jleyva/moodle-block_configurablereports) with interactive Chart.js graph rendering, a GUI template builder, and additional permission plugins.

This Extension is designed to work alongside the `extension_based` branch of the parent plugin, keeping changes to the core plugin minimal while providing a rich set of additional features independently.

---

## Requirements

- Moodle 4.5 or later (tested on 4.5 / 5.1)
- PHP 8.1+
- [moodle-block_configurablereports](https://github.com/yasada0819/moodle-block_configurablereports) — `extension_based` branch
- The `useextension` setting must be enabled in the Configurable Reports admin settings

---

## Installation

1. Clone or download this repository into your Moodle installation:

```bash
cd /path/to/moodle/blocks
git clone https://github.com/yasada0819/moodle-block_configurablereports_extension configurablereports_extension
```

2. Copy the AMD build files (no grunt required):

```bash
cp amd/src/chartrenderer.js   amd/build/chartrenderer.min.js
cp amd/src/templatebuilder.js amd/build/templatebuilder.min.js
```

3. Visit **Site administration > Notifications** to complete plugin installation.

4. Go to **Site administration > Plugins > Blocks > Configurable Reports** and:
   - Enable **Use Extension**
   - Enable the Extension components you want to use (Plot plugins, Template renderer, Permission plugins)

---

## Features

### Chart.js Graph Plugins

Interactive browser-rendered charts via Chart.js (bundled with Moodle core).

| Plugin | Type | Description |
|---|---|---|
| `radar` | Chart.js only | Radar chart with per-series aggregation, scale min/max |
| `bar` | pChart / Chart.js | Bar chart — direction, grouping, histogram mode |
| `line` | pChart / Chart.js | Line chart — dual axis, smooth curves, fill area |
| `pie` | pChart / Chart.js | Pie / doughnut chart — inherits existing colour palette |
| `scatter` | Chart.js only | Scatter / bubble chart — auto switches to bubble when r_field is set |
| `combo` | Chart.js only | Combined bar + line chart with dual axis |
| `tiledchart` | Chart.js only | Tiled charts (bar/line/area/pie/doughnut/radar) with per-series aggregation |
| `tiledscatter` | Chart.js only | Tiled scatter / bubble charts |
| `pivotchart` | Chart.js only | Single chart from long-format (unpivoted) data |
| `tiledpivot` | Chart.js only | Tiled charts from long-format data |

pChart-compatible plugins (`bar`, `line`, `pie`) fall back to the original pChart rendering when the graph library is set to pChart, so existing reports are not affected.

### Template Renderer

GUI-based template builder for report layout. Rows and columns can be configured visually and saved as JSON. The classic text-area template editor remains available.

### Permission Plugin

**Course Custom Field** — Restricts report visibility based on a Moodle course custom field value. Useful for showing global reports only in specific course types (e.g. practical training courses, specific departments). Can be combined with existing permission plugins using AND/OR conditions.

---

## Aggregation

The following aggregation methods are available for Chart.js series:

`none` (raw value) / `count` / `sum` / `avg` / `min` / `q1` / `median` / `q3` / `max`

Missing / non-numeric values can be handled as **exclude** (default) or **zero**.

When `none` is selected and multiple rows share the same X label, the first value is used.

---

## Long-format (unpivoted) Data

`pivotchart` and `tiledpivot` are designed for long-format data where series are encoded as row values rather than columns.

```
Example input:
  Name  | Subject | Score
  Alice | Math    | 80
  Alice | English | 70
  Bob   | Math    | 90

→ pivotchart (x_field=Name, series_field=Subject, value_field=Score)
  X axis: Alice, Bob  /  Series: Math (blue), English (red)
```

| Plugin | Tile split | Series |
|---|---|---|
| `tiledchart` | `group_field` | Column names (up to 5) |
| `pivotchart` | None (single chart) | Distinct values of `series_field` |
| `tiledpivot` | `tile_field` | Distinct values of `series_field` |

---

## Notes

### No grunt required

This plugin is developed in an environment without grunt. The `amd/build/` files are manually kept in sync with `amd/src/`. After editing JS files, copy manually:

```bash
cp amd/src/chartrenderer.js   amd/build/chartrenderer.min.js
cp amd/src/templatebuilder.js amd/build/templatebuilder.min.js
```

### Chart.js-only plugins always render with Chart.js

`scatter`, `combo`, `tiledchart`, `tiledscatter`, `pivotchart`, and `tiledpivot` always render with Chart.js regardless of the graph library setting.

### Compatibility

Tested against `moodle-block_configurablereports` v5.2.0 (`extension_based` branch). The Extension will be updated if breaking changes occur in the parent plugin interface.

---

## Related Repositories

- [moodle-block_configurablereports](https://github.com/yasada0819/moodle-block_configurablereports) — Parent plugin (`extension_based` branch)
- [moodle-block_cr_dashboard](https://github.com/yasada0819/moodle-block_cr_dashboard) — Dashboard block for displaying multiple Configurable Reports side by side

---

## License

GNU GPL v3 or later — see [LICENSE](LICENSE)
