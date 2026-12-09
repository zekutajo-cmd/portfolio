<?php
/**
 * フロントページ（トップページ）テンプレート
 *
 * @package Kisumisha
 */

get_header();

$theme_uri = get_template_directory_uri();
?>

<main>

	<!-- ===== ヒーロー ===== -->
	<section class="hero">
		<div class="hero-bg">
			<img src="<?php echo esc_url( $theme_uri . '/assets/img/hero.jpg' ); ?>" alt="木の外壁と庭のある、木澄舎工務店の施工した平屋の家">
		</div>
		<div class="container hero-inner">
			<h1 class="hero-catch">木と、澄んだ<br>空気と、暮らす。</h1>
			<div class="hero-text">
				<p class="hero-lead">
					木澄舎工務店は、長野県松本市を拠点に、信州の木と職人の手仕事で家をつくる工務店です。
					設計から施工、アフターケアまでを自社で担い、家族の暮らしに長く寄り添う住まいをお届けします。
				</p>
				<div class="hero-actions">
					<a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">施工事例を見る</a>
					<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">無料相談・資料請求</a>
				</div>
			</div>
		</div>
	</section>

	<!-- ===== 私たちについて（ティザー） ===== -->
	<section class="section">
		<div class="container about-teaser">
			<figure>
				<img src="<?php echo esc_url( $theme_uri . '/assets/img/interior.jpg' ); ?>" alt="木の梁と土壁のあるリビング空間">
			</figure>
			<div>
				<div class="section-head">
					<span class="en">About Us</span>
					<h2>家は、建てて終わり<br>ではありません。</h2>
				</div>
				<p>
					私たちが大切にしているのは、引き渡しの日から始まる長いお付き合いです。
					地元・信州の気候を知り尽くした職人が、夏の湿気にも冬の寒さにも負けない、
					深呼吸したくなるような澄んだ空気の家をつくります。
				</p>
				<p>
					間取りの相談はもちろん、土地探しや資金計画の段階からご一緒します。
					「何から始めればいいか分からない」という方こそ、まずお気軽にご相談ください。
				</p>
				<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">私たちについて</a>
			</div>
		</div>
	</section>

	<!-- ===== 選ばれる理由 ===== -->
	<section class="section section--soft">
		<div class="container">
			<div class="section-head section-head--center">
				<span class="en">Why Kisumisha</span>
				<h2>木澄舎が選ばれる、3つの理由</h2>
			</div>
			<div class="strength-grid">
				<article class="strength-item">
					<span class="num">Reason 01</span>
					<h3>信州の木を使う</h3>
					<p>構造材には長野県産の杉・檜・唐松を積極的に採用。地元の山で育った木は、この土地の気候に合った強さとしなやかさを持っています。</p>
				</article>
				<article class="strength-item">
					<span class="num">Reason 02</span>
					<h3>設計士と直接話せる</h3>
					<p>営業担当を介さず、設計士と大工が直接お話を伺います。暮らしの細かな希望が、そのまま図面と現場に届く距離の近さが自慢です。</p>
				</article>
				<article class="strength-item">
					<span class="num">Reason 03</span>
					<h3>完成後も続く点検体制</h3>
					<p>お引き渡し後は半年・1年・2年・5年・10年の定期点検を実施。小さな不具合のうちに気づける、地元工務店ならではの体制です。</p>
				</article>
			</div>
		</div>
	</section>

	<!-- ===== 施工事例（最新の施工実績3件） ===== -->
	<section class="section">
		<div class="container">
			<div class="section-head section-head--center">
				<span class="en">Works</span>
				<h2>施工事例</h2>
			</div>

			<?php
			$works_query = new WP_Query(
				array(
					'post_type'      => 'works',
					'posts_per_page' => 3,
					'post_status'    => 'publish',
				)
			);
			?>

			<?php if ( $works_query->have_posts() ) : ?>
				<div class="works-grid">
					<?php
					while ( $works_query->have_posts() ) :
						$works_query->the_post();
						$terms = get_the_terms( get_the_ID(), 'works_cat' );
						?>
						<a class="work-card" href="<?php the_permalink(); ?>">
							<div class="thumb">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'kisumisha-card' ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( $theme_uri . '/assets/img/interior.jpg' ); ?>" alt="">
								<?php endif; ?>
							</div>
							<div class="body">
								<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
									<span class="cat"><?php echo esc_html( $terms[0]->name ); ?></span>
								<?php endif; ?>
								<h3><?php the_title(); ?></h3>
								<p class="meta"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40, '…' ) ); ?></p>
							</div>
						</a>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<!-- 施工実績が未登録の場合のサンプル表示 -->
				<div class="works-grid">
					<a class="work-card" href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">
						<div class="thumb"><img src="<?php echo esc_url( $theme_uri . '/assets/img/works-1.jpg' ); ?>" alt="夕景に佇む平屋の家"></div>
						<div class="body">
							<span class="cat">新築</span>
							<h3>風の通る平屋</h3>
							<p class="meta">松本市 ／ 木造平屋 ／ 延床 98.54㎡</p>
						</div>
					</a>
					<a class="work-card" href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">
						<div class="thumb"><img src="<?php echo esc_url( $theme_uri . '/assets/img/works-2.jpg' ); ?>" alt="リノベーションしたキッチンとダイニング"></div>
						<div class="body">
							<span class="cat">リノベーション</span>
							<h3>台所から生まれ変わる家</h3>
							<p class="meta">安曇野市 ／ 築32年戸建て ／ 延床 112.60㎡</p>
						</div>
					</a>
					<a class="work-card" href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">
						<div class="thumb"><img src="<?php echo esc_url( $theme_uri . '/assets/img/works-3.jpg' ); ?>" alt="中庭のある二世帯住宅"></div>
						<div class="body">
							<span class="cat">二世帯住宅</span>
							<h3>三世代が集う二世帯住宅</h3>
							<p class="meta">松本市 ／ 木造2階建て ／ 延床 148.20㎡</p>
						</div>
					</a>
				</div>
			<?php endif; ?>

			<div class="works-more">
				<a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'works' ) ); ?>">施工事例の一覧を見る</a>
			</div>
		</div>
	</section>

	<!-- ===== 家づくりの流れ（要約） ===== -->
	<section class="section section--green">
		<div class="container">
			<div class="section-head">
				<span class="en">Flow</span>
				<h2>家づくりの流れ</h2>
			</div>
			<ul class="flow-summary">
				<li>
					<span class="step-num">01</span>
					<h3>ご相談・ヒアリング</h3>
					<p>暮らしの希望やご予算、土地のことをゆっくり伺います。</p>
				</li>
				<li>
					<span class="step-num">02</span>
					<h3>プラン・お見積もり</h3>
					<p>間取りプランと資金計画をご提案。何度でも修正できます。</p>
				</li>
				<li>
					<span class="step-num">03</span>
					<h3>ご契約・着工</h3>
					<p>仕様を確定してご契約。地鎮祭ののち、着工します。</p>
				</li>
				<li>
					<span class="step-num">04</span>
					<h3>完成・お引き渡し</h3>
					<p>完成検査を経てお引き渡し。定期点検で長く見守ります。</p>
				</li>
			</ul>
			<div class="works-more">
				<a class="btn btn--light" href="<?php echo esc_url( home_url( '/flow/' ) ); ?>">流れを詳しく見る</a>
			</div>
		</div>
	</section>

	<!-- ===== CTA ===== -->
	<section class="section">
		<div class="container cta-band">
			<div class="section-head section-head--center">
				<span class="en">Contact</span>
				<h2>まずは、お話を聞かせてください</h2>
			</div>
			<p>家づくりの最初の一歩は、漠然とした相談からで大丈夫です。<br>お電話またはお問い合わせフォームから、お気軽にご連絡ください。</p>
			<a class="tel-big" href="tel:02630000000">0263-000-0000</a>
			<p class="tel-note">受付時間 9:00〜18:00（日曜・祝日を除く）</p>
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォームへ</a>
		</div>
	</section>

</main>

<?php
get_footer();
