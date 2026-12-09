<?php
/**
 * ヘッダーテンプレート
 *
 * @package Soyotsuki
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container site-header__inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?> トップページへ">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<svg class="site-logo__icon" viewBox="0 0 48 48" fill="none" aria-hidden="true">
					<circle cx="24" cy="24" r="23" fill="#E5F3EF"/>
					<path d="M24 10c-2.2-1.9-4.6-2.6-6.9-2.1-3.9.8-6.1 3.8-5.6 7.6.4 3 1.7 5.4 2.6 8.1.8 2.4 1.2 5.1 1.7 7.7.3 1.9 1 4.6 3 4.6 2.3 0 2-3.6 2.6-5.4.3-1 .8-2.1 2.6-2.1s2.3 1.1 2.6 2.1c.6 1.8.3 5.4 2.6 5.4 2 0 2.7-2.7 3-4.6.5-2.6.9-5.3 1.7-7.7.9-2.7 2.2-5.1 2.6-8.1.5-3.8-1.7-6.8-5.6-7.6-2.3-.5-4.7.2-6.9 2.1z" fill="#83C5B7"/>
				</svg>
				<span class="site-logo__name">
					そよつき歯科クリニック
					<span class="site-logo__sub">SOYOTSUKI DENTAL CLINIC</span>
				</span>
			<?php endif; ?>
		</a>

		<nav class="global-nav" aria-label="メインメニュー">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="header-tel">
			<span class="header-tel__label">ご予約・お問い合わせ</span>
			<a class="header-tel__number" href="tel:0490000000">049-000-0000</a>
		</div>

		<button class="nav-toggle" type="button" aria-label="メニューを開く" aria-expanded="false">
			<span></span><span></span><span></span>
		</button>
	</div>
</header>

<main id="main" class="site-main">
