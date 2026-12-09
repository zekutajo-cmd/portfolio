<?php
/**
 * 施工実績（カスタム投稿タイプ「works」）詳細テンプレート
 *
 * @package Kisumisha
 */

get_header();
?>

<main>
	<?php
	while ( have_posts() ) :
		the_post();
		$terms = get_the_terms( get_the_ID(), 'works_cat' );
		?>
		<section class="page-hero">
			<div class="container">
				<span class="en">Works</span>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<div class="page-body">
			<div class="container">
				<article id="works-<?php the_ID(); ?>" <?php post_class( 'entry-content' ); ?>>

					<div class="single-works-meta">
						<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
							<?php foreach ( $terms as $term ) : ?>
								<a class="works-filter" style="display:inline;" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
									<span class="cat" style="font-size:12px; letter-spacing:0.16em; color:var(--color-green); border:1px solid var(--color-green); padding:3px 12px; border-radius:999px;"><?php echo esc_html( $term->name ); ?></span>
								</a>
							<?php endforeach; ?>
						<?php endif; ?>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">竣工・公開：<?php echo esc_html( get_the_date( 'Y年n月' ) ); ?></time>
					</div>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="single-works-hero">
							<?php the_post_thumbnail( 'kisumisha-wide' ); ?>
						</div>
					<?php endif; ?>

					<div style="margin-top: 36px;">
						<?php the_content(); ?>
					</div>
				</article>

				<nav class="post-nav" aria-label="前後の施工事例">
					<span><?php previous_post_link( '%link', '← 前の事例' ); ?></span>
					<span><a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">施工事例の一覧へ</a></span>
					<span><?php next_post_link( '%link', '次の事例 →' ); ?></span>
				</nav>
			</div>
		</div>
	<?php endwhile; ?>
</main>

<?php
get_footer();
