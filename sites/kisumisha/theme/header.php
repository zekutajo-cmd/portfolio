<?php
/**
 * ヘッダーテンプレート
 *
 * @package Kisumisha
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
	<div class="container header-inner">
		<div class="site-logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="logo-main"><?php bloginfo( 'name' ); ?></span>
					<span class="logo-sub">Kisumisha Koumuten</span>
				</a>
			<?php endif; ?>
		</div>

		<div class="header-nav-wrap">
			<button class="nav-toggle" id="navToggle" aria-label="メニューを開閉" aria-expanded="false" aria-controls="globalNav">
				<span></span>
			</button>

			<nav class="global-nav" id="globalNav" aria-label="メインメニュー">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'kisumisha_primary_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="header-tel">
				<span class="tel-label">お電話でのご相談</span>
				<a class="tel-num" href="tel:02630000000">0263-000-0000</a>
			</div>
		</div>
	</div>
</header>
