# そよつき歯科クリニック（WordPressカスタムテーマ）

ポートフォリオ掲載用の架空歯科クリニックサイトです。実在の医療機関ではありません。
WordPress のカスタムテーマ一式と、WP-CLI によるサイト構築用セットアップ素材を収録しています。

## 収録物

```
soyotsuki/
├── theme/                  … WordPressテーマ本体（スラッグ: soyotsuki）
│   ├── style.css           … テーマヘッダー＋全スタイル
│   ├── functions.php       … テーマ機能（メニュー／アイキャッチ／フォント読込）
│   ├── header.php / footer.php
│   ├── front-page.php      … トップページ（ヒーロー・特徴・診療案内・お知らせ・診療時間）
│   ├── index.php           … お知らせ一覧
│   ├── single.php          … お知らせ詳細
│   ├── archive.php         … カテゴリ・日付アーカイブ
│   ├── page.php            … 固定ページ
│   ├── 404.php
│   └── assets/js/main.js   … モバイルメニュー開閉
├── content/                … 固定ページ本文HTML＋お知らせサンプル
│   ├── about.html / medical.html / first.html
│   ├── price.html / staff.html / access.html
│   ├── news-sample-1.html / news-sample-2.html
│   └── home.html / news.html（プレースホルダー）
├── setup.sh                … WP-CLI セットアップスクリプト
└── README.md
```

## ページ構成（7ページ）

| ページ | スラッグ | テンプレート／本文 |
|---|---|---|
| TOP | （フロントページ） | front-page.php |
| 当院について | about | page.php ＋ content/about.html |
| 診療案内 | medical | page.php ＋ content/medical.html |
| 初めての方へ | first | page.php ＋ content/first.html |
| 料金案内 | price | page.php ＋ content/price.html |
| 院長・スタッフ | staff | page.php ＋ content/staff.html |
| アクセス・予約 | access | page.php ＋ content/access.html |
| お知らせ一覧 | news | index.php（投稿ページに設定） |

## デザイン仕様

- カラー: ホワイト `#FFFFFF`／ミント `#E5F3EF`／ミントグリーン `#83C5B7`／スカイブルー `#78A9C4`／文字 `#455A64`
- フォント: Noto Sans JP（本文）、Zen Maru Gothic（見出し）— Google Fonts から読み込み
- 画像は使用せず、イラストはすべてインラインSVG（歯のキャラクター等）で表現。著作権フリー素材・ストックフォト不使用
- レスポンシブ対応（900px以下でハンバーガーメニュー＋固定電話CTA表示）

## インストール手順

### 前提

- WordPress 6.x 以上が動作する環境
- WP-CLI がインストールされていること（setup.sh を使う場合）
- setup.sh は WordPress のルートディレクトリで実行すること（別の場所では `WP_PATH` 環境変数で指定可能）

### 手順

1. テーマを配置します。

   ```bash
   cp -r theme/ /path/to/wordpress/wp-content/themes/soyotsuki
   ```

2. 管理画面「外観 ＞ テーマ」から **Soyotsuki Dental** を有効化します。
   （WP-CLI の場合: `wp theme activate soyotsuki`）

3. セットアップスクリプトを実行すると、固定ページ・お知らせサンプル・メニュー・表示設定が自動で構築されます。

   ```bash
   cd /path/to/wordpress
   bash /path/to/soyotsuki/setup.sh
   ```

   setup.sh が行うこと:
   - サイトタイトル／キャッチフレーズ／タイムゾーン／パーマリンク（/%postname%/）の設定
   - 固定ページ8件の作成（content/ のHTMLを本文として投入、作成済みの場合はスキップ）
   - フロントページ（home）と投稿ページ（news）の割り当て
   - お知らせカテゴリ2件とサンプル投稿2件の作成
   - 「メインメニュー」「フッターメニュー」の作成・項目追加・位置への割り当て

4. 手動で構築する場合は、管理画面から固定ページを作成し、content/ 内の各HTMLを
   「カスタムHTMLブロック」またはテキストエディタに貼り付けてください。

## 備考

- 住所（埼玉県川越市そよ風町0-0-0）・電話番号（049-000-0000）・人物名はすべて架空のダミーです。
- 医療広告ガイドラインに配慮し、治療効果を断定する表現や最上級表現は使用していません。
- 料金は保険診療と自費診療を分け、目安であることを明記しています。
