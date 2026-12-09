<?php
/**
 * Single post template (news / seasonal letters).
 *
 * @package MellowNest
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	$categories = get_the_category();
	?>
	<div class="page-hero">
		<div class="container">
			<span class="page-hero__en">NEWS</span>
			<h1 class="page-hero__title"><?php the_title(); ?></h1>
		</div>
	</div>

	<div class="container">
		<article class="entry-wrap" <?php post_class(); ?>>
			<div class="entry-meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
				<?php if ( $categories ) : ?>
					<span class="news-item__cat"><?php echo esc_html( $categories[0]->name ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumb">
					<?php the_post_thumbnail( 'mellownest-hero' ); ?>
				</figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<nav class="post-nav" aria-label="前後の記事">
				<span><?php previous_post_link( '%link', '← 前のお知らせ' ); ?></span>
				<span><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ一覧</a></span>
				<span><?php next_post_link( '%link', '次のお知らせ →' ); ?></span>
			</nav>
		</article>
	</div>
<?php endwhile; ?>

<?php
get_footer();
