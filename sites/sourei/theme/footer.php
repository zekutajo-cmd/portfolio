<?php
/**
 * フッターテンプレート
 *
 * @package Sourei
 */
?>
</main>

<section class="cta-band">
	<div class="container cta-band__inner">
		<div>
			<h2 class="cta-band__title">加工のご相談・お見積りはお気軽にどうぞ</h2>
			<p class="cta-band__text">図面段階からのご相談、試作1個からのご依頼にも対応しています。</p>
		</div>
		<div class="cta-band__tel">
			<a class="num" href="tel:0530000000">053-000-0000</a>
			<div class="hours">受付時間　平日 8:00〜17:00</div>
		</div>
		<a class="btn btn--light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ</a>
	</div>
</section>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div>
				<div class="site-footer__name">蒼嶺精密工業株式会社</div>
				<p>
					〒432-0000　静岡県浜松市中央区青嶺町0-0-0<br>
					TEL：053-000-0000　／　FAX：053-000-0001
				</p>
				<p>CNC加工・精密金属部品の製造</p>
			</div>
			<div>
				<h3>Contents</h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
			<div>
				<h3>Business</h3>
				<ul>
					<li>5軸マシニング加工</li>
					<li>CNC旋盤・複合加工</li>
					<li>試作・小ロット生産</li>
					<li>量産部品の安定供給</li>
					<li>三次元測定による全数検査対応</li>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<span class="site-footer__disclaimer">※このサイトはポートフォリオ掲載用の架空サイトです。会社名・所在地・数値はすべて架空の設定です。</span>
			<span class="copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Sourei Precision Industry Co., Ltd.</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
