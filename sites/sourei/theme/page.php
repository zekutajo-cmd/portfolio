<?php
/**
 * 固定ページテンプレート
 *
 * @package Sourei
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero">
		<div class="container">
			<p class="page-hero__eyebrow"><?php echo esc_html( strtoupper( get_post_field( 'post_name', get_the_ID() ) ) ); ?></p>
			<h1 class="page-hero__title"><?php the_title(); ?></h1>
			<nav class="breadcrumbs" aria-label="パンくずリスト">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>　＞　<?php the_title(); ?>
			</nav>
		</div>
	</section>

	<div class="entry">
		<div class="container">
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:40px;"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
