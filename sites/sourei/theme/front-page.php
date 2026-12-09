<?php
/**
 * フロントページ（TOP）テンプレート
 *
 * @package Sourei
 */

get_header();
?>

<!-- ============ HERO ============ -->
<section class="hero">
	<div class="container">
		<p class="hero__eyebrow">Precision Machining — Hamamatsu, Japan</p>
		<h1 class="hero__title">ミクロンの精度で、<br><span class="accent">ものづくり</span>の未来を削り出す。</h1>
		<p class="hero__lead">
			蒼嶺精密工業は、静岡県浜松市で創業35年を迎える金属部品メーカーです。
			5軸マシニングセンタとCNC複合加工機を駆使し、試作1個から量産まで、
			図面の意図を正確にかたちにする加工技術でお応えします。
		</p>
		<div class="hero__actions">
			<a class="btn btn--steel" href="<?php echo esc_url( home_url( '/business/' ) ); ?>">事業・技術紹介</a>
			<a class="btn btn--light" href="<?php echo esc_url( home_url( '/equipment/' ) ); ?>">設備紹介</a>
		</div>
	</div>

	<div class="hero__visual" aria-hidden="true">
		<svg viewBox="0 0 1200 190" preserveAspectRatio="none" role="img">
			<rect x="0" y="150" width="1200" height="40" fill="#0B1626"/>
			<g fill="#182A44">
				<rect x="40" y="70" width="220" height="82"/>
				<rect x="300" y="46" width="300" height="106"/>
				<rect x="640" y="86" width="180" height="66"/>
				<rect x="860" y="30" width="300" height="122"/>
			</g>
			<g fill="#477EAA" opacity="0.55">
				<rect x="70" y="88" width="26" height="14"/><rect x="112" y="88" width="26" height="14"/><rect x="154" y="88" width="26" height="14"/><rect x="196" y="88" width="26" height="14"/>
				<rect x="330" y="66" width="30" height="16"/><rect x="378" y="66" width="30" height="16"/><rect x="426" y="66" width="30" height="16"/><rect x="474" y="66" width="30" height="16"/><rect x="522" y="66" width="30" height="16"/>
				<rect x="330" y="98" width="30" height="16"/><rect x="378" y="98" width="30" height="16"/><rect x="426" y="98" width="30" height="16"/><rect x="474" y="98" width="30" height="16"/><rect x="522" y="98" width="30" height="16"/>
				<rect x="890" y="52" width="34" height="18"/><rect x="942" y="52" width="34" height="18"/><rect x="994" y="52" width="34" height="18"/><rect x="1046" y="52" width="34" height="18"/>
				<rect x="890" y="88" width="34" height="18"/><rect x="942" y="88" width="34" height="18"/><rect x="994" y="88" width="34" height="18"/><rect x="1046" y="88" width="34" height="18"/>
			</g>
			<g stroke="#477EAA" stroke-width="3" fill="none" opacity="0.8">
				<path d="M330 46 L450 10 L570 46"/>
				<path d="M890 30 L1010 0 L1130 30"/>
			</g>
			<rect x="0" y="150" width="1200" height="3" fill="#477EAA"/>
		</svg>
	</div>
</section>

<!-- ============ STATS ============ -->
<section class="stats" aria-label="会社の数字">
	<div class="container">
		<div class="stats__grid">
			<div class="stat reveal">
				<div class="stat__num">35<small>YEARS</small></div>
				<div class="stat__label">創業（1991年創業）</div>
			</div>
			<div class="stat reveal">
				<div class="stat__num">45<small>STAFF</small></div>
				<div class="stat__label">従業員数</div>
			</div>
			<div class="stat reveal">
				<div class="stat__num">38<small>MACHINES</small></div>
				<div class="stat__label">保有工作機械</div>
			</div>
			<div class="stat reveal">
				<div class="stat__num">±0.005<small>mm</small></div>
				<div class="stat__label">対応加工精度</div>
			</div>
		</div>
	</div>
</section>

