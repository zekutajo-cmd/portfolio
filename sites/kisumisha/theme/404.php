<?php
/**
 * 404 テンプレート
 *
 * @package Kisumisha
 */

get_header();
?>

<main>
	<section class="page-hero">
		<div class="container">
			<span class="en">Not Found</span>
			<h1>ページが見つかりません</h1>
		</div>
	</section>

	<div class="page-body">
		<div class="container">
			<div class="error-404">
				<span class="code">404</span>
				<p>お探しのページは、移動または削除された可能性があります。<br>
				お手数ですが、トップページからお探しください。</p>
				<p style="margin-top: 28px;">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a>
				</p>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
