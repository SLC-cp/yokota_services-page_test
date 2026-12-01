<?php require_once( dirname(__FILE__) . '/blog/wp-load.php' ); ?><!-- WPを読み込むPHP -->
<!DOCTYPE HTML>
<html xml:lang="ja" lang="ja">

<head>
	<?php include_once("./common/inc/analyticstracking.php"); ?>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	<meta name="description" content="市原市ちはら台の歯科医院 よこた歯科・矯正歯科クリニックはビバホームちはら台の敷地内にある歯科医院です。土日も診療していますので市原市で歯科医院をお探しの方はお気軽にお越しください。" />
	<meta name="Keywords" content="よこた歯科・矯正歯科,市原,ちはら台" />
	<meta name="thumbnail" content="https://www.yokotadc.com/thumbnail.jpg" />
	<!--
    <PageMap>
    <DataObject type="thumbnail">
        <Attribute name="src" value="https://www.yokotadc.com/thumbnail.jpg"/>
        <Attribute name="width" value="512"/>
        <Attribute name="height" value="512"/>
    </DataObject>
    </PageMap>
    -->
	<title>千葉県市原市ちはら台の歯医者 よこた歯科・矯正歯科クリニック</title>
	<link rel="icon" href="./favicon.ico">
	<link rel="apple-touch-icon" href="./apple-touch-icon.png" sizes="180x180">
	<link rel="stylesheet" href="./common/css/reset.css?202009" type="text/css" media="screen">
	<link rel="stylesheet" href="./common/css/base_20241004.css?202202" type="text/css" media="screen">
	<link rel="stylesheet" href="./common/css/jquery.bxslider.min.css" type="text/css" media="screen">
	<link rel="stylesheet" href="./style.css?2022" type="text/css" media="screen">
	<link href="https://fonts.googleapis.com/earlyaccess/notosansjapanese.css" rel="stylesheet" />
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
</head>