<!-- ============ BUSINESS ============ -->
<section class="section">
	<div class="container">
		<div class="section-head reveal">
			<p class="section-head__eyebrow">Business</p>
			<h2 class="section-head__title">事業・技術紹介</h2>
			<p class="section-head__lead">切削加工を核に、難形状・難削材・短納期といった条件の厳しいご依頼にも対応します。対応ロットは試作1個から量産10,000個まで。</p>
		</div>
		<div class="grid-3">
			<article class="biz-card reveal">
				<p class="biz-card__num">TECH / 01</p>
				<h3 class="biz-card__title">5軸マシニング加工</h3>
				<p class="biz-card__text">同時5軸制御で複雑な三次元形状をワンチャック加工。段取り替えを減らし、位置精度と納期の両立を図ります。</p>
			</article>
			<article class="biz-card reveal">
				<p class="biz-card__num">TECH / 02</p>
				<h3 class="biz-card__title">CNC旋盤・複合加工</h3>
				<p class="biz-card__text">旋削とミーリングを1台で完結する複合加工機を配備。バーフィーダによる無人運転で量産部品の安定供給に対応します。</p>
			</article>
			<article class="biz-card reveal">
				<p class="biz-card__num">TECH / 03</p>
				<h3 class="biz-card__title">試作・小ロット対応</h3>
				<p class="biz-card__text">開発段階の試作品は1個から受注。図面段階での加工可否のご相談や、コストを抑える形状提案も行っています。</p>
			</article>
		</div>
		<p style="margin-top:36px;">
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/business/' ) ); ?>">事業・技術紹介を詳しく見る</a>
		</p>
	</div>
</section>

<!-- ============ EQUIPMENT ============ -->
<section class="section section--white">
	<div class="container">
		<div class="section-head reveal">
			<p class="section-head__eyebrow">Equipment</p>
			<h2 class="section-head__title">設備紹介</h2>
			<p class="section-head__lead">主要設備の一部をご紹介します。加工機38台、測定機・検査機器12台を保有しています。</p>
		</div>

		<?php
		$equipment_query = new WP_Query(
			array(
				'post_type'      => 'equipment',
				'posts_per_page' => 3,
				'orderby'        => 'date',
				'order'          => 'ASC',
			)
		);
		?>
		<?php if ( $equipment_query->have_posts() ) : ?>
			<div class="grid-3">
				<?php
				while ( $equipment_query->have_posts() ) :
					$equipment_query->the_post();
					get_template_part( 'template-parts/equipment-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<p style="margin-top:36px;">
				<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'equipment' ) ); ?>">設備一覧を見る</a>
			</p>
		<?php else : ?>
			<p>設備情報は準備中です。</p>
		<?php endif; ?>
	</div>
</section>

<!-- ============ QUALITY ============ -->
<section class="section section--navy">
	<div class="container">
		<div class="section-head reveal">
			<p class="section-head__eyebrow">Quality</p>
			<h2 class="section-head__title">品質管理への取り組み</h2>
			<p class="section-head__lead">
				三次元測定機による精密測定、工程内検査の徹底、ロットごとのトレーサビリティ管理。
				「測れる精度しか、保証しない」を合言葉に、数値の裏づけのある品質をお届けします。
			</p>
		</div>
		<div class="grid-3">
			<article class="biz-card reveal">
				<p class="biz-card__num">QC / 01</p>
				<h3 class="biz-card__title">三次元測定</h3>
				<p class="biz-card__text">温度管理された測定室で、ミクロン単位の寸法検証を実施。ご要望に応じて測定レポートを添付します。</p>
			</article>
			<article class="biz-card reveal">
				<p class="biz-card__num">QC / 02</p>
				<h3 class="biz-card__title">工程内検査</h3>
				<p class="biz-card__text">初品・中間・最終の3段階検査を標準化。不良を「作らない・流さない」工程づくりを進めています。</p>
			</article>
			<article class="biz-card reveal">
				<p class="biz-card__num">QC / 03</p>
				<h3 class="biz-card__title">トレーサビリティ</h3>
				<p class="biz-card__text">材料証明と加工・検査記録をロット単位で保管。納品後のお問い合わせにも迅速に追跡対応できます。</p>
			</article>
		</div>
		<p style="margin-top:36px;">
			<a class="btn btn--light" href="<?php echo esc_url( home_url( '/quality/' ) ); ?>">品質管理を詳しく見る</a>
		</p>
	</div>
</section>

<!-- ============ RECRUIT ============ -->
<section class="section">
	<div class="container">
		<div class="section-head reveal">
			<p class="section-head__eyebrow">Recruit</p>
			<h2 class="section-head__title">採用情報</h2>
			<p class="section-head__lead">
				経験者はもちろん、ものづくりに興味のある未経験の方も歓迎します。
				先輩社員によるOJTで、測定の基礎から5軸加工のプログラミングまで段階的に学べます。
			</p>
		</div>
		<a class="btn" href="<?php echo esc_url( home_url( '/recruit/' ) ); ?>">募集要項を見る</a>
	</div>
</section>

<?php
get_footer();
