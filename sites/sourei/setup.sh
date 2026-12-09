#!/usr/bin/env bash
# ============================================================
# 蒼嶺精密工業 サイト構築スクリプト（WP-CLI）
#
# 実行前提:
#   - WordPress がインストール済みで、WP-CLI が使えること
#   - theme/ フォルダを wp-content/themes/sourei にコピー済みであること
#   - WordPress のルートディレクトリで実行すること
#     （別の場所から実行する場合は WP_PATH 環境変数でルートを指定）
#
# 冪等性: 既に存在するページ・投稿・メニューは再作成しません。
# ============================================================
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
CONTENT_DIR="${SCRIPT_DIR}/content"
WP_PATH="${WP_PATH:-.}"
WP="wp --path=${WP_PATH}"

# --- WP-CLI チェック -------------------------------------------------
if ! command -v wp >/dev/null 2>&1; then
  echo "エラー: WP-CLI が見つかりません。https://wp-cli.org/ を参照してインストールしてください。" >&2
  exit 1
fi

if ! ${WP} core is-installed >/dev/null 2>&1; then
  echo "エラー: ${WP_PATH} に WordPress がインストールされていません。" >&2
  exit 1
fi

echo "== テーマを有効化します =="
${WP} theme activate sourei

echo "== サイト設定 =="
${WP} option update blogdescription "CNC加工・精密金属部品の製造"
${WP} rewrite structure '/%postname%/' --hard
${WP} rewrite flush --hard

# --- ページ作成ヘルパー ---------------------------------------------
# 使い方: create_page <slug> <title> <content-file|->
create_page() {
  local slug="$1" title="$2" file="$3"
  local existing
  existing="$(${WP} post list --post_type=page --name="${slug}" --field=ID --format=csv 2>/dev/null | head -n 1 || true)"
  if [ -n "${existing}" ]; then
    echo "  既存ページをスキップ: ${slug} (ID: ${existing})" >&2
    echo "${existing}"
    return
  fi
  local args=(post create --post_type=page --post_status=publish --post_name="${slug}" --post_title="${title}" --porcelain)
  if [ "${file}" != "-" ]; then
    args+=(--post_content="$(cat "${CONTENT_DIR}/${file}")")
  fi
  local id
  id="$(${WP} "${args[@]}")"
  echo "  ページを作成: ${slug} (ID: ${id})" >&2
  echo "${id}"
}

echo "== 固定ページを作成します =="
HOME_ID="$(create_page home       "ホーム"         -)"
COMPANY_ID="$(create_page company  "会社概要"       company.html)"
BUSINESS_ID="$(create_page business "事業・技術紹介" business.html)"
QUALITY_ID="$(create_page quality   "品質管理"       quality.html)"
RECRUIT_ID="$(create_page recruit   "採用情報"       recruit.html)"
CONTACT_ID="$(create_page contact   "お問い合わせ"   contact.html)"

echo "== フロントページを設定します =="
${WP} option update show_on_front page
${WP} option update page_on_front "${HOME_ID}"

# --- 設備サンプル投稿ヘルパー ---------------------------------------
create_equipment() {
  local slug="$1" title="$2" file="$3" excerpt="$4"
  local existing
  existing="$(${WP} post list --post_type=equipment --name="${slug}" --field=ID --format=csv 2>/dev/null | head -n 1 || true)"
  if [ -n "${existing}" ]; then
    echo "  既存の設備投稿をスキップ: ${slug} (ID: ${existing})"
    return
  fi
  ${WP} post create \
    --post_type=equipment \
    --post_status=publish \
    --post_name="${slug}" \
    --post_title="${title}" \
    --post_excerpt="${excerpt}" \
    --post_content="$(cat "${CONTENT_DIR}/${file}")" \
    --porcelain >/dev/null
  echo "  設備投稿を作成: ${slug}"
}

echo "== 設備サンプルを投稿します =="
create_equipment "equipment-5axis" "5軸マシニングセンタ" "equipment-sample-1.html" \
  "同時5軸制御で複雑な三次元形状をワンチャック加工。最大加工ワーク800×800×600mm、位置決め精度±0.003mm。"
create_equipment "equipment-lathe" "CNC複合加工機（CNC旋盤）" "equipment-sample-2.html" \
  "旋削とミーリングを1台で完結。バーフィーダによる連続無人運転で、シャフト類の量産に対応します。"
create_equipment "equipment-cmm" "三次元測定機" "equipment-sample-3.html" \
  "ミクロン単位の寸法検証を行う品質保証の要。恒温測定室で幾何公差まで数値化します。"

# --- メニュー作成 -----------------------------------------------------
setup_menu() {
  local menu_name="$1" location="$2"
  if ${WP} menu list --format=csv | grep -q "^${menu_name},"; then
    echo "  既存メニューをスキップ: ${menu_name}"
  else
    ${WP} menu create "${menu_name}" >/dev/null
    ${WP} menu item add-post "${menu_name}" "${HOME_ID}"    --title="TOP" >/dev/null
    ${WP} menu item add-post "${menu_name}" "${COMPANY_ID}"  --title="会社概要" >/dev/null
    ${WP} menu item add-post "${menu_name}" "${BUSINESS_ID}" --title="事業・技術紹介" >/dev/null
    ${WP} menu item add-custom "${menu_name}" "設備紹介" "$(${WP} option get home)/equipment/" >/dev/null
    ${WP} menu item add-post "${menu_name}" "${QUALITY_ID}"  --title="品質管理" >/dev/null
    ${WP} menu item add-post "${menu_name}" "${RECRUIT_ID}"  --title="採用情報" >/dev/null
    ${WP} menu item add-post "${menu_name}" "${CONTACT_ID}"  --title="お問い合わせ" >/dev/null
    echo "  メニューを作成: ${menu_name}"
  fi
  ${WP} menu location assign "${menu_name}" "${location}" >/dev/null
  echo "  メニューを割り当て: ${menu_name} -> ${location}"
}

echo "== メニューを作成します =="
setup_menu "メインメニュー" primary
setup_menu "フッターメニュー" footer

echo ""
echo "============================================================"
echo "構築が完了しました。"
echo "  サイトURL : $(${WP} option get home)"
echo "  テーマ    : sourei（有効化済み）"
echo "  ページ    : TOP / 会社概要 / 事業・技術紹介 / 品質管理 / 採用情報 / お問い合わせ"
echo "  設備紹介  : $(${WP} option get home)/equipment/"
echo "============================================================"
