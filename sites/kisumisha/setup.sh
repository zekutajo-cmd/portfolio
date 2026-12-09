#!/usr/bin/env bash
# =========================================================
# 木澄舎工務店 サイト構築セットアップスクリプト
#
# 使い方:
#   1. WordPress がインストール済みの環境で、WPルートに移動する
#   2. theme/ フォルダを wp-content/themes/kisumisha に配置する
#   3. このスクリプトを実行する:  bash setup.sh
#
# 前提: WP-CLI がインストールされていること
# 冪等ではありませんが、既存のページ・タームはスキップするよう配慮しています。
# =========================================================
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
CONTENT_DIR="${SCRIPT_DIR}/content"

echo "== 木澄舎工務店 セットアップを開始します =="

# ---------- 前提チェック ----------
if ! command -v wp >/dev/null 2>&1; then
  echo "エラー: WP-CLI（wp コマンド）が見つかりません。先に WP-CLI をインストールしてください。" >&2
  exit 1
fi

if ! wp core is-installed 2>/dev/null; then
  echo "エラー: このディレクトリは WordPress のルートではありません。wp-config.php のある場所で実行してください。" >&2
  exit 1
fi

# ---------- サイト基本設定 ----------
echo "-- サイト情報を設定します"
wp option update blogname "木澄舎工務店"
wp option update blogdescription "松本市の注文住宅・リノベーション工務店｜信州の木でつくる、澄んだ空気の家"
wp option update timezone_string "Asia/Tokyo"
wp option update date_format "Y年n月j日"

# ---------- テーマ有効化 ----------
echo "-- テーマ「kisumisha」を有効化します"
wp theme activate kisumisha

# ---------- 固定ページ作成 ----------
# 使い方: create_page <slug> <title> <content-file（空文字なら本文なし）>
create_page() {
  local slug="$1" title="$2" file="${3:-}"
  local existing
  existing="$(wp post list --post_type=page --name="${slug}" --format=ids)"
  if [ -n "${existing}" ]; then
    echo "   ページ「${title}」は既に存在します（ID: ${existing}）。スキップします。" >&2
    echo "${existing}"
    return
  fi
  local args=(--post_type=page --post_status=publish --post_name="${slug}" --post_title="${title}" --porcelain)
  if [ -n "${file}" ]; then
    args+=(--post_content="$(cat "${file}")")
  fi
  local new_id
  new_id="$(wp post create "${args[@]}")"
  echo "   ページ「${title}」を作成しました（ID: ${new_id}）" >&2
  echo "${new_id}"
}

echo "-- 固定ページを作成します"
HOME_ID="$(create_page "home" "トップページ" "")"
ABOUT_ID="$(create_page "about" "私たちについて" "${CONTENT_DIR}/about.html")"
FLOW_ID="$(create_page "flow" "家づくりの流れ" "${CONTENT_DIR}/flow.html")"
PRICE_ID="$(create_page "price" "料金・仕様" "${CONTENT_DIR}/price.html")"
COMPANY_ID="$(create_page "company" "会社概要" "${CONTENT_DIR}/company.html")"
CONTACT_ID="$(create_page "contact" "お問い合わせ" "${CONTENT_DIR}/contact.html")"

# ---------- フロントページ設定 ----------
echo "-- トップページを固定ページに設定します"
wp option update show_on_front "page"
wp option update page_on_front "${HOME_ID}"

# ---------- パーマリンク ----------
echo "-- パーマリンクを設定します"
wp rewrite structure '/%postname%/' --hard
wp rewrite flush --hard

# ---------- メニュー作成 ----------
echo "-- メニューを作成します"
wp menu create "メインメニュー" >/dev/null 2>&1 || true
wp menu create "フッターメニュー" >/dev/null 2>&1 || true

MAIN_MENU_ID="$(wp eval '$m = wp_get_nav_menu_object("メインメニュー"); echo $m ? $m->term_id : "";')"
FOOTER_MENU_ID="$(wp eval '$m = wp_get_nav_menu_object("フッターメニュー"); echo $m ? $m->term_id : "";')"
SITE_URL="$(wp option get home)"
WORKS_URL="${SITE_URL}/works"

if [ -n "${MAIN_MENU_ID}" ]; then
  # 既存アイテムがある場合は重複を避けるため、アイテムが空のときだけ追加する
  ITEM_COUNT="$(wp menu item list "${MAIN_MENU_ID}" --format=count)"
  if [ "${ITEM_COUNT}" = "0" ]; then
    wp menu item add-post "${MAIN_MENU_ID}" "${HOME_ID}" --title="トップ"
    wp menu item add-post "${MAIN_MENU_ID}" "${ABOUT_ID}" --title="私たちについて"
    wp menu item add-custom "${MAIN_MENU_ID}" "施工事例" "${WORKS_URL}"
    wp menu item add-post "${MAIN_MENU_ID}" "${FLOW_ID}" --title="家づくりの流れ"
    wp menu item add-post "${MAIN_MENU_ID}" "${PRICE_ID}" --title="料金・仕様"
    wp menu item add-post "${MAIN_MENU_ID}" "${COMPANY_ID}" --title="会社概要"
    wp menu item add-post "${MAIN_MENU_ID}" "${CONTACT_ID}" --title="お問い合わせ"
  fi
  wp menu location assign "${MAIN_MENU_ID}" primary
  echo "   メインメニューを primary に割り当てました"
