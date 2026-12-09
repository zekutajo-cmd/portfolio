<?php
/**
 * お知らせ一覧（投稿一覧）テンプレート
 *
 * @package Soyotsuki
 */

get_header();
?>

<section class="page-header">
	<div class="container">
		<span class="page-header__en">NEWS</span>
		<h1>お知らせ</h1>
		<p class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a> ＞ お知らせ</p>
	</div>
</section>

<div class="entry-content">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<ul class="news-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<a href="<?php the_permalink(); ?>">
							<span class="news-date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
							<span class="news-cat"><?php echo soyotsuki_get_primary_category(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="news-title"><?php the_title(); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>

			<div class="pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => '‹',
						'next_text' => '›',
					)
				);
				?>
			</div>
		<?php else : ?>
			<p style="text-align:center;">現在お知らせはありません。</p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
