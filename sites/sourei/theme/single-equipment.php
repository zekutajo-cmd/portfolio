<?php
/**
 * 設備紹介シングルテンプレート
 * 本文にはスペック表（.spec-table）を含む想定。
 *
 * @package Sourei
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero">
		<div class="container">
			<p class="page-hero__eyebrow">Equipment</p>
			<h1 class="page-hero__title"><?php the_title(); ?></h1>
			<nav class="breadcrumbs" aria-label="パンくずリスト">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>　＞　
				<a href="<?php echo esc_url( get_post_type_archive_link( 'equipment' ) ); ?>">設備紹介</a>　＞　<?php the_title(); ?>
			</nav>
		</div>
	</section>

	<div class="entry">
		<div class="container">
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:40px;"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<p style="margin-top:48px;">
				<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'equipment' ) ); ?>">設備一覧へ戻る</a>
			</p>
		</div>
	</div>
	<?php
endwhile;

get_footer();
