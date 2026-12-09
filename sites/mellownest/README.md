# MELLOW NEST CAFE ― WordPressテーマ＆構築素材一式

岡山県倉敷市の架空カフェ「MELLOW NEST CAFE」のコーポレートサイト用、カスタムWordPressテーマとサイト構築用セットアップ素材です。
ポートフォリオ掲載用の架空サイトであり、店舗・商品・人物はすべて架空のものです。

## 構成

```
mellownest/
├─ theme/                  … WordPressテーマ本体（スラッグ: mellownest）
│  ├─ style.css            … テーマヘッダー＋全スタイル
│  ├─ functions.php        … テーマサポート／メニュー登録／フォント読み込み
│  ├─ header.php / footer.php
│  ├─ front-page.php       … トップページ（ヒーロー／コンセプト／メニュー／販売／お知らせ／店舗情報）
│  ├─ page.php             … 固定ページ
│  ├─ single.php           … お知らせ詳細
│  ├─ archive.php          … お知らせ一覧（投稿アーカイブ）
│  ├─ index.php / 404.php
│  └─ assets/
│     ├─ img/              … 生成画像（hero-interior / coffee-cup / baked-goods）
│     └─ js/main.js        … モバイルメニューの開閉
├─ content/                … 固定ページ本文HTML（管理画面に貼る／setup.shが読み込む）
│  ├─ concept.html / menu.html / shop.html / access.html
│  └─ news-sample-1.html / news-sample-2.html   … お知らせサンプル記事
├─ setup.sh                … WP-CLIによる一括セットアップ
└─ README.md
```

## ページ構成（6ページ）

| ページ | スラッグ | 内容 |
|---|---|---|
| トップ | （フロントページ） | ヒーロー、各セクションへの導線、お知らせ最新3件 |
| コンセプト | concept | お店の思い、三つの約束、店主挨拶 |
| メニュー | menu | ドリンク・焼き菓子の価格表 |
| 豆と焼き菓子 | shop | ブレンド豆4種と焼き菓子の販売案内 |
| 店舗情報 | access | 住所・営業時間などの店舗情報表 |
| お知らせ | news | 投稿一覧（page_for_posts）。詳細は single.php |

## インストール手順

### 前提

- WordPress 6.x がインストール済みで、管理画面にログインできること
- （自動セットアップを使う場合）WP-CLI が利用できること、bash が使えること

### 手順A：setup.sh で一括セットアップ（推奨）

1. `theme/` フォルダを `wp-content/themes/mellownest` としてコピーする
2. WordPressのルートディレクトリで以下を実行する

   ```bash
   bash /path/to/mellownest/setup.sh
   # ルート以外から実行する場合:
   bash /path/to/mellownest/setup.sh --path=/path/to/wordpress
   ```

   setup.sh は以下を行います（再実行しても重複しません）。
   - テーマ「MELLOW NEST CAFE」の有効化
   - サイト名・タイムゾーン・パーマリンク（/%postname%/）の設定
   - カテゴリー「お知らせ」「季節の便り」の作成
   - 固定ページ6件の作成（本文は content/ のHTMLを読み込み）
   - フロントページ／投稿ページの設定
   - お知らせサンプル記事2件の投稿
   - 「メインメニュー」の作成と primary / footer への割り当て
   - 初期サンプル記事・ページの削除

### 手順B：管理画面から手動セットアップ

1. `theme/` を `wp-content/themes/mellownest` にコピーし、外観 → テーマ で有効化
2. 固定ページを6件作成（トップ／コンセプト／メニュー／豆と焼き菓子／店舗情報／お知らせ）。本文には content/ 内の対応するHTMLを「カスタムHTML」ブロックに貼り付ける
3. 設定 → 表示設定 で「ホームページ」を「トップ」、「投稿ページ」を「お知らせ」に設定
4. 外観 → メニュー で「メインメニュー」を作成し、6ページを追加、「メインメニュー」「フッターメニュー」の両方に割り当てる
5. 投稿 → カテゴリー で「お知らせ」「季節の便り」を追加し、サンプル記事を投稿する

## デザイン仕様

- カラー：クリーム `#F5E8D3`／キャラメル `#D9AB78`／ブラウン `#84573B`／テラコッタ `#A65D40`／文字 `#35281F`
- フォント：Playfair Display（英字見出し）／Zen Old Mincho（和文見出し）／Noto Sans JP（本文）を Google Fonts から読み込み
- トーン：レトロで温かい喫茶店モダン。二重罫線、円形バッジ、スタンプ風ラベルで世界観を統一
- レスポンシブ対応（720px以下でハンバーガーメニュー、グリッドは1カラム化）
- フッターには架空サイトである旨の注記を常時表示

## 画像について

`theme/assets/img/` の3点は、フリー素材・著作権写真を使わず画像生成で作成したオリジナル画像です。

- `hero-interior.jpg` … 店内（焙煎機とカウンター）
- `coffee-cup.jpg` … カフェラテと焙煎豆
- `baked-goods.jpg` … 焼き菓子のショーケース

## 店舗情報（架空）

- 住所：〒710-0000 岡山県倉敷市中央0-0-0
- 電話：086-000-0000
- 営業時間：9:00 – 18:00（L.O. 17:30）／定休日：火曜・第3水曜

## 注意事項

- お知らせ記事のアイキャッチ画像は未設定でも動作します（設定すると single / page で表示されます）
- パーマリンクを途中で変更した場合は、メニューのリンクも合わせて確認してください
