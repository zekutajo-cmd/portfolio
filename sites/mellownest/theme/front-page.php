<?php
/**
 * Front page template.
 *
 * Sections: Hero / Concept / Menu / Shop / News / Access
 *
 * @package MellowNest
 */

get_header();

$theme_uri = get_template_directory_uri();
?>

<section class="hero">
	<img src="<?php echo esc_url( $theme_uri . '/assets/img/hero-interior.jpg' ); ?>" alt="MELLOW NEST CAFEの店内。自家焙煎機と木のカウンター、レースのカーテンから差し込む午後の光">
	<div class="hero__panel">
		<div class="hero__box">
			<p class="hero__en">MELLOW NEST CAFE</p>
			<p class="hero__catch">巣に帰るような、<br>一杯と一切れを。</p>
			<p class="hero__est">― KURASHIKI ―</p>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head">
			<span class="section-head__en">CONCEPT</span>
			<h2 class="section-head__title">お店のこと</h2>
		</div>
		<p class="lead">
			「Nest」は、鳥の巣のこと。旅の途中でも、毎日の暮らしの中でも、<br>
			ふっと羽を休めたくなる場所でありたい――そんな思いで名づけました。<br>
			店内の小さな焙煎機で少しずつ焼くコーヒーと、毎朝焼き上げる素朴な焼き菓子。<br>
			倉敷の路地の奥で、静かな時間をご用意しています。
		</p>
		<div class="btn-row">
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/concept/' ) ); ?>">コンセプトを読む</a>
		</div>
	</div>
</section>

<section class="section section--light">
	<div class="container">
		<div class="split">
			<div class="split__img">
				<img src="<?php echo esc_url( $theme_uri . '/assets/img/coffee-cup.jpg' ); ?>" alt="木のテーブルに置かれたカフェラテと焙煎豆">
			</div>
			<div>
				<div class="section-head" style="text-align:left; margin-bottom:1.6rem;">
					<span class="section-head__en">MENU</span>
					<h2 class="section-head__title" style="padding-left:0;">自家焙煎コーヒー</h2>
				</div>
				<p>
					豆は店内の焙煎機で少量ずつ。看板の「巣ごもりブレンド」は、
					ナッツのような甘みとカカオの余韻が特徴です。
					一杯ごとにペーパードリップで丁寧に淹れ、焼き菓子との相性もご案内します。
				</p>
				<p><span class="stamp">本日のおすすめ</span></p>
				<p style="margin-top:1rem;">
					巣ごもりブレンド　¥550 ／ 季節のラテ「キャラメル・オータムラテ」　¥720
				</p>
				<div class="btn-row" style="text-align:left;">
					<a class="btn" href="<?php echo esc_url( home_url( '/menu/' ) ); ?>">メニューを見る</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head">
			<span class="section-head__en">BEANS &amp; BAKES</span>
			<h2 class="section-head__title">豆と焼き菓子</h2>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card__img">
					<img src="<?php echo esc_url( $theme_uri . '/assets/img/coffee-cup.jpg' ); ?>" alt="焙煎したてのコーヒー豆">
				</div>
				<div class="card__body">
					<h3 class="card__title">巣ごもりブレンド</h3>
					<p class="card__text">中深煎り。ブラジル×コロンビア。ナッツとカカオの甘みが広がる、当店の看板ブレンドです。200g ¥1,480</p>
				</div>
			</article>
			<article class="card">
				<div class="card__img">
					<img src="<?php echo esc_url( $theme_uri . '/assets/img/baked-goods.jpg' ); ?>" alt="ショーケースに並ぶ焼き菓子">
				</div>
				<div class="card__body">
					<h3 class="card__title">焼き菓子の巣箱ボックス</h3>
					<p class="card__text">スコーンやパウンドケーキなど、その日の焼き菓子を詰め合わせた贈り物にも人気のセット。6個入り ¥2,400</p>
				</div>
			</article>
			<article class="card">
				<div class="card__img">
					<img src="<?php echo esc_url( $theme_uri . '/assets/img/hero-interior.jpg' ); ?>" alt="白壁ブレンドのイメージ、明るい店内">
				</div>
				<div class="card__body">
					<h3 class="card__title">白壁ブレンド</h3>
					<p class="card__text">中煎り。エチオピア×グアテマラ。白壁の町並みのように明るく、柑橘と花の香りが立つ一杯。200g ¥1,580</p>
				</div>
			</article>
		</div>
		<div class="btn-row">
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">販売中の豆と焼き菓子</a>
		</div>
	</div>
</section>

<section class="section section--deep">
	<div class="container">
		<div class="section-head">
			<span class="section-head__en">NEWS</span>
			<h2 class="section-head__title">お知らせ・季節の便り</h2>
		</div>
		<?php
		$news_query = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'post_status'    => 'publish',
			)
		);
		if ( $news_query->have_posts() ) :
			?>
			<ul class="news-list">
				<?php
				while ( $news_query->have_posts() ) :
					$news_query->the_post();
					$categories = get_the_category();
					$cat_name   = $categories ? $categories[0]->name : 'お知らせ';
					?>
					<li>
						<a class="news-item" href="<?php the_permalink(); ?>">
							<span class="news-item__date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
							<span class="news-item__cat"><?php echo esc_html( $cat_name ); ?></span>
							<span class="news-item__title"><?php the_title(); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<div class="btn-row">
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ一覧へ</a>
			</div>
			<?php
			wp_reset_postdata();
		else :
			?>
			<p class="lead">お知らせはまだありません。</p>
		<?php endif; ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head">
			<span class="section-head__en">ACCESS</span>
			<h2 class="section-head__title">店舗情報</h2>
		</div>
		<table class="mn-info-table" style="max-width:820px; margin:0 auto;">
			<tr>
				<th>住所</th>
				<td>〒710-0000　岡山県倉敷市中央0-0-0（美観地区から徒歩5分）</td>
			</tr>
			<tr>
				<th>営業時間</th>
				<td>9:00 – 18:00（ラストオーダー 17:30）</td>
			</tr>
			<tr>
				<th>定休日</th>
				<td>火曜・第3水曜</td>
			</tr>
			<tr>
				<th>電話</th>
				<td>086-000-0000</td>
			</tr>
		</table>
		<div class="btn-row">
			<a class="btn" href="<?php echo esc_url( home_url( '/access/' ) ); ?>">詳しい店舗情報</a>
		</div>
	</div>
</section>

<?php
get_footer();
