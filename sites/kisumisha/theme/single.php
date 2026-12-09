<?php
/**
 * 投稿（ブログ）詳細テンプレート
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
				<span class="en">News &amp; Column</span>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<div class="page-body">
			<div class="container">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content' ); ?>>
					<p class="single-works-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y年n月j日' ) ); ?></time>
					</p>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="single-works-hero" style="margin-bottom: 32px;">
							<?php the_post_thumbnail( 'kisumisha-wide' ); ?>
						</div>
					<?php endif; ?>

					<?php the_content(); ?>
				</article>

				<nav class="post-nav" aria-label="前後の記事">
					<span><?php previous_post_link( '%link', '← 前の記事' ); ?></span>
					<span><?php next_post_link( '%link', '次の記事 →' ); ?></span>
				</nav>
			</div>
		</div>
	<?php endwhile; ?>
</main>

<?php
get_footer();
