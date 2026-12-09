<?php
/**
 * フロントページ（トップページ）テンプレート
 *
 * @package Soyotsuki
 */

get_header();
?>

<!-- ヒーロー -->
<section class="hero">
	<div class="container hero__inner">
		<div>
			<h1 class="hero__catch">
				歯医者さんが、<br>
				<span class="accent">ちょっと楽しみ</span>になる場所へ。
			</h1>
			<p class="hero__lead">
				そよつき歯科クリニックは、埼玉県川越市の歯科医院です。<br>
				お子さまからご年配の方まで、ご家族みなさまが通いやすい、
				やさしい診療を心がけています。治療の前にはしっかりとご説明し、
				ご納得いただいてから進めます。
			</p>
			<div class="btn-row">
				<a class="btn" href="<?php echo esc_url( home_url( '/access/' ) ); ?>">ご予約・アクセス</a>
				<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/first/' ) ); ?>">初めての方へ</a>
			</div>
			<div class="hero__badges">
				<span class="badge">土曜診療あり</span>
				<span class="badge">キッズスペース完備</span>
				<span class="badge">バリアフリー対応</span>
			</div>
		</div>
		<div class="hero__art" aria-hidden="true">
			<svg viewBox="0 0 480 400" fill="none" role="img" aria-label="歯と笑顔のイラスト">
				<circle cx="240" cy="195" r="168" fill="#FFFFFF" opacity="0.65"/>
				<circle cx="88" cy="70" r="26" fill="#83C5B7" opacity="0.35"/>
				<circle cx="408" cy="96" r="18" fill="#78A9C4" opacity="0.35"/>
				<circle cx="392" cy="316" r="30" fill="#83C5B7" opacity="0.25"/>
				<!-- 歯 -->
				<path d="M240 118c-14.5-12.5-30.5-17-45.7-13.8-25.7 5.4-40.3 25.2-37 50.2 2.6 19.8 11.2 35.7 17.2 53.5 5.3 15.9 7.9 33.7 11.2 50.8 2.1 12.5 6.6 30.4 19.8 30.4 15.2 0 13.2-23.8 17.2-35.7 2-6.6 5.3-13.9 17.2-13.9s15.2 7.3 17.2 13.9c4 11.9 2 35.7 17.2 35.7 13.2 0 17.7-17.9 19.8-30.4 3.3-17.1 5.9-34.9 11.2-50.8 6-17.8 14.6-33.7 17.2-53.5 3.3-25-11.3-44.8-37-50.2-15.2-3.2-31.2 1.3-45.7 13.8z" fill="#FFFFFF" stroke="#83C5B7" stroke-width="5"/>
				<!-- 笑顔 -->
				<circle cx="212" cy="180" r="7" fill="#455A64"/>
				<circle cx="268" cy="180" r="7" fill="#455A64"/>
				<path d="M218 208c6 8 13.5 12 22 12s16-4 22-12" stroke="#455A64" stroke-width="5" stroke-linecap="round"/>
				<!-- ほっぺ -->
				<circle cx="186" cy="202" r="10" fill="#78A9C4" opacity="0.35"/>
				<circle cx="294" cy="202" r="10" fill="#78A9C4" opacity="0.35"/>
				<!-- キラキラ -->
				<path d="M112 160l3.5 9 9 3.5-9 3.5-3.5 9-3.5-9-9-3.5 9-3.5z" fill="#78A9C4"/>
				<path d="M356 180l2.8 7.2 7.2 2.8-7.2 2.8-2.8 7.2-2.8-7.2-7.2-2.8 7.2-2.8z" fill="#83C5B7"/>
				<path d="M330 74l2.2 5.8 5.8 2.2-5.8 2.2-2.2 5.8-2.2-5.8-5.8-2.2 5.8-2.2z" fill="#83C5B7" opacity="0.7"/>
			</svg>
		</div>
	</div>
</section>

<!-- 当院の特徴 -->
<section class="section">
	<div class="container">
		<div class="section-title">
			<span class="section-title__en">FEATURES</span>
			<h2>そよつき歯科の3つの約束</h2>
			<p>「痛い」「怖い」「何をされるか分からない」——そんな歯科医院のイメージを変えたいと考えています。</p>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7.5-4.6-9.7-9C.7 8.9 2.6 5 6.1 5c2 0 3.4 1.1 4.2 2.3h3.4C14.5 6.1 15.9 5 17.9 5c3.5 0 5.4 3.9 3.8 7-2.2 4.4-9.7 9-9.7 9z" fill="#83C5B7" transform="scale(0.92) translate(1 0)"/></svg>
				</div>
				<h3>痛みに配慮した治療</h3>
				<p>麻酔の前には表面麻酔を使い、注射の際の刺激を和らげる工夫をしています。痛みが心配な方は、遠慮なくお声がけください。</p>
			</article>
			<article class="card">
				<div class="card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none"><path d="M4 5h16a1 1 0 011 1v9a1 1 0 01-1 1H9l-5 4V6a1 1 0 011-1z" fill="#78A9C4"/></svg>
				</div>
				<h3>説明を大切にします</h3>
				<p>お口の状態と治療の選択肢を、鏡やイラストを使って分かりやすくご説明します。疑問があれば、いつでもご質問ください。</p>
			</article>
			<article class="card">
				<div class="card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none"><path d="M12 3l2.2 4.9 5.3.6-3.9 3.6 1 5.2L12 14.7l-4.6 2.6 1-5.2-3.9-3.6 5.3-.6L12 3z" fill="#83C5B7"/></svg>
				</div>
				<h3>予防中心の診療</h3>
				<p>むし歯や歯周病は、定期的なケアで発症や進行を抑えやすくなります。定期検診とクリーニングで、ご家族のお口の健康をサポートします。</p>
			</article>
		</div>
	</div>
