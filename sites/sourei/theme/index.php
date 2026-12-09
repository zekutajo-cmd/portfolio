<?php
/**
 * 汎用フォールバックテンプレート
 *
 * @package Sourei
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<p class="page-hero__eyebrow">Index</p>
		<h1 class="page-hero__title">
			<?php
			if ( is_archive() ) {
				the_archive_title();
			} elseif ( is_search() ) {
				echo '検索結果';
			} else {
				bloginfo( 'name' );
			}
			?>
		</h1>
	</div>
</section>

<div class="entry">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'equip-card' ); ?>>
						<div class="equip-card__body">
							<p class="equip-card__cat"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></p>
							<h2 class="equip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="equip-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="equip-card__link" href="<?php the_permalink(); ?>">詳しく見る</a>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>表示できる記事がありません。</p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
