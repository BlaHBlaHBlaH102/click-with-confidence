<?php
// What We Do — route: /what-we-do
require_once dirname(__FILE__) . '/cwc.inc.php';
cwc_page_start(array(
	'title'       => 'What We Do | Click With Confidence',
	'description' => 'How Click With Confidence educates seniors about online safety, helps prevent scams, and supports people who have been scammed.',
	'route'       => 'what-we-do',
	'active'      => 'what-we-do',
	'bodyClass'   => 'page-what-we-do',
));
?>

<section class="page-band band">
	<canvas class="particles" aria-hidden="true"></canvas>
	<div class="container">
		<h1 class="page-band__title reveal">Our Story &amp; What We Do</h1>
	</div>
</section>

<section class="section">
	<div class="container container--text">
		<p class="lede reveal">Click with Confidence was founded in 2025 by Viraj Shah. He has been running Click with Confidence in some form since 2022. He was inspired to start the initiative by his grandfather, who unfortunately got scammed, leading his once-successful accounting business to bankruptcy in the span of a few days. Shocked by this event and by the scale of the problem, he decided to create Click with Confidence. The Federal Trade Commission estimates that <strong class="mark">older adults may have lost as much as $119.5 billion</strong> to fraud in 2025 (<a href="https://www.ftc.gov/news-events/news/press-releases/2026/10/ftc-issues-annual-report-congress-agencys-actions-protect-older-adults">FTC report</a>).</p>
	</div>
</section>

<section class="section section--tint goals">
	<div class="container">
		<h2 class="h2 h2--center reveal">Goals</h2>
		<div class="goals__grid">
			<article class="card goal-card reveal">
				<figure class="card__media">
					<img src="gallery/web/goal-educate.webp" alt="A student helping a senior at a senior living community" width="846" height="922" loading="lazy" />
				</figure>
				<div class="card__body">
					<h3 class="h3">Educate</h3>
					<p>We want to educate thousands of people on how to identify scam calls, practical digital safety, and protecting data from hackers.</p>
				</div>
			</article>
			<article class="card goal-card reveal" data-delay="1">
				<figure class="card__media">
					<img src="gallery/web/goal-prevention.webp" alt="A presentation titled How to Shop Safely Online in front of an audience of seniors" width="846" height="924" loading="lazy" />
				</figure>
				<div class="card__body">
					<h3 class="h3">Prevention</h3>
					<p>We want to prevent scams from happening to elders by talking about digital security basics, smart behavior online, and awareness.</p>
				</div>
			</article>
			<article class="card goal-card reveal" data-delay="2">
				<figure class="card__media">
					<img src="gallery/web/goal-support.webp" alt="A student speaking with a group of seniors" width="846" height="924" loading="lazy" />
				</figure>
				<div class="card__body">
					<h3 class="h3">Support</h3>
					<p>Provide advocacy for victims, immediate help, and emotional support through peer support.</p>
				</div>
			</article>
		</div>
	</div>
</section>

<?php cwc_donate_panel('This work runs on donations', 'They pay for the brochures, printed guides and software we make for seniors. Every amount helps.'); ?>

<?php cwc_page_end(array('active' => 'what-we-do'));
