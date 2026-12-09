<?php
/**
 * 施工実績アーカイブ（カスタム投稿タイプ「works」一覧）
 * 施工カテゴリのタクソノミーアーカイブでも共用されます（taxonomy-works_cat.php から読み込み）。
 *
 * @package Kisumisha
 */

get_header();

$current_term = null;
if ( is_tax( 'works_cat' ) ) {
	$current_term = get_queried_object();
}
$terms = get_terms(
	array(
		'taxonomy'   => 'works_cat',
		'hide_empty' => false,
	)
);
?>

<main>
	<section class="page-hero">
		<div class="container">
			<span class="en">Works</span>
			<h1>
				<?php
				if ( $current_term instanceof WP_Term ) {
					echo '施工事例：' . esc_html( $current_term->name );
				} else {
					echo '施工事例';
				}
				?>
			</h1>
		</div>
	</section>

	<div class="page-body">
		<div class="container">

			<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
				<div class="works-filter">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>"<?php echo $current_term ? '' : ' class="is-current"'; ?>>すべて</a>
					<?php foreach ( $terms as $term ) : ?>
						<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"<?php echo ( $current_term && $current_term->term_id === $term->term_id ) ? ' class="is-current"' : ''; ?>>
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="works-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						$post_terms = get_the_terms( get_the_ID(), 'works_cat' );
						?>
						<a class="work-card" href="<?php the_permalink(); ?>">
							<div class="thumb">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'kisumisha-card' ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/interior.jpg' ); ?>" alt="">
								<?php endif; ?>
							</div>
							<div class="body">
								<?php if ( $post_terms && ! is_wp_error( $post_terms ) ) : ?>
									<span class="cat"><?php echo esc_html( $post_terms[0]->name ); ?></span>
								<?php endif; ?>
								<h3><?php the_title(); ?></h3>
								<p class="meta"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40, '…' ) ); ?></p>
							</div>
						</a>
					<?php endwhile; ?>
				</div>

				<div class="pagination">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => '← 前へ',
							'next_text' => '次へ →',
						)
					);
					?>
				</div>
			<?php else : ?>
				<p>現在、表示できる施工事例はありません。</p>
			<?php endif; ?>

		</div>
	</div>
</main>

<?php
get_footer();
