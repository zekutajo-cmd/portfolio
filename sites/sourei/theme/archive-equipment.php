<?php
/**
 * 設備紹介（カスタム投稿タイプ equipment）アーカイブテンプレート
 *
 * @package Sourei
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<p class="page-hero__eyebrow">Equipment</p>
		<h1 class="page-hero__title">設備紹介</h1>
		<nav class="breadcrumbs" aria-label="パンくずリスト">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a>　＞　設備紹介
		</nav>
	</div>
</section>

<div class="entry">
	<div class="container">
		<div class="entry-content" style="max-width:none; margin-bottom:44px;">
			<p class="lead">
				5軸マシニングセンタから三次元測定機まで、主要設備<?php echo esc_html( wp_count_posts( 'equipment' )->publish ); ?>機種をご紹介します。
				保有台数の合計は工作機械38台・検査機器12台。各設備のスペックは詳細ページをご覧ください。
			</p>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/equipment-card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>設備情報は準備中です。</p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
