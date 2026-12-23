<?php
// Donate — route: /donate
require_once dirname(__FILE__) . '/cwc.inc.php';
cwc_page_start(array(
	'title'       => 'Donate | Click With Confidence',
	'description' => 'One scam email bankrupted our founder\'s grandfather. Donate to help students teach seniors to spot a scam before it takes their savings.',
	'route'       => 'donate',
	'active'      => 'donate',
	'bodyClass'   => 'page-donate',
));
?>

<section class="band give-hero">
	<canvas class="particles" aria-hidden="true"></canvas>
	<div class="container give-hero__layout">
		<div class="give-hero__copy">
			<h1 class="give-hero__title reveal">Help us reach seniors before scammers do</h1>
			<p class="give-hero__text reveal" data-delay="1">Our students sit down with seniors, face to face, and teach them to spot a scam before it takes their savings. Your donation keeps them going.</p>
			<div class="reveal" data-delay="2" data-give-main>
				<a class="btn btn--light btn--give" href="<?php echo cwc_e(CWC_GIVE_URL); ?>"><?php echo cwc_icon('card'); ?><span>Donate now</span></a>
				<p class="give-hero__note">Any amount helps. You will pay on Givebutter, our donation platform.</p>
			</div>
		</div>
		<figure class="give-hero__media reveal" data-delay="1">
			<img src="gallery/web/goal-educate.webp" alt="A student helping a senior at a senior living community" width="760" height="828" fetchpriority="high" />
		</figure>
	</div>
</section>

<section class="section">
	<div class="container container--text give-story">
		<h2 class="give-title reveal">It took one email</h2>
		<p class="lede reveal">A scammer posing as Intuit QuickBooks emailed our founder&rsquo;s grandfather. He clicked the link and watched his entire bank account drain. The next morning, he had to file for bankruptcy.</p>
		<p class="lede reveal">He was proud of the business he had founded, and he did not know what a phishing email looked like. <strong>That is the lesson we teach, and your donation helps us reach the next person in time.</strong></p>
		<p class="reveal"><a href="Founders-Story">Read the founder&rsquo;s story</a></p>
	</div>
</section>

<section class="section section--tint">
	<div class="container">
		<h2 class="give-title give-title--center reveal">The problem is huge. We are already at work.</h2>
		<ul class="give-facts" role="list">
			<li class="give-fact give-fact--loss reveal">
				<strong class="give-fact__num">$119.5 billion</strong>
				<span>is the most that older adults may have lost to fraud in 2025, by the Federal Trade Commission&rsquo;s estimate (<a href="https://www.ftc.gov/news-events/news/press-releases/2026/10/ftc-issues-annual-report-congress-agencys-actions-protect-older-adults">FTC report</a>)</span>
			</li>
			<li class="give-fact reveal" data-delay="1">
				<strong class="give-fact__num">2,500+</strong>
				<span>seniors reached by our students so far</span>
			</li>
			<li class="give-fact reveal" data-delay="2">
				<strong class="give-fact__num">50+</strong>
				<span>presentations given</span>
			</li>
		</ul>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2 class="give-title give-title--center reveal">What your donation pays for</h2>
		<ul class="give-uses" role="list">
			<li class="give-use reveal"><h3 class="h3">Brochures and printed guides</h3><p>Something a senior can keep by the phone and check when a strange call comes in.</p></li>
			<li class="give-use reveal" data-delay="1"><h3 class="h3">Website and software</h3><p>Keeping this site running, along with our Chrome extension, which checks emails for scams.</p></li>
			<li class="give-use reveal"><h3 class="h3">Team t-shirts</h3><p>Shirts for the students who visit senior centers.</p></li>
			<li class="give-use reveal" data-delay="1"><h3 class="h3">Running costs</h3><p>The administrative costs that keep a student-led organization open.</p></li>
		</ul>
	</div>
</section>

<section class="give-ask band">
	<div class="container reveal" data-give-main>
		<h2 class="give-ask__title">The next scam email is already on its way</h2>
		<p class="give-ask__text">Help someone recognize it. It takes a few minutes to donate.</p>
		<a class="btn btn--light btn--give" href="<?php echo cwc_e(CWC_GIVE_URL); ?>"><?php echo cwc_icon('card'); ?><span>Donate now</span></a>
	</div>
</section>

<section class="section give-end">
	<div class="container give-end__grid">
		<div class="reveal">
			<h2 class="h2">How do I know this is really you?</h2>
			<p>Good question. It is the one we teach people to ask. Our only donation page is <strong>givebutter.com/click-with-confidence</strong>. Check that address before you enter any payment details.</p>
			<p>We will never ask you to donate by gift card, wire transfer or cryptocurrency. If someone does, it is not us.</p>
			<p>Questions about donating? Write to <a href="mailto:info@clickwithconfidence.org">info@clickwithconfidence.org</a>.</p>
		</div>
		<div class="reveal" data-delay="1">
			<h2 class="h2">Can&rsquo;t donate today?</h2>
			<p>Send this page to one person who could. It costs nothing and it helps.</p>
			<p class="give-share"><button type="button" class="btn btn--primary" data-share hidden><span>Share this page</span></button> <span class="give-share__status" role="status" data-share-status></span></p>
			<p>You can also <a href="{{base_url}}#contact">invite us to your senior center or organization</a>.</p>
		</div>
	</div>
</section>

<div class="give-bar" data-give-bar hidden>
	<a class="btn btn--primary btn--give" href="<?php echo cwc_e(CWC_GIVE_URL); ?>"><?php echo cwc_icon('card'); ?><span>Donate now</span></a>
</div>

<script defer src="<?php echo cwc_asset('js/donate.js'); ?>"></script>

<?php cwc_page_end(array('active' => 'donate'));
