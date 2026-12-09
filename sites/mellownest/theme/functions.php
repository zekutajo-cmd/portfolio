<?php
/**
 * MELLOW NEST CAFE theme functions.
 *
 * @package MellowNest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function mellownest_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => 'メインメニュー',
			'footer'  => 'フッターメニュー',
		)
	);

	add_image_size( 'mellownest-card', 640, 420, true );
	add_image_size( 'mellownest-hero', 1600, 900, true );
}
add_action( 'after_setup_theme', 'mellownest_setup' );

/**
 * Enqueue styles and scripts (Google Fonts + theme assets).
 */
function mellownest_enqueue_assets() {
	wp_enqueue_style(
		'mellownest-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=Zen+Old+Mincho:wght@400;700&family=Noto+Sans+JP:wght@400;500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'mellownest-style',
		get_stylesheet_uri(),
		array( 'mellownest-google-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'mellownest-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mellownest_enqueue_assets' );

/**
 * Shorter excerpts for news lists.
 *
 * @param int $length Default excerpt length.
 * @return int
 */
function mellownest_excerpt_length( $length ) {
	return 60;
}
add_filter( 'excerpt_length', 'mellownest_excerpt_length', 999 );

/**
 * Excerpt "more" marker.
 *
 * @param string $more Default marker.
 * @return string
 */
function mellownest_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'mellownest_excerpt_more' );

/**
 * Fallback menu shown before a menu is assigned in the admin.
 *
 * @param array $args Menu arguments.
 */
function mellownest_fallback_menu( $args ) {
	$pages = array(
		home_url( '/' )          => 'トップ',
		home_url( '/concept/' )  => 'コンセプト',
		home_url( '/menu/' )     => 'メニュー',
		home_url( '/shop/' )     => '豆と焼き菓子',
		home_url( '/access/' )   => '店舗情報',
		home_url( '/news/' )     => 'お知らせ',
	);

	echo '<ul>';
	foreach ( $pages as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
