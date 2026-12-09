<?php
/**
 * Sourei Precision テーマの関数定義
 *
 * @package Sourei
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマのセットアップ
 */
function sourei_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => 'メインメニュー（ヘッダー）',
			'footer'  => 'フッターメニュー',
		)
	);

	add_image_size( 'sourei-equipment', 800, 450, true );
}
add_action( 'after_setup_theme', 'sourei_setup' );

/**
 * スタイルとフォントの読み込み
 */
function sourei_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'sourei-fonts',
		'https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Noto+Sans+JP:wght@400;500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sourei-style',
		get_stylesheet_uri(),
		array( 'sourei-fonts' ),
		$theme->get( 'Version' )
	);

	wp_enqueue_script(
		'sourei-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$theme->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sourei_enqueue_assets' );

/**
 * カスタム投稿タイプ「設備紹介（equipment）」の登録
 */
function sourei_register_equipment_cpt() {
	$labels = array(
		'name'               => '設備紹介',
		'singular_name'      => '設備',
		'menu_name'          => '設備紹介',
		'add_new'            => '新規追加',
		'add_new_item'       => '新しい設備を追加',
		'edit_item'          => '設備を編集',
		'new_item'           => '新しい設備',
		'view_item'          => '設備を表示',
		'search_items'       => '設備を検索',
		'not_found'          => '設備が見つかりません',
		'not_found_in_trash' => 'ゴミ箱に設備はありません',
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest_api'   => true,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-admin-generic',
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'equipment', 'with_front' => false ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
	);

	register_post_type( 'equipment', $args );
}
add_action( 'init', 'sourei_register_equipment_cpt' );

/**
 * テーマ有効化時にパーマリンクをフラッシュ（CPTのアーカイブURLを有効化）
 */
function sourei_flush_rewrite() {
	sourei_register_equipment_cpt();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'sourei_flush_rewrite' );

/**
 * 設備アーカイブの表示件数
 */
function sourei_equipment_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'equipment' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'orderby', 'menu_order date' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'sourei_equipment_query' );

/**
 * 抜粋の末尾を変更
 */
function sourei_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'sourei_excerpt_more' );
