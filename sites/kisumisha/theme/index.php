<?php
/**
 * 投稿一覧（フォールバック）テンプレート
 *
 * @package Kisumisha
 */

get_header();
?>

<main>
	<section class="page-hero">
		<div class="container">
			<span class="en">News &amp; Column</span>
			<h1>お知らせ・コラム</h1>
		</div>
	</section>

	<div class="page-body">
		<div class="container">
			<div class="post-list">
				<?php if ( have_posts() ) : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 60, '…' ) ); ?></p>
						</article>
					<?php endwhile; ?>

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
					<p>現在、表示できる記事はありません。</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
