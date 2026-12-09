<?php
/**
 * 木澄舎工務店テーマ functions
 *
 * @package Kisumisha
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマの基本セットアップ
 */
function kisumisha_setup() {
	// <title> タグを WordPress に管理させる
	add_theme_support( 'title-tag' );

	// アイキャッチ画像
	add_theme_support( 'post-thumbnails' );

	// HTML5 マークアップ
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// カスタムロゴ（管理画面から差し替え可能）
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// メニュー位置
	register_nav_menus(
		array(
			'primary' => 'メインメニュー（ヘッダー）',
			'footer'  => 'フッターメニュー',
		)
	);

	// 画像サイズ
	add_image_size( 'kisumisha-hero', 1920, 1080, true );
	add_image_size( 'kisumisha-card', 800, 600, true );
	add_image_size( 'kisumisha-wide', 1200, 675, true );
}
add_action( 'after_setup_theme', 'kisumisha_setup' );

/**
 * スタイルとスクリプトの読み込み
 */
function kisumisha_enqueue_assets() {
	$theme   = wp_get_theme();
	$version = $theme->get( 'Version' );

	// Google Fonts: Noto Serif JP / Noto Sans JP
	wp_enqueue_style(
		'kisumisha-google-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Noto+Serif+JP:wght@500;600;700&display=swap',
		array(),
		null
	);

	// メインスタイルシート
	wp_enqueue_style(
		'kisumisha-style',
		get_stylesheet_uri(),
		array( 'kisumisha-google-fonts' ),
		$version
	);

	// メインスクリプト（モバイルメニュー等）
	wp_enqueue_script(
		'kisumisha-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'kisumisha_enqueue_assets' );

/**
 * カスタム投稿タイプ「施工実績（works）」と
 * カスタムタクソノミー「施工カテゴリ（works_cat）」の登録
 */
function kisumisha_register_works() {
	// ---- カスタム投稿タイプ：施工実績 ----
	$works_labels = array(
		'name'               => '施工実績',
		'singular_name'      => '施工実績',
		'menu_name'          => '施工実績',
		'add_new'            => '新規追加',
		'add_new_item'       => '施工実績を追加',
		'edit_item'          => '施工実績を編集',
		'new_item'           => '新しい施工実績',
		'view_item'          => '施工実績を表示',
		'search_items'       => '施工実績を検索',
		'not_found'          => '施工実績が見つかりません',
		'not_found_in_trash' => 'ゴミ箱に施工実績はありません',
		'all_items'          => '施工実績一覧',
	);

	register_post_type(
		'works',
		array(
			'labels'             => $works_labels,
			'public'             => true,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-building',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'has_archive'        => true,
			'rewrite'            => array( 'slug' => 'works', 'with_front' => false ),
			'show_in_rest'       => true, // ブロックエディタ対応
			'taxonomies'         => array( 'works_cat' ),
			'publicly_queryable' => true,
		)
	);

	// ---- カスタムタクソノミー：施工カテゴリ ----
	$cat_labels = array(
		'name'              => '施工カテゴリ',
		'singular_name'     => '施工カテゴリ',
		'search_items'      => '施工カテゴリを検索',
		'all_items'         => 'すべての施工カテゴリ',
		'parent_item'       => '親カテゴリ',
		'parent_item_colon' => '親カテゴリ:',
		'edit_item'         => '施工カテゴリを編集',
		'update_item'       => '施工カテゴリを更新',
		'add_new_item'      => '施工カテゴリを追加',
		'new_item_name'     => '新しい施工カテゴリ名',
		'menu_name'         => '施工カテゴリ',
	);

	register_taxonomy(
		'works_cat',
		array( 'works' ),
		array(
			'labels'            => $cat_labels,
			'hierarchical'      => true, // カテゴリ形式（チェックボックスUI）
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'works-cat', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'kisumisha_register_works' );

/**
 * テーマ有効化時にパーマリンクを再生成（CPT のリライトルールを反映）
 */
function kisumisha_flush_rewrite() {
	kisumisha_register_works();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'kisumisha_flush_rewrite' );

/**
 * 抜粋の文字数と末尾表記
 */
function kisumisha_excerpt_length( $length ) {
	return 90;
}
add_filter( 'excerpt_length', 'kisumisha_excerpt_length', 999 );

function kisumisha_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'kisumisha_excerpt_more' );

/**
 * ウィジェットエリア（フッター補助）
 */
function kisumisha_widgets_init() {
	register_sidebar(
		array(
			'name'          => 'フッターウィジェット',
			'id'            => 'footer-1',
			'description'   => 'フッターに表示されるウィジェットエリアです。',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'kisumisha_widgets_init' );

/**
 * メニュー未設定時のフォールバック
 * （固定ページ＋施工実績アーカイブへのリンクを自動生成）
 */
function kisumisha_primary_menu_fallback() {
	$items = array(
		array( home_url( '/' ), 'トップ' ),
		array( home_url( '/about/' ), '私たちについて' ),
		array( get_post_type_archive_link( 'works' ), '施工事例' ),
		array( home_url( '/flow/' ), '家づくりの流れ' ),
		array( home_url( '/price/' ), '料金・仕様' ),
		array( home_url( '/company/' ), '会社概要' ),
		array( home_url( '/contact/' ), 'お問い合わせ' ),
	);
	echo '<ul>';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item[0] ), esc_html( $item[1] ) );
	}
	echo '</ul>';
}

function kisumisha_footer_menu_fallback() {
	$items = array(
		array( home_url( '/about/' ), '私たちについて' ),
		array( get_post_type_archive_link( 'works' ), '施工事例' ),
		array( home_url( '/flow/' ), '家づくりの流れ' ),
		array( home_url( '/price/' ), '料金・仕様' ),
		array( home_url( '/company/' ), '会社概要' ),
		array( home_url( '/contact/' ), 'お問い合わせ' ),
	);
	echo '<ul>';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item[0] ), esc_html( $item[1] ) );
	}
	echo '</ul>';
}

/**
 * 施工実績アーカイブの表示件数
 */
function kisumisha_works_archive_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'works' ) ) {
		$query->set( 'posts_per_page', 9 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'kisumisha_works_archive_query' );
