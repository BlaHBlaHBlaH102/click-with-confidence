<?php
// Custom 404 page — shown by index.php for any address that isn't a page.
require_once dirname(__FILE__) . '/cwc.inc.php';
cwc_page_start(array(
	'title'       => 'Page not found | Click With Confidence',
	'description' => 'This page could not be found.',
	'noindex'     => true,
	'route'       => '',
	'active'      => '',
	'bodyClass'   => 'page-404',
));
?>

<section class="page-band band page-band--tall">
	<canvas class="particles" aria-hidden="true"></canvas>
	<div class="container">
		<p class="page-band__code reveal" aria-hidden="true">404</p>
		<h1 class="page-band__title reveal" data-delay="1">Page not found</h1>
		<p class="page-band__note reveal" data-delay="1">The address may be mistyped, or the page may have moved. Use the menu above or start from the home page.</p>
		<div class="page-band__actions reveal" data-delay="2">
			<a class="btn btn--light" href="{{base_url}}"><span>Go to the home page</span></a>
		</div>
	</div>
</section>

<?php cwc_page_end();
