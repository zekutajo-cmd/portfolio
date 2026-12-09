<?php
/**
 * Header template.
 *
 * @package MellowNest
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container site-header__inner">
		<?php if ( is_front_page() ) : ?>
			<h1 class="site-logo" style="margin:0;">
		<?php else : ?>
			<div class="site-logo">
		<?php endif; ?>
			<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php bloginfo( 'name' ); ?>">
				<span class="site-logo__mark">MN</span>
				<span class="site-logo__text">
					<span class="site-logo__en">MELLOW NEST CAFE</span>
					<span class="site-logo__sub">自家焙煎と焼き菓子のお店 ― 倉敷</span>
				</span>
			</a>
		<?php if ( is_front_page() ) : ?>
			</h1>
		<?php else : ?>
			</div>
		<?php endif; ?>

		<button class="nav-toggle" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="main-nav">
			<span></span><span></span><span></span>
		</button>

		<nav class="main-nav" id="main-nav" aria-label="メインメニュー">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'mellownest_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
