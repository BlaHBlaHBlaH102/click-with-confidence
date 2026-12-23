<?php
// Donate — route: /donate
require_once dirname(__FILE__) . '/cwc.inc.php';
cwc_page_start(array(
	'title'       => 'Donate | Click With Confidence',
	'description' => 'Donations to Click With Confidence pay for brochures, printed guides, our website and software, and running costs.',
	'route'       => 'donate',
	'active'      => 'donate',
	'bodyClass'   => 'page-donate',
));
?>

<section class="band give-hero">
	<canvas class="particles" aria-hidden="true"></canvas>
	<div class="container give-hero__layout">
		<div class="give-hero__copy">
			<h1 class="give-hero__title reveal">Support our work</h1>
			<p class="give-hero__text reveal" data-delay="1">We are students who teach seniors how to identify, avoid and report scams. If you would like to help with the costs, thank you.</p>
			<div class="reveal" data-delay="2">
				<a class="btn btn--light btn--lg" href="<?php echo cwc_e(CWC_GIVE_URL); ?>"><?php echo cwc_icon('card'); ?><span>Donate now</span></a>
				<p class="give-hero__note">Donations are processed through Givebutter.</p>
			</div>
		</div>
		<figure class="give-hero__media reveal" data-delay="1">
			<img src="gallery/web/goal-educate.webp" alt="A student helping a senior at a senior living community" width="760" height="828" fetchpriority="high" />
		</figure>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2 class="give-title give-title--center reveal">What donations pay for</h2>
		<ul class="give-uses" role="list">
			<li class="give-use reveal"><h3 class="h3">Brochures and printed guides</h3><p>Something a senior can keep by the phone and check when a strange call comes in.</p></li>
			<li class="give-use reveal" data-delay="1"><h3 class="h3">Website and software</h3><p>Keeping this site running, along with our Chrome extension, which checks emails for scams.</p></li>
			<li class="give-use reveal"><h3 class="h3">Team t-shirts</h3><p>Shirts for the students who visit senior centers.</p></li>
			<li class="give-use reveal" data-delay="1"><h3 class="h3">Running costs</h3><p>The administrative costs that keep a student-led organization open.</p></li>
		</ul>
	</div>
</section>

<section class="section section--tint">
	<div class="container give-end__grid">
		<div class="reveal">
			<h2 class="h2">How do I know this is really you?</h2>
			<p>It is a good thing to check. Our only donation page is <strong>givebutter.com/click-with-confidence</strong>. Check that address before you enter any payment details.</p>
			<p>We will never ask you to donate by gift card, wire transfer or cryptocurrency. If someone does, it is not us.</p>
			<p>Questions about donating? Write to <a href="mailto:info@clickwithconfidence.org">info@clickwithconfidence.org</a>.</p>
		</div>
		<div class="reveal" data-delay="1">
			<h2 class="h2">Other ways to help</h2>
			<p><a href="{{base_url}}#contact">Invite us to your senior center or organization</a>, or share our <a href="Flyer-Brochure">flyer and brochure</a> with someone who might find them useful.</p>
		</div>
	</div>
</section>

<?php cwc_page_end(array('active' => 'donate'));
