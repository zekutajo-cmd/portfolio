<?php
/**
 * 404テンプレート
 *
 * @package Sourei
 */

get_header();
?>

<div class="entry">
	<div class="container">
		<div class="error-404">
			<div class="code">404</div>
			<h1 style="font-size:24px; margin:16px 0 12px;">ページが見つかりませんでした</h1>
			<p style="color:var(--ink-soft);">
				お探しのページは移動または削除された可能性があります。<br>
				お手数ですが、トップページからお探しください。
			</p>
			<p style="margin-top:28px;">
				<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a>
			</p>
		</div>
	</div>
</div>

<?php
get_footer();
