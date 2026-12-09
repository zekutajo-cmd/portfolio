<?php
/**
 * フッターテンプレート
 *
 * @package Kisumisha
 */
?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-inner">
			<div class="footer-info">
				<p class="footer-logo">木澄舎工務店</p>
				<p>〒390-0000<br>
				長野県松本市中央0丁目0番0号<br>
				TEL：0263-000-0000（受付 9:00〜18:00／日曜・祝日除く）<br>
				事業内容：注文住宅の設計・施工、住宅リノベーション</p>
			</div>

			<nav class="footer-nav" aria-label="フッターメニュー">
				<h4>メニュー</h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => 'kisumisha_footer_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="footer-side">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<h4>家づくりのご相談</h4>
					<p>土地探しの段階からでもご相談いただけます。松本市を中心に、安曇野市・塩尻市など長野県中信地域に対応しています。</p>
					<p><a class="btn btn--light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせはこちら</a></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="footer-bottom">
			<p class="footer-note">※このサイトはポートフォリオ掲載用の架空サイトです。登場する会社・人物・事例はすべて架空のものです。</p>
			<p class="copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> 木澄舎工務店（Kisumisha Koumuten）</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