fi

if [ -n "${FOOTER_MENU_ID}" ]; then
  ITEM_COUNT="$(wp menu item list "${FOOTER_MENU_ID}" --format=count)"
  if [ "${ITEM_COUNT}" = "0" ]; then
    wp menu item add-post "${FOOTER_MENU_ID}" "${ABOUT_ID}" --title="私たちについて"
    wp menu item add-custom "${FOOTER_MENU_ID}" "施工事例" "${WORKS_URL}"
    wp menu item add-post "${FOOTER_MENU_ID}" "${FLOW_ID}" --title="家づくりの流れ"
    wp menu item add-post "${FOOTER_MENU_ID}" "${PRICE_ID}" --title="料金・仕様"
    wp menu item add-post "${FOOTER_MENU_ID}" "${COMPANY_ID}" --title="会社概要"
    wp menu item add-post "${FOOTER_MENU_ID}" "${CONTACT_ID}" --title="お問い合わせ"
  fi
  wp menu location assign "${FOOTER_MENU_ID}" footer
  echo "   フッターメニューを footer に割り当てました"
fi

# ---------- 施工カテゴリ（ターム）作成 ----------
echo "-- 施工カテゴリを作成します"
wp term create works_cat "新築" --slug="new-build" >/dev/null 2>&1 || true
wp term create works_cat "リノベーション" --slug="renovation" >/dev/null 2>&1 || true
wp term create works_cat "二世帯住宅" --slug="two-family" >/dev/null 2>&1 || true

# ---------- 施工実績サンプルの投稿 ----------
THEME_DIR="$(wp theme path kisumisha 2>/dev/null || true)"
if [ -z "${THEME_DIR}" ] || [ ! -d "${THEME_DIR}" ]; then
  THEME_DIR="$(wp theme path)/kisumisha"
fi

# 使い方: create_work <title> <content-file> <term-slug> <image-file> <excerpt>
create_work() {
  local title="$1" file="$2" term="$3" img="$4" excerpt="$5"
  local existing
  existing="$(wp post list --post_type=works --title="${title}" --format=ids)"
  if [ -n "${existing}" ]; then
    echo "   施工実績「${title}」は既に存在します。スキップします。"
    return
  fi
  local post_id
  post_id="$(wp post create \
    --post_type=works \
    --post_status=publish \
    --post_title="${title}" \
    --post_excerpt="${excerpt}" \
    --post_content="$(cat "${file}")" \
    --porcelain)"
  wp post term set "${post_id}" works_cat "${term}" >/dev/null
  if [ -f "${THEME_DIR}/assets/img/${img}" ]; then
    local attach_id
    attach_id="$(wp media import "${THEME_DIR}/assets/img/${img}" --porcelain)"
    wp post meta update "${post_id}" _thumbnail_id "${attach_id}" >/dev/null
  fi
  echo "   施工実績「${title}」を投稿しました（ID: ${post_id}）"
}

echo "-- 施工実績サンプルを投稿します"
create_work "風の通る平屋" "${CONTENT_DIR}/works-sample-1.html" "new-build" "works-1.jpg" \
  "松本市の平屋の新築事例。南向きの大開口と土間のある玄関で、風と光を取り込む住まいです。"
create_work "台所から生まれ変わる家" "${CONTENT_DIR}/works-sample-2.html" "renovation" "works-2.jpg" \
  "安曇野市の築32年戸建てリノベーション。断熱改修と対面キッチンのあるLDKへの一新事例です。"
create_work "三世代が集う二世帯住宅" "${CONTENT_DIR}/works-sample-3.html" "two-family" "works-3.jpg" \
  "松本市の部分共用型二世帯住宅。中庭を囲むコの字プランで、三世代が程よい距離感で暮らします。"

# ---------- お知らせサンプル ----------
echo "-- お知らせサンプルを投稿します"
NEWS_EXISTS="$(wp post list --post_type=post --title="ホームページを公開しました" --format=ids)"
if [ -z "${NEWS_EXISTS}" ]; then
  wp post create \
    --post_type=post \
    --post_status=publish \
    --post_title="ホームページを公開しました" \
    --post_content="<p>木澄舎工務店のホームページを公開しました。施工事例や家づくりの流れ、料金・仕様についてご案内しています。家づくりをご検討の方は、どうぞお気軽にお問い合わせください。</p>" \
    --porcelain >/dev/null
  echo "   お知らせを投稿しました"
fi

# ---------- 仕上げ ----------
wp rewrite flush --hard

echo ""
echo "== セットアップが完了しました =="
echo "サイトURL: ${SITE_URL}"
echo "施工事例 : ${WORKS_URL}"
echo "管理画面 : ${SITE_URL}/wp-admin/"
