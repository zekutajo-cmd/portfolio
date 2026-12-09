<?php
/**
 * 404 テンプレート
 *
 * @package Soyotsuki
 */

get_header();
?>

<div class="container">
	<div class="notfound">
		<p class="notfound__code">404</p>
		<h1 style="font-size:1.4rem;">ページが見つかりませんでした</h1>
		<p>
			お探しのページは、移動または削除された可能性があります。<br>
			お手数ですが、トップページから再度お探しください。
		</p>
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a>
	</div>
</div>

<?php
get_footer();
