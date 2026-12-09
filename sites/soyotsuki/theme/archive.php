<?php
/**
 * アーカイブテンプレート（カテゴリ・日付別お知らせ一覧）
 *
 * @package Soyotsuki
 */

get_header();
?>

<section class="page-header">
	<div class="container">
		<span class="page-header__en">NEWS ARCHIVE</span>
		<h1><?php the_archive_title(); ?></h1>
		<p class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a> ＞ <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ</a> ＞ <?php the_archive_title(); ?></p>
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
			<p style="text-align:center;">該当するお知らせはありません。</p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
