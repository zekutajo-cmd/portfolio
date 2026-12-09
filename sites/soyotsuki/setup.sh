#!/usr/bin/env bash
# ============================================================
# そよつき歯科クリニック セットアップスクリプト
#
# 前提:
#   - WP-CLI がインストールされていること
#   - WordPress のルートディレクトリで実行すること
#     （別の場所から実行する場合は WP_PATH 環境変数でパスを指定）
#   - テーマ「soyotsuki」が有効化されていること
#     （先に実行する場合: wp theme activate soyotsuki）
#
# 使い方:
#   bash setup.sh
#   WP_PATH=/path/to/wordpress bash setup.sh
# ============================================================
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
CONTENT_DIR="${SCRIPT_DIR}/content"

if [ -n "${WP_PATH:-}" ]; then
  WP="wp --path=${WP_PATH}"
else
  WP="wp"
fi

echo "== サイト基本設定 =="
$WP option update blogname "そよつき歯科クリニック"
$WP option update blogdescription "川越市の歯科医院｜一般歯科・小児歯科・予防歯科"
$WP option update timezone_string "Asia/Tokyo"
$WP option update date_format "Y.m.d"
$WP rewrite structure '/%postname%/' --hard >/dev/null || true

# 固定ページを作成する関数（スラッグが存在すればスキップ）
create_page() {
  local slug="$1" title="$2" file="$3"
  local existing
  existing=$($WP post list --post_type=page --name="$slug" --field=ID 2>/dev/null || true)
  if [ -n "$existing" ]; then
    echo "  skip: ${slug} (ID: ${existing}) は作成済みです" >&2
    echo "$existing"
    return
  fi
  local id
  id=$($WP post create --post_type=page --post_status=publish \
    --post_name="$slug" --post_title="$title" \
    --post_content="$(cat "${CONTENT_DIR}/${file}")" --porcelain)
  echo "  created: ${slug} (ID: ${id})" >&2
  echo "$id"
}

echo "== 固定ページの作成 =="
HOME_ID=$(create_page "home"    "トップページ"     "home.html")
ABOUT_ID=$(create_page "about"   "当院について"     "about.html")
create_page "medical" "診療案内"       "medical.html" >/dev/null
create_page "first"   "初めての方へ"   "first.html"   >/dev/null
create_page "price"   "料金案内"       "price.html"   >/dev/null
create_page "staff"   "院長・スタッフ" "staff.html"   >/dev/null
create_page "access"  "アクセス・予約" "access.html"  >/dev/null
NEWS_ID=$(create_page "news"    "お知らせ"       "news.html")

echo "== フロントページ／投稿ページの設定 =="
$WP option update show_on_front "page"
$WP option update page_on_front "$HOME_ID"
$WP option update page_for_posts "$NEWS_ID"

echo "== お知らせカテゴリの作成 =="
$WP term create category "休診案内" --slug=holiday >/dev/null 2>&1 || true
$WP term create category "検診のご案内" --slug=checkup >/dev/null 2>&1 || true

echo "== お知らせサンプル投稿の作成 =="
$WP post create --post_type=post --post_status=publish \
  --post_title="年末年始の休診のお知らせ" \
  --post_date="$(date +%Y)-12-01 10:00:00" \
  --post_category="$($WP term list category --slug=holiday --field=term_id)" \
  --post_content="$(cat "${CONTENT_DIR}/news-sample-1.html")" >/dev/null
echo "  created: 年末年始の休診のお知らせ"

$WP post create --post_type=post --post_status=publish \
  --post_title="定期検診のご案内" \
  --post_date="$(date +%Y)-11-15 10:00:00" \
  --post_category="$($WP term list category --slug=checkup --field=term_id)" \
  --post_content="$(cat "${CONTENT_DIR}/news-sample-2.html")" >/dev/null
echo "  created: 定期検診のご案内"

echo "== メニューの作成と割り当て =="
if ! $WP menu list --fields=name --format=csv | grep -q "メインメニュー"; then
  $WP menu create "メインメニュー" >/dev/null
fi
if ! $WP menu list --fields=name --format=csv | grep -q "フッターメニュー"; then
  $WP menu create "フッターメニュー" >/dev/null
fi

add_menu_items() {
  local menu="$1"
  # スラッグからページIDを引いてメニューへ追加
  add_item() {
    local slug="$1" label="$2"
    local pid
    pid=$($WP post list --post_type=page --name="$slug" --field=ID)
    if [ -n "$pid" ]; then
      $WP menu item add-post "$menu" "$pid" --title="$label" >/dev/null
      echo "  added: ${label} -> ${menu}"
    fi
  }
  add_item "home"    "トップ"
  add_item "about"   "当院について"
  add_item "medical" "診療案内"
  add_item "first"   "初めての方へ"
  add_item "price"   "料金案内"
  add_item "staff"   "院長・スタッフ"
  add_item "news"    "お知らせ"
  add_item "access"  "アクセス・予約"
}

add_menu_items "メインメニュー"
add_menu_items "フッターメニュー"

$WP menu location assign "メインメニュー" primary
$WP menu location assign "フッターメニュー" footer

$WP rewrite flush --hard >/dev/null || true

echo ""
echo "セットアップが完了しました。"
echo "トップページ: $($WP option get siteurl)"
