<?php
/**
 * Archive template (news list / category / date archives).
 *
 * @package MellowNest
 */

get_header();
?>

<div class="page-hero">
	<div class="container">
		<span class="page-hero__en">NEWS</span>
		<h1 class="page-hero__title">
			<?php
			if ( is_home() ) {
				echo 'お知らせ・季節の便り';
			} else {
				the_archive_title();
			}
			?>
		</h1>
		<?php the_archive_description( '<p class="lead" style="margin-top:1rem;">', '</p>' ); ?>
	</div>
</div>

<div class="container">
	<div class="entry-wrap">
		<?php if ( have_posts() ) : ?>
			<ul class="news-list">
				<?php
				while ( have_posts() ) :
					the_post();
					$categories = get_the_category();
					$cat_name   = $categories ? $categories[0]->name : 'お知らせ';
					?>
					<li>
						<a class="news-item" href="<?php the_permalink(); ?>">
							<span class="news-item__date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
							<span class="news-item__cat"><?php echo esc_html( $cat_name ); ?></span>
							<span class="news-item__title"><?php the_title(); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>

			<div class="pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => '←',
						'next_text' => '→',
					)
				);
				?>
			</div>
		<?php else : ?>
			<p class="lead">記事はまだありません。</p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
