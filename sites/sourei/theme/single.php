<?php
/**
 * 投稿シングルテンプレート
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
			<p class="page-hero__eyebrow">News</p>
			<h1 class="page-hero__title"><?php the_title(); ?></h1>
			<nav class="breadcrumbs" aria-label="パンくずリスト">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>　＞　<?php echo esc_html( get_the_date( 'Y年n月j日' ) ); ?>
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

			<nav class="post-nav" aria-label="前後の記事">
				<span><?php previous_post_link( '%link', '← 前の記事' ); ?></span>
				<span><?php next_post_link( '%link', '次の記事 →' ); ?></span>
			</nav>
		</div>
	</div>
	<?php
endwhile;

get_footer();
