<?php
/**
 * 投稿詳細テンプレート（お知らせ詳細）
 *
 * @package Soyotsuki
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

<section class="page-header">
	<div class="container">
		<span class="page-header__en">NEWS</span>
		<h1><?php the_title(); ?></h1>
		<p class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a> ＞ <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ</a> ＞ <?php the_title(); ?></p>
	</div>
</section>

<div class="entry-content">
	<div class="container">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-body' ); ?>>
			<div class="post-meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y年n月j日' ) ); ?></time>
				<span class="news-cat"><?php echo soyotsuki_get_primary_category(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</div>

			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'post-thumbnail', array( 'style' => 'border-radius:18px; margin-bottom:32px;' ) );
			}
			the_content();
			?>
		</article>

		<nav class="post-nav" aria-label="前後の記事">
			<span><?php previous_post_link( '%link', '← 前のお知らせ' ); ?></span>
			<span><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">一覧へ戻る</a></span>
			<span><?php next_post_link( '%link', '次のお知らせ →' ); ?></span>
		</nav>
	</div>
</div>

	<?php
endwhile;

get_footer();
