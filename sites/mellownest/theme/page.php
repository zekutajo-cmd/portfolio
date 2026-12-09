<?php
/**
 * Static page template.
 *
 * @package MellowNest
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<div class="page-hero">
		<div class="container">
			<span class="page-hero__en"><?php echo esc_html( strtoupper( get_post_field( 'post_name', get_the_ID() ) ) ); ?></span>
			<h1 class="page-hero__title"><?php the_title(); ?></h1>
		</div>
	</div>

	<div class="container">
		<div class="entry-wrap">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumb">
					<?php the_post_thumbnail( 'mellownest-hero' ); ?>
				</figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</div>
<?php endwhile; ?>

<?php
get_footer();