<body>
	<div id="all">
		<header id="gheader">
			<div class="inner">
				<div class="ttlbox mb10">
					<h1>千葉県市原市ちはら台の歯医者 よこた歯科・矯正歯科クリニック</h1>
					<!--<p>pテキストは準備中です。</p>-->
				</div>

				<?php include('./common/inc/header.inc'); ?>
			</div>
		</header>

		<main id="wrapper">
			<div id="main_visual">
				<ul id="top_slider">
					<li class="slide01 lazyload"></li>
					<li class="slide02 lazyload"></li>
					<li class="slide03 lazyload"></li>
					<li class="slide04 lazyload"></li>
				</ul>

				<div class="inner">
					<div id="main_catch">
						<p class="catch"><img class="lazyload tabSp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/mv_catch01.png" width="106" height="404" alt="患者さんに寄り添う歯科医療を目指します"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/mv_catch01_sp.png?0333" width="356" height="78" alt="患者さんに寄り添う歯科医療を目指します"></p>
					</div>
				</div>
			</div><!-- /main_visual -->

			<section id="sec01" class="lazyload">
				<div class="inner">

					<div class="cont">
						<div class="flexbox between">
							<div class="col">
								<h2 class="ttl_type02"><span class="lazyload">お知らせ・<br class="tabSp-none">新着情報</span></h2>
							</div>
							<div class="col">
								<div class="whatsnew">
									<dl>
										<?php include_once("./whatsnew/whatsnew.php"); ?>
									</dl>
								</div>
							</div>
						</div>
					</div>

				</div>
			</section><!-- /sec01 -->
			
			<section id="sec05" class="lazyload pcTab-none">
				<div class="inner">

					<div class="cont">
						<div class=" sns_link_box">

							<div class="blog_wrap mb40">
								<h2 class="ttl_type03 blog_ttl"><span class="lazyload">BLOG</span></h2>
								<div class="blog lazyload">
									<!-- ↓ワードプレス新着記事(10件表示) -->
									<?php
									$posts = get_posts("numberposts=10&category=&orderby=post_date&offset=0");
									foreach ($posts as $post):
									setup_postdata($post);
									?>
									<dl>
										<dt><span class="date"><?php the_time('Y/m/d') ?></span><span class="ttl"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></span></dt>
										<dd><?php echo custom_excerpt(); ?></dd>
									</dl>
									<?php endforeach; ?>
									<!-- ↑ワードプレス新着記事(10件表示) -->
								</div>
							</div>

							<div class="">
								<a href="/blog"><img src="./img/blog_bnr.png" alt="ブログはこちら"></a>
							</div>
						</div>
					</div>

				</div>
			</section><!-- /sec05 -->

			<section id="sec02">
				<div class="inner">

					<div class="ttlbox mb40 lazyload">
						<h2 class="mb10"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl01.png" width="163" height="28" alt="当院の特徴"></h2>
						<p>クリックすると詳しい内容が<br class="pcTab-none">ご覧いただけます。</p>
					</div>

					<div class="cont">
						<div class="flexbox">
							<div class="col">
								<a class="yellow" href="./clinic/#sec05_01">
									<h3 class="ttl_type04 mb10 lazyload"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl02.png" width="111" height="42" alt="女性の矯正歯科医"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl02_sp.png" width="179" height="21" alt="女性の矯正歯科医"></h3>
									<p>矯正治療は<br class="tabSp-none">女性の歯科医師が<br class="tabSp-none">担当します。</p>
								</a>
							</div>
							<div class="col"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic01.png?2" width="136" height="155" alt="女性の矯正歯科医の写真"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic01_sp.png" width="480" height="300" alt="女性の矯正歯科医の写真"></div>

							<div class="col">
								<a class="green" href="./clinic/#sec05_02">
									<h3 class="ttl_type05 mb10 lazyload"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl03.png" width="113" height="43" alt="正確で安全な治療"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl03_sp.png" width="181" height="22" alt="正確で安全な治療"></h3>
									<p>CTや拡大鏡など<br class="tabSp-none">最新の機器を用いて<br class="tabSp-none">精度が高く安全な<br class="tabSp-none">治療を行います。</p>
								</a>
							</div>
							<div class="col"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic02.png?2" width="136" height="155" alt="正確で安全な治療の写真"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic02_sp.png" width="480" height="300" alt="正確で安全な治療の写真"></div>

							<div class="col">
								<a class="yellow" href="./clinic/#sec05_03">
									<h3 class="ttl_type04 mb10 lazyload"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl04.png" width="113" height="42" alt="個室診療室完備"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl04_sp.png" width="157" height="21" alt="個室診療室完備"></h3>
									<p>プライバシーに<br class="tabSp-none">配慮してリラックス<br class="tabSp-none">できる医院です。</p>
								</a>
							</div>
							<div class="col"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic03.png" width="136" height="155" alt="個室診療室完備の写真"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic03_sp.png" width="480" height="300" alt="個室診療室完備の写真"></div>

							<div class="col">
								<a class="green" href="./clinic/#sec05_04">
									<h3 class="ttl_type05 mb10 lazyload"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl05.png" width="113" height="21" alt="土日も診療"></h3>
									<p>お忙しい方でも<br class="tabSp-none">ご安心ください。</p>
								</a>
							</div>
							<div class="col"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic04.png" width="136" height="155" alt="土日も診療の写真"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic04_sp.png" width="480" height="300" alt="土日も診療の写真"></div>

							<div class="col">
								<a class="yellow" href="./clinic/#sec05_05">
									<h3 class="ttl_type04 mb10 lazyload"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl06.png" width="124" height="42" alt="バリアフリー設計"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_ttl06_sp.png" width="168" height="21" alt="バリアフリー設計"></h3>
									<p>すべての方が<br class="tabSp-none">通いやすく<br class="tabSp-none">段差のない<br class="tabSp-none">バリアフリーです。</p>
								</a>
							</div>
							<div class="col"><img class="lazyload sp-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic05.png" width="136" height="155" alt="バリアフリー設計の写真"><img class="lazyload pcTab-none" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec02_pic05_sp.png" width="480" height="300" alt="バリアフリー設計の写真"></div>
						</div>
					</div>

				</div>
			</section><!-- /sec02 -->

			<section id="sec03" class="lazyload">
				<div class="inner">

					<div class="cont mb40">
						<div class="flexbox between">
							<div class="col">
								<h2 class="ttl_type03"><span class="lazyload">院長の紹介</span></h2>
							</div>
							<div class="col">
								<a class="bnr_doctor" href="./clinic/#sec02_01">
									<p class="lazyload"><span><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec03_txt01.png" width="437" height="66" alt="院長 横田 哲史 詳しくはこちら"></span></p>
								</a>
							</div>
						</div>
					</div>

					<div class="cont mb40">
						<div class="flexbox center">
							<div class="col"><a href="./clinic/#sec07_02"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/bnr_sterilization.png" width="384" height="143" alt="当院は滅菌に力を入れて、院内感染予防の徹底を図っています。"></a></div>
							<div class="col"><a href="./clinic/#sec07_01"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/bnr_anesthesia.png" width="384" height="143" alt="なるべく痛くない・削らない治療を心がけています。"></a></div>
						</div>
					</div>
					<div class="cont">
						<div class="center">
							<div class="col sp-none"><a href="https://line.me/R/ti/p/@764kzdox" target="_blank"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./common/img/line_bnr.png" width="" height="" alt="LINEバナー"></a></div>
							<div class="col pc-none tab-none bnr_line"><a href="https://line.me/R/ti/p/@764kzdox" target="_blank"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./common/img/line_bnr_sp.png" width="" height="" alt="LINEバナー"></a></div>
						</div>
					</div>

				</div>
			</section><!-- /sec03 -->

			<section id="sec04">
				<div class="inner">

					<h2>矯正のお悩みはよこた歯科・矯正歯科クリニックで相談してみよう！</h2>
					<div class="cont mb40">
						<div class="flexbox between">
							<div class="col"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec04_pic01.png" width="480" height="680" alt="漫画01"></div>
							<div class="col"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/sec04_pic02.png" width="480" height="680" alt="漫画02"></div>
						</div>
					</div>

					<div class="cont">
						<div class="flexbox center">
							<div class="col"><a href="./invisalign/"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/bnr_invisalign.png" width="384" height="148" alt="透明で目立たず快適なマウスピース矯正 invisalign 詳しくはこちら"></a></div>
							<div class="col"><a href="./comfort/"><img class="lazyload" src="data:image/gif;base64,R0lGODlhAQABAGAAACH5BAEKAP8ALAAAAAABAAEAAAgEAP8FBAA7" data-src="./img/bnr_comfort.png" width="384" height="148" alt="よく噛み締めてやさしいつけ心地 comfort 詳しくはこちら"></a></div>
						</div>
					</div>

				</div>
			</section><!-- /sec04 -->

			<section id="sec05" class="lazyload sp-none">
				<div class="inner">

					<div class="cont">
						<div class=" sns_link_box">

							<div class="blog_wrap mb30">
								<h2 class="ttl_type03 blog_ttl"><span class="lazyload">BLOG</span></h2>
								<div class="blog lazyload">
									<!-- ↓ワードプレス新着記事(10件表示) -->
									<?php
									$posts = get_posts("numberposts=10&category=&orderby=post_date&offset=0");
									foreach ($posts as $post):
									setup_postdata($post);
									?>
									<dl>
										<dt><span class="date"><?php the_time('Y/m/d') ?></span><span class="ttl"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></span></dt>
										<dd><?php echo custom_excerpt(); ?></dd>
									</dl>
									<?php endforeach; ?>
									<!-- ↑ワードプレス新着記事(10件表示) -->
								</div>
							</div>

							<div class="">
								<a href="/blog"><img src="./img/blog_bnr.png" alt="ブログはこちら"></a>
							</div>
						</div>
					</div>

				</div>
			</section><!-- /sec05 -->
		</main>

		<?php include('./common/inc/footer_20241004.inc'); ?>

	</div><!-- /all -->

	<!-- lazysizes -->
	<script src="./common/js/lazysizes.min.js"></script>
	<script src="./common/js/ls.unveilhooks.min.js"></script>
	<!-- /lazysizes -->

	<!-- bxslider -->
	<script src="./common/js/jquery.bxslider.min.js"></script>
	<script>
		$(document).ready(function() {
			$('#top_slider').bxSlider({
				auto: true,
				pause: 4000,
				speed: 1000,
				mode: 'fade',
				infiniteLoop: true,
				controls: false,
				preventDefaultSwipeX: true
			});
		});

	</script>
	<!-- /bxslider -->

</body>

</html>
