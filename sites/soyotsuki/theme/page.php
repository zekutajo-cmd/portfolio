<?php
/**
 * 固定ページテンプレート
 *
 * @package Soyotsuki
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

<section class="page-header">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<p class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a> ＞ <?php the_title(); ?></p>
	</div>
</section>

<div class="entry-content">
	<div class="container">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-body' ); ?>>
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'post-thumbnail', array( 'style' => 'border-radius:18px; margin-bottom:36px;' ) );
			}
			the_content();
			?>
		</article>
	</div>
</div>

	<?php
endwhile;

get_footer();