</section>

<!-- 診療案内 -->
<section class="section section--mint">
	<div class="container">
		<div class="section-title">
			<span class="section-title__en">MEDICAL</span>
			<h2>診療案内</h2>
			<p>一般歯科から小児歯科、予防歯科まで。お口のお悩みはお気軽にご相談ください。</p>
		</div>
		<div class="menu-grid">
			<a class="menu-card" href="<?php echo esc_url( home_url( '/medical/' ) ); ?>">
				<h3><span class="dot"></span>一般歯科</h3>
				<p>むし歯の治療や、歯の痛み・しみる症状などに対応します。</p>
			</a>
			<a class="menu-card" href="<?php echo esc_url( home_url( '/medical/' ) ); ?>">
				<h3><span class="dot"></span>小児歯科</h3>
				<p>お子さまのペースに合わせた、無理のない診療を心がけています。</p>
			</a>
			<a class="menu-card" href="<?php echo esc_url( home_url( '/medical/' ) ); ?>">
				<h3><span class="dot"></span>予防歯科</h3>
				<p>定期検診、歯石除去、フッ素塗布などでお口の健康を守ります。</p>
			</a>
			<a class="menu-card" href="<?php echo esc_url( home_url( '/medical/' ) ); ?>">
				<h3><span class="dot"></span>歯周病治療</h3>
				<p>歯ぐきの腫れや出血が気になる方の検査とケアを行います。</p>
			</a>
			<a class="menu-card" href="<?php echo esc_url( home_url( '/medical/' ) ); ?>">
				<h3><span class="dot"></span>入れ歯・審美</h3>
				<p>入れ歯の作製・調整や、見た目に関するご相談も承ります。</p>
			</a>
			<a class="menu-card" href="<?php echo esc_url( home_url( '/medical/' ) ); ?>">
				<h3><span class="dot"></span>口腔外科・その他</h3>
				<p>親知らずのご相談や、口内炎などのお悩みに対応します。</p>
			</a>
		</div>
	</div>
</section>

<!-- お知らせ -->
<section class="section">
	<div class="container">
		<div class="section-title">
			<span class="section-title__en">NEWS</span>
			<h2>お知らせ</h2>
		</div>
		<?php
		$soyotsuki_news = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 4,
				'post_status'    => 'publish',
			)
		);
		if ( $soyotsuki_news->have_posts() ) :
			?>
			<ul class="news-list">
				<?php
				while ( $soyotsuki_news->have_posts() ) :
					$soyotsuki_news->the_post();
					?>
					<li>
						<a href="<?php the_permalink(); ?>">
							<span class="news-date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
							<span class="news-cat"><?php echo soyotsuki_get_primary_category(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 関数内で esc_html 済み ?></span>
							<span class="news-title"><?php the_title(); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<div class="news-more">
				<a class="btn btn--blue" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ一覧へ</a>
			</div>
			<?php
			wp_reset_postdata();
		else :
			?>
			<p style="text-align:center;">現在お知らせはありません。</p>
		<?php endif; ?>
	</div>
</section>

<!-- 初めての方へ バナー -->
<section class="section section--cream" style="padding-top:0; background:transparent;">
	<div class="container">
		<div class="cta-band" style="background:var(--color-mint); color:var(--color-text);">
			<span class="section-title__en" style="color:var(--color-mint-deep);">FIRST VISIT</span>
			<h2 style="color:var(--color-text);">初めての方へ</h2>
			<p>ご予約の流れや、初診時にご用意いただくものをまとめました。<br>保険証と、服用中のお薬がある方はお薬手帳をお持ちください。</p>
			<a class="btn" href="<?php echo esc_url( home_url( '/first/' ) ); ?>">初診の流れを見る</a>
		</div>
	</div>
</section>

<!-- 診療時間・アクセス概要 -->
<section class="section" style="padding-top:0;">
	<div class="container">
		<div class="section-title">
			<span class="section-title__en">ACCESS</span>
			<h2>診療時間・アクセス</h2>
		</div>
		<table class="info-table hours-table" style="max-width:760px; margin:0 auto;">
			<tr>
				<th>診療時間</th><th>月</th><th>火</th><th>水</th><th>木</th><th>金</th><th>土</th><th>日・祝</th>
			</tr>
			<tr>
				<td>9:30〜13:00</td><td>●</td><td>●</td><td>●</td><td>休</td><td>●</td><td>●</td><td>休</td>
			</tr>
			<tr>
				<td>14:30〜19:00</td><td>●</td><td>●</td><td>●</td><td>休</td><td>●</td><td>△</td><td>休</td>
			</tr>
		</table>
		<p style="text-align:center; font-size:0.88rem; color:var(--color-text-light); margin-top:14px;">
			△ 土曜午後は17:00まで　／　休診日：木曜・日曜・祝日<br>
			〒350-0000 埼玉県川越市そよ風町0-0-0 そよつきビル1F（川越駅東口より徒歩6分）
		</p>
		<div class="news-more">
			<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/access/' ) ); ?>">詳しいアクセス情報</a>
		</div>
	</div>
</section>

<!-- CTA -->
<section class="section" style="padding-top:0;">
	<div class="container">
		<div class="cta-band">
			<h2>お口のことでお困りのときは</h2>
			<p>まずはお電話でお気軽にご相談ください。症状をお聞きし、来院のご案内をいたします。</p>
			<span class="cta-band__tel">049-000-0000</span>
			<a class="btn" href="<?php echo esc_url( home_url( '/access/' ) ); ?>">ご予約について</a>
		</div>
	</div>
</section>

<?php
get_footer();
