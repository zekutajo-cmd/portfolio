<?php
/**
 * 404 template.
 *
 * @package MellowNest
 */

get_header();
?>

<div class="container">
	<div class="error-404">
		<p class="error-404__code">404</p>
		<h1 style="letter-spacing:0.16em;">ページが見つかりませんでした</h1>
		<p>
			お探しのページは、巣の奥に紛れてしまったようです。<br>
			お手数ですが、トップページからもう一度お探しください。
		</p>
		<div class="btn-row">
			<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a>
		</div>
	</div>
</div>

<?php
get_footer();
