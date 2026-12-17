# Configurable Reports Extension

> **このプラグインの開発は終了しました。** 後継は [設定可能レポート 機能拡張（block_cr_extension）](https://github.com/yasada0819/moodle-block_cr_extension) です。グラフを Configurable Reports の外で描くので、Configurable Reports 本体の改修は要りません。このプラグインで作ったグラフは、後継の「旧グラフを移行」で移せます。このリポジトリは参照用に読み取り専用で残しています。

[English](README.md)

[Configurable Reports](https://github.com/jleyva/moodle-block_configurablereports) に Chart.js によるインタラクティブなグラフ描画・GUIテンプレートビルダー・追加権限プラグインを提供する Moodle ブロックプラグイン。

本家プラグインへの改修を最小限に抑えつつ、豊富な追加機能を独立したリポジトリで管理できる設計になっている。

---

## 動作要件

- Moodle 4.5 以降（4.5 / 5.1 で動作確認）
- PHP 8.1+
- [moodle-block_configurablereports](https://github.com/yasada0819/moodle-block_configurablereports) — `extension_based` ブランチ
- Configurable Reports の管理画面で **Extension を使用する** 設定が有効になっていること

---

## インストール

1. Moodle の blocks ディレクトリにクローン：

```bash
cd /path/to/moodle/blocks
git clone https://github.com/yasada0819/moodle-block_configurablereports_extension configurablereports_extension
```

2. AMD ビルドファイルを手動コピー（grunt 不要）：

```bash
cp amd/src/chartrenderer.js   amd/build/chartrenderer.min.js
cp amd/src/templatebuilder.js amd/build/templatebuilder.min.js
```

3. **サイト管理 > 通知** からプラグインのインストールを完了する。

4. **サイト管理 > プラグイン > ブロック > Configurable Reports** で以下を設定する：
   - **Extension を使用する** を有効にする
   - 使用したいコンポーネント（グラフプラグイン・テンプレートレンダラー・権限プラグイン）を有効にする

---

## 機能

### Chart.js グラフプラグイン

Moodle コア同梱の Chart.js を使ってブラウザ上でインタラクティブに描画する。

| プラグイン | 種別 | 説明 |
|---|---|---|
| `radar` | Chart.js 専用 | レーダーチャート。系列ごとの集計・スケール設定対応 |
| `bar` | pChart / Chart.js 両対応 | 棒グラフ。縦/横・グループ化/積み上げ・ヒストグラムモード対応 |
| `line` | pChart / Chart.js 両対応 | 折れ線グラフ。デュアル軸・スムーズ曲線・エリア塗りつぶし対応 |
| `pie` | pChart / Chart.js 両対応 | 円グラフ / ドーナツチャート。既存カラーパレット継承 |
| `scatter` | Chart.js 専用 | 散布図 / バブルチャート。r_field 設定でバブルに自動切替 |
| `combo` | Chart.js 専用 | 棒 + 折れ線の複合チャート。デュアル軸対応 |
| `tiledchart` | Chart.js 専用 | タイル表示（bar/line/area/pie/doughnut/radar）。系列ごとの集計対応 |
| `tiledscatter` | Chart.js 専用 | タイル表示の散布図 / バブルチャート |
| `pivotchart` | Chart.js 専用 | 縦持ちデータを1枚のグラフに集約するピボットチャート |
| `tiledpivot` | Chart.js 専用 | 縦持ちデータをタイル分割して表示する複合プラグイン |

pChart に対応しているプラグイン（`bar`・`line`・`pie`）は、グラフライブラリが pChart に設定されている場合は元の pChart で描画するため、既存のレポートへの影響はない。

### テンプレートレンダラー

GUIによるレポートレイアウトのビルダー。行×カラム構成をビジュアルに設定してJSONで保存・再編集できる。従来のテキストエリア形式のテンプレートエディタも引き続き使用可能。

### 権限プラグイン

**コースカスタムフィールド** — Moodle のコースカスタムフィールドの値でレポートの閲覧を制限する。グローバルレポートを「実習科目のコースにだけ表示」「特定の学部のコースにだけ表示」といった用途に使える。既存の権限プラグインと AND/OR 条件で組み合わせ可能。

---

## 集計機能

Chart.js 系列で使用できる集計方法：

`none`（生の値）/ `count` / `sum` / `avg` / `min` / `q1` / `median` / `q3` / `max`

欠損値・非数値の扱いは **除外**（デフォルト）または **ゼロとして扱う** を選択できる。

`none` を選択した場合、同じ X ラベルに複数行ある場合は最初の値が使われる。

---

## 縦持ちデータ（ロング形式）

`pivotchart` と `tiledpivot` は、系列が行の値として格納された縦持ちデータに対応している。

```
入力例：
  氏名  | 科目 | 素点
  Alice | 数学 | 80
  Alice | 英語 | 70
  Bob   | 数学 | 90

→ pivotchart（x_field=氏名、series_field=科目、value_field=素点）
  X軸：Alice、Bob　/　系列：数学（青）・英語（赤）の棒グラフ1枚
```

| プラグイン | タイル分割 | 系列の決め方 |
|---|---|---|
| `tiledchart` | `group_field` の値 | 列名を直接指定（最大5系列） |
| `pivotchart` | なし（1グラフ） | `series_field` の値が自動で系列に |
| `tiledpivot` | `tile_field` の値 | `series_field` の値が自動で系列に |

---

## 注意事項

### grunt 不要環境での運用

grunt なし環境で開発・運用している。`amd/build/` ファイルは `amd/src/` と同内容を手動でコピーして管理している。JS ファイルを編集した場合は以下を実行すること：

```bash
cp amd/src/chartrenderer.js   amd/build/chartrenderer.min.js
cp amd/src/templatebuilder.js amd/build/templatebuilder.min.js
```

### Chart.js 専用プラグインについて

`scatter`・`combo`・`tiledchart`・`tiledscatter`・`pivotchart`・`tiledpivot` はグラフライブラリ設定に関わらず常に Chart.js で描画される。

### 互換性

`moodle-block_configurablereports` v5.2.0（`extension_based` ブランチ）で動作確認済み。本家プラグインのインターフェースに breaking change が発生した場合は Extension 側を更新する。

---

## 関連リポジトリ

- [moodle-block_configurablereports](https://github.com/yasada0819/moodle-block_configurablereports) — 本家プラグイン（`extension_based` ブランチ）
- [moodle-block_cr_dashboard](https://github.com/yasada0819/moodle-block_cr_dashboard) — 複数の Configurable Reports を並べて表示するダッシュボードブロック

---

## ライセンス

GNU GPL v3 以降 — [LICENSE](LICENSE) 参照
