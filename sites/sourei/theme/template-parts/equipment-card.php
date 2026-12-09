<?php
/**
 * 設備カード（アーカイブ・TOP共通パーツ）
 *
 * @package Sourei
 */
?>
<article <?php post_class( 'equip-card reveal' ); ?>>
	<a class="equip-card__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'sourei-equipment' ); ?>
		<?php else : ?>
			<svg viewBox="0 0 200 110" role="img" aria-label="工作機械のイラスト">
				<rect x="30" y="18" width="140" height="66" fill="none" stroke="#BAC4CE" stroke-width="3"/>
				<rect x="48" y="34" width="52" height="34" fill="none" stroke="#477EAA" stroke-width="3"/>
				<line x1="126" y1="30" x2="126" y2="72" stroke="#BAC4CE" stroke-width="3"/>
				<line x1="112" y1="72" x2="140" y2="72" stroke="#BAC4CE" stroke-width="3"/>
				<rect x="18" y="84" width="164" height="8" fill="#477EAA"/>
				<circle cx="152" cy="40" r="5" fill="#477EAA"/>
			</svg>
		<?php endif; ?>
	</a>
	<div class="equip-card__body">
		<p class="equip-card__cat">Equipment</p>
		<h3 class="equip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="equip-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="equip-card__link" href="<?php the_permalink(); ?>">SPECを見る</a>
	</div>
</article>
