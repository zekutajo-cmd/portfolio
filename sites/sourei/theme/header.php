<?php
/**
 * ヘッダーテンプレート
 *
 * @package Sourei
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
		<div class="site-branding">
			<a class="site-branding__mark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">SR</a>
			<div class="site-branding__text">
				<a class="site-branding__name" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				<div class="site-branding__sub">Sourei Precision Industry</div>
			</div>
		</div>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-menu">MENU</button>

		<nav class="main-nav" aria-label="メインメニュー">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
