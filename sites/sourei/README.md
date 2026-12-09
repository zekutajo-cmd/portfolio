# 蒼嶺精密工業 コーポレートサイト（WordPressテーマ＋構築素材）

ポートフォリオ掲載用の架空企業サイトです。静岡県浜松市の金属部品メーカー「蒼嶺精密工業株式会社」（CNC加工・精密部品／従業員45名／創業35年）を想定しています。会社名・所在地・電話番号・数値はすべて架空の設定です。

## 構成

```
sourei/
├─ theme/                     … WordPressテーマ本体（スラッグ: sourei）
│  ├─ style.css               … テーマヘッダー＋全スタイル
│  ├─ functions.php           … テーマ設定／CPT「設備紹介」登録／フォント読込
│  ├─ header.php / footer.php
│  ├─ front-page.php          … TOP（ヒーロー、数字で見る会社、事業・設備・品質・採用）
│  ├─ page.php / single.php / index.php
│  ├─ archive-equipment.php   … 設備紹介アーカイブ（一覧）
│  ├─ single-equipment.php    … 設備詳細
│  ├─ 404.php
│  ├─ template-parts/equipment-card.php … 設備カード共通パーツ
│  └─ assets/js/main.js       … モバイルメニュー／フェードイン
├─ content/                   … 固定ページ本文HTML＋設備サンプル本文
│  ├─ company.html / business.html / quality.html / recruit.html / contact.html
│  └─ equipment-sample-1〜3.html
└─ setup.sh                   … WP-CLIによる自動構築スクリプト
```

## デザイン仕様

- カラー：ダークネイビー `#101D30` ／ `#23476C` ／ スチールブルー `#477EAA` ／ シルバー `#BAC4CE` ／ 背景 `#F2F4F6`
- フォント：Barlow（英数字）＋ Noto Sans JP（Google Fonts）
- トーン：直線基調の工業デザイン。大きな数字（創業年数・設備台数・加工精度）で信頼感を表現
- レスポンシブ対応（820px以下でハンバーガーメニュー）
- 画像は写真素材を使わず、CSSグラデーションとインラインSVGで表現（アイキャッチ画像を設定した場合はそちらが優先表示されます）

## インストール手順

### 前提

- WordPress 6.x 以上（PHP 8.0以上推奨）がインストール済みであること
- サーバー上、またはローカル環境で **WP-CLI** が実行できること（setup.sh を使う場合）
- setup.sh を使わない場合は、管理画面から手動で同様の設定が可能です（下記「手動セットアップ」参照）

### 手順（setup.sh を使う場合）

1. `theme/` フォルダを WordPress の `wp-content/themes/sourei` にコピーします。

   ```bash
   cp -r theme /path/to/wordpress/wp-content/themes/sourei
   ```

2. WordPress のルートディレクトリに移動し、setup.sh を実行します。

   ```bash
   cd /path/to/wordpress
   bash /path/to/sourei/setup.sh
   # 別ディレクトリから実行する場合: WP_PATH=/path/to/wordpress bash setup.sh
   ```

3. setup.sh が自動で行うこと：
   - テーマ「sourei」の有効化
   - パーマリンクを `/%postname%/` に設定
   - 固定ページ6件の作成（ホーム／会社概要／事業・技術紹介／品質管理／採用情報／お問い合わせ）と本文の流し込み
   - 「ホーム」ページをフロントページに設定
   - 設備サンプル3件の投稿（カスタム投稿タイプ `equipment`）
   - メインメニュー／フッターメニューの作成とテーマ位置への割り当て

   ※ 既に同名のページ・投稿・メニューがある場合はスキップします（二重作成しません）。

4. ブラウザでサイトを開き、表示を確認してください。

### 手動セットアップ（WP-CLIが使えない場合）

1. 管理画面「外観 ＞ テーマ」から「Sourei Precision」を有効化
2. 「設定 ＞ パーマリンク」を「投稿名」に変更
3. 固定ページを6件作成し、本文に `content/` 内の各HTMLを「カスタムHTMLブロック」またはテキストエディタへ貼り付け
4. 「設定 ＞ 表示設定」でフロントページを「ホーム」に設定
5. 左メニュー「設備紹介」から設備サンプル3件を登録（本文は `equipment-sample-*.html`、抜粋は setup.sh 内の文案を参照）
6. 「外観 ＞ メニュー」でメニューを作成し、「メインメニュー（ヘッダー）」「フッターメニュー」の位置に割り当て

## カスタム投稿タイプ「設備紹介（equipment）」

- スラッグ：`equipment`（アーカイブURL：`/equipment/`、詳細URL：`/equipment/<slug>/`）
- 対応フィールド：タイトル／本文／アイキャッチ画像／抜粋
- 本文にはスペック表（`<table class="spec-table">`）を含める想定で、テーマ側に専用スタイルを用意しています
- REST API 有効（ブロックエディタ対応）

## お問い合わせフォームについて

`content/contact.html` は電話・メールでの問い合わせ案内ページです。フォームを設置する場合は、Contact Form 7 等のプラグインでフォームを作成し、本文内のコメントで示した位置にショートコードを挿入してください。

## 補足

- フッターには「※このサイトはポートフォリオ掲載用の架空サイトです」の注記を直接記述しています。
- 認証取得（ISO等）の記載はしていません。設備スペック・従業員数などの数値は、架空企業の設定としてのデザイン要素です。
- 初期状態の「Hello world!」投稿やサンプルページが不要な場合は、管理画面から削除してください。
