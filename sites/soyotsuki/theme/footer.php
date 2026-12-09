<?php
/**
 * フッターテンプレート
 *
 * @package Soyotsuki
 */
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<p class="footer-clinic-name">そよつき歯科クリニック</p>
				<p class="footer-info">
					〒350-0000<br>
					埼玉県川越市そよ風町0-0-0 そよつきビル1F<br>
					TEL：<a href="tel:0490000000">049-000-0000</a><br>
					川越駅東口より徒歩6分／提携駐車場あり
				</p>
			</div>

			<nav class="footer-nav" aria-label="フッターメニュー">
				<h4>メニュー</h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>

			<div class="footer-hours">
				<h4 style="font-size:0.95rem; margin-bottom:14px;">診療時間</h4>
				<table>
					<tr><th>月〜金</th><td>9:30〜13:00 / 14:30〜19:00</td></tr>
					<tr><th>土</th><td>9:30〜13:00 / 14:30〜17:00</td></tr>
					<tr><th>休診日</th><td>木曜・日曜・祝日</td></tr>
				</table>
				<p style="font-size:0.8rem; color:var(--color-text-light); margin-top:10px;">※受付は診療終了の30分前までです。</p>
			</div>
		</div>

		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> Soyotsuki Dental Clinic.</p>
			<p class="footer-disclaimer">※このサイトはポートフォリオ掲載用の架空サイトです。実在の医療機関ではありません。</p>
		</div>
	</div>
</footer>

<div class="fixed-cta">
	<a class="tel-link" href="tel:0490000000">電話で予約</a>
	<a href="<?php echo esc_url( home_url( '/access/' ) ); ?>">Web予約・アクセス</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
