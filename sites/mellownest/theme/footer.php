<?php
/**
 * Footer template.
 *
 * @package MellowNest
 */
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div>
				<p class="site-footer__name">MELLOW NEST CAFE</p>
				<p class="site-footer__desc">
					倉敷の白壁の町並みから少し入った路地にある、<br>
					自家焙煎コーヒーと焼き菓子の小さなカフェです。<br>
					巣に帰るような、ほっとする時間をどうぞ。
				</p>
			</div>
			<div>
				<h3>MENU</h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => 'mellownest_fallback_menu',
					)
				);
				?>
			</div>
			<div>
				<h3>SHOP INFO</h3>
				<div class="site-footer__info">
					<p>〒710-0000<br>岡山県倉敷市中央0-0-0</p>
					<p>TEL 086-000-0000</p>
					<p>営業時間 9:00 – 18:00（L.O. 17:30）<br>定休日 火曜・第3水曜</p>
				</div>
			</div>
		</div>
		<div class="site-footer__bottom">
			<p class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> MELLOW NEST CAFE</p>
			<p class="site-footer__disclaimer">※このサイトはポートフォリオ掲載用の架空サイトです。店舗・商品・人物はすべて架空のものです。</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
