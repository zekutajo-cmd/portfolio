#!/usr/bin/env bash
# ============================================================
# MELLOW NEST CAFE - site setup script (WP-CLI)
#
# 前提:
#   - WordPress がインストール済みで、WP-CLI (wp) が使えること
#   - theme/ を wp-content/themes/mellownest にコピー済みであること
#   - このスクリプトと同じ階層に content/ フォルダがあること
#
# 使い方:
#   WordPress のルートディレクトリで実行:  bash setup.sh
#   別の場所から実行:                      bash setup.sh --path=/path/to/wordpress
#
# 内容:
#   テーマ有効化 / 基本設定 / 固定ページ作成 / メニュー作成と割り当て
#   お知らせサンプル投稿 / フロントページ設定
#   ※ 何度実行しても重複作成しないよう、スラッグで既存チェックをします
# ============================================================
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
CONTENT_DIR="${SCRIPT_DIR}/content"

WP="wp"
if [ "${1:-}" != "" ]; then
  WP="wp $1"   # 例: --path=/var/www/html
fi

echo "== MELLOW NEST CAFE セットアップを開始します =="

# ---------- 基本設定 ----------
$WP option update blogname "MELLOW NEST CAFE"
$WP option update blogdescription "倉敷の自家焙煎コーヒーと焼き菓子のお店"
$WP option update timezone_string "Asia/Tokyo"
$WP option update date_format "Y.m.d"
$WP rewrite structure '/%postname%/' --hard >/dev/null

# ---------- テーマ有効化 ----------
$WP theme activate mellownest

# ---------- カテゴリー ----------
create_category() {
  local name="$1" slug="$2"
  if ! $WP term list category --slug="$slug" --field=name | grep -qx "$name"; then
    $WP term create category "$name" --slug="$slug" >/dev/null
    echo "カテゴリー作成: ${name}"
  fi
}
create_category "お知らせ" "news-info"
create_category "季節の便り" "seasonal"

# ---------- 固定ページ ----------
# 使い方: get_or_create_page <slug> <title> [content_file]
get_or_create_page() {
  local slug="$1" title="$2" file="${3:-}"
  local id
  id="$($WP post list --post_type=page --name="$slug" --field=ID 2>/dev/null || true)"
  if [ -z "$id" ]; then
    local args=(--post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --porcelain)
    if [ -n "$file" ] && [ -f "$file" ]; then
      id="$($WP post create "${args[@]}" --post_content="$(cat "$file")")"
    else
      id="$($WP post create "${args[@]}")"
    fi
    echo "ページ作成: ${title} (ID: ${id})"
  else
    echo "ページ既存: ${title} (ID: ${id})"
  fi
  echo "$id"
}

HOME_ID="$(get_or_create_page "home" "トップ" | tail -n1)"
CONCEPT_ID="$(get_or_create_page "concept" "コンセプト" "${CONTENT_DIR}/concept.html" | tail -n1)"
MENU_ID="$(get_or_create_page "menu" "メニュー" "${CONTENT_DIR}/menu.html" | tail -n1)"
SHOP_ID="$(get_or_create_page "shop" "豆と焼き菓子" "${CONTENT_DIR}/shop.html" | tail -n1)"
ACCESS_ID="$(get_or_create_page "access" "店舗情報" "${CONTENT_DIR}/access.html" | tail -n1)"
NEWS_ID="$(get_or_create_page "news" "お知らせ" | tail -n1)"

# ---------- フロントページ / 投稿ページ ----------
$WP option update show_on_front page
$WP option update page_on_front "$HOME_ID"
$WP option update page_for_posts "$NEWS_ID"

# ---------- お知らせサンプル投稿 ----------
create_sample_post() {
  local title="$1" file="$2" cat_slug="$3" date="$4"
  local exists
  exists="$($WP post list --post_type=post --title="$title" --field=ID 2>/dev/null || true)"
  if [ -z "$exists" ]; then
    local cat_id
    cat_id="$($WP term list category --slug="$cat_slug" --field=term_id)"
    $WP post create --post_type=post --post_status=publish \
      --post_title="$title" --post_date="$date" \
      --post_category="$cat_id" \
      --post_content="$(cat "$file")" >/dev/null
    echo "投稿作成: ${title}"
  else
    echo "投稿既存: ${title}"
  fi
}
create_sample_post "秋の季節のドリンクと限定ブレンドのお知らせ" "${CONTENT_DIR}/news-sample-1.html" "seasonal" "2026-10-15 10:00:00"
create_sample_post "焼き菓子の詰め合わせ「巣箱ボックス」販売開始" "${CONTENT_DIR}/news-sample-2.html" "news-info" "2026-11-02 10:00:00"

# ---------- メニュー ----------
MENU_NAME="メインメニュー"
if ! $WP menu list --fields=name --format=csv | grep -qx "$MENU_NAME"; then
  $WP menu create "$MENU_NAME" >/dev/null
  echo "メニュー作成: ${MENU_NAME}"
fi

add_menu_item() {
  local page_id="$1"
  if ! $WP menu item list "$MENU_NAME" --fields=object_id --format=csv | grep -qx "$page_id"; then
    $WP menu item add-post "$MENU_NAME" "$page_id" >/dev/null
  fi
}
add_menu_item "$HOME_ID"
add_menu_item "$CONCEPT_ID"
add_menu_item "$MENU_ID"
add_menu_item "$SHOP_ID"
add_menu_item "$ACCESS_ID"
add_menu_item "$NEWS_ID"

$WP menu location assign "$MENU_NAME" primary
$WP menu location assign "$MENU_NAME" footer

# ---------- 初期サンプルの削除（残っている場合のみ） ----------
if $WP post list --post_type=post --name=hello-world --field=ID | grep -q .; then
  $WP post delete $($WP post list --post_type=post --name=hello-world --field=ID) --force >/dev/null
  echo "初期サンプル投稿を削除しました"
fi
if $WP post list --post_type=page --name=sample-page --field=ID | grep -q .; then
  $WP post delete $($WP post list --post_type=page --name=sample-page --field=ID) --force >/dev/null
  echo "初期サンプルページを削除しました"
fi

$WP rewrite flush --hard >/dev/null

echo "== セットアップ完了 =="
echo "トップページ: $($WP option get home)"
