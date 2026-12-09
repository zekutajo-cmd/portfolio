<?php
/**
 * 固定ページテンプレート
 *
 * @package Kisumisha
 */

get_header();
?>

<main>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<div class="page-body">
			<div class="container">
				<article id="page-<?php the_ID(); ?>" <?php post_class( 'entry-content' ); ?>>
					<?php the_content(); ?>
				</article>
			</div>
		</div>
	<?php endwhile; ?>
</main>

<?php
get_footer();
