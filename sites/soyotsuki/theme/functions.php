<?php
/**
 * Soyotsuki Dental テーマ機能定義
 *
 * @package Soyotsuki
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマのセットアップ
 */
function soyotsuki_setup() {
	// タイトルタグを WordPress に任せる
	add_theme_support( 'title-tag' );

	// アイキャッチ画像
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 800, 520, true );

	// HTML5 マークアップ
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// カスタムロゴ
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 88,
			'width'       => 88,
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

	// 抜粋の長さ
	add_filter( 'excerpt_length', function () {
		return 80;
	} );
	add_filter( 'excerpt_more', function () {
		return '…';
	} );
}
add_action( 'after_setup_theme', 'soyotsuki_setup' );

/**
 * スタイルとスクリプトの読み込み
 */
function soyotsuki_enqueue_scripts() {
	// Google Fonts: Noto Sans JP + Zen Maru Gothic
	wp_enqueue_style(
		'soyotsuki-google-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Zen+Maru+Gothic:wght@500;700&display=swap',
		array(),
		null
	);

	// テーマ本体のスタイル
	wp_enqueue_style(
		'soyotsuki-style',
		get_stylesheet_uri(),
		array( 'soyotsuki-google-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	// モバイルメニュー用スクリプト
	wp_enqueue_script(
		'soyotsuki-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'soyotsuki_enqueue_scripts' );

/**
 * ウィジェットエリア（フッター情報欄）
 */
function soyotsuki_widgets_init() {
	register_sidebar(
		array(
			'name'          => 'フッターウィジェット',
			'id'            => 'footer-1',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'soyotsuki_widgets_init' );

/**
 * お知らせカテゴリのバッジ用クラスを返す
 *
 * @param int $post_id 投稿ID
 * @return string カテゴリ名（なければ「お知らせ」）
 */
function soyotsuki_get_primary_category( $post_id = null ) {
	$categories = get_the_category( $post_id );
	if ( ! empty( $categories ) ) {
		return esc_html( $categories[0]->name );
	}
	return 'お知らせ';
}
