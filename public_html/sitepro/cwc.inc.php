<?php
/**
 * Click With Confidence — shared page layout.
 *
 * Every page file in this folder calls cwc_page_start() and cwc_page_end() so
 * the header, menu, footer and cookie notice live in one place. Page content
 * stays in the page files themselves and is written once: the "Interactive"
 * and "Readable" display modes are two presentations of the same markup,
 * switched with the data-mode attribute on <html> (see css/cwc.css, js/cwc.js).
 */

if (defined('CWC_LAYOUT_LOADED')) {
	return;
}
define('CWC_LAYOUT_LOADED', true);

// Page files only work through index.php, which fills in the {{base_url}} placeholders. Opened directly
// (/sitepro/a19….php), they would show broken links and could be indexed as duplicate pages.
if (!isset($GLOBALS['cwcBaseUrl'])) {
	http_response_code(404);
	header('Content-Type: text/plain; charset=utf-8');
	echo 'Not found';
	exit;
}

/** Where donations are taken. Every other Donate link on the site leads to /donate, which links here. */
define('CWC_GIVE_URL', 'https://givebutter.com/click-with-confidence');

/** Main menu: labels and addresses exactly as on the original site. */
function cwc_menu() {
	return array(
		array('key' => 'home',          'href' => '{{base_url}}',   'label' => 'Home'),
		array('key' => 'impact',        'href' => 'impact',         'label' => 'Impact'),
		array('key' => 'what-we-do',    'href' => 'what-we-do',     'label' => 'What We Do'),
		array('key' => 'leadership',    'href' => 'leadership',     'label' => 'Leadership'),
		array('key' => 'founders',      'href' => 'Founders-Story', 'label' => 'Founder\'s Story'),
		array('key' => 'presentations', 'href' => 'presentations',  'label' => 'Docs & Presentations'),
		array('key' => 'video-content', 'href' => 'video-content',  'label' => 'Video Content'),
		array('key' => 'extension',     'href' => 'Extension',      'label' => 'Chrome Extension'),
		array('key' => 'flyers',        'href' => 'Flyer-Brochure', 'label' => 'Flyers & Media Kit'),
		array('key' => 'donate',        'href' => 'donate',         'label' => 'Donate'),
	);
}

function cwc_e($text) {
	return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/** Asset URL with a file-time version, because .htaccess caches css/js for a year. */
function cwc_asset($path) {
	$file = dirname(__FILE__) . '/' . $path;
	return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** Small inline icons (decorative). */
function cwc_icon($name) {
	$icons = array(
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'card'     => '<rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="M2.5 10h19M6.5 15h4"/>',
		'download' => '<path d="M12 4v11M7 10.5l5 5 5-5M4.5 19.5h15"/>',
		'play'     => '<path d="M8 5.5v13l11-6.5z"/>',
	);
	if (!isset($icons[$name])) {
		return '';
	}
	return '<svg class="icon icon--' . $name . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[$name] . '</svg>';
}

/** Light / dark switch (a sun and a moon; css/cwc.css shows the right one). */
function cwc_theme_toggle($class = '') {
	return '<button type="button" class="theme-toggle ' . $class . '" data-theme-toggle aria-pressed="false" aria-label="Dark mode" title="Dark mode">'
		. '<svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M18.7 5.3l-1.6 1.6M6.9 17.1l-1.6 1.6"/></svg>'
		. '<svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.5 14.2A8.6 8.6 0 0 1 9.8 3.5a8.6 8.6 0 1 0 10.7 10.7z"/></svg>'
		. '</button>';
}

/** Text-size buttons (shown in Readable mode). */
function cwc_text_size_control() {
	return '<div class="text-size" role="group" aria-label="Text size">'
		. '<span class="text-size__label" aria-hidden="true">Text size</span>'
		. '<button type="button" class="text-size__btn" data-text-set="1" aria-pressed="true">A<span class="sr-only"> normal text size</span></button>'
		. '<button type="button" class="text-size__btn" data-text-set="2" aria-pressed="false">A+<span class="sr-only"> larger text size</span></button>'
		. '<button type="button" class="text-size__btn" data-text-set="3" aria-pressed="false">A++<span class="sr-only"> largest text size</span></button>'
		. '</div>';
}

function cwc_menu_links($active, $class) {
	$out = '';
	foreach (cwc_menu() as $item) {
		$current = ($item['key'] === $active) ? ' aria-current="page"' : '';
		$itemClass = $class . ($item['key'] === 'donate' ? ' ' . $class . '--donate' : '');
		$out .= '<li><a class="' . $itemClass . '" href="' . $item['href'] . '"' . $current . '>' . cwc_e($item['label']) . '</a></li>';
	}
	return $out;
}

/** Donation appeal near the end of a page: a short heading and sentence, and a button to /donate. */
function cwc_donate_panel($heading, $text) {
	echo '<section class="section donate"><div class="container"><div class="donate-panel reveal">'
		. '<div class="donate-panel__copy"><h2 class="h2">' . $heading . '</h2><p>' . $text . '</p></div>'
		. '<div class="donate-panel__action"><a class="btn btn--light btn--lg" href="donate">' . cwc_icon('card') . '<span>Donate now</span></a></div>'
		. '</div></div></section>' . "\n";
}

/**
 * Opens the document: <head>, announcement bar, header and <main>.
 *
 * $page keys: title, description, route, active (menu key or ''), bodyClass,
 * noindex (true keeps the page out of search engines, e.g. the 404 page).
 * A title/description set by the hosting router ($seoTitle, $seoDescription)
 * still wins, as it did on the original site.
 */
function cwc_page_start($page) {
	$g = $GLOBALS;
	$title = (isset($g['seoTitle']) && $g['seoTitle'] !== '') ? $g['seoTitle'] : $page['title'];
	$description = (isset($g['seoDescription']) && $g['seoDescription'] !== '') ? $g['seoDescription'] : $page['description'];
	$keywords = (isset($g['seoKeywords']) && $g['seoKeywords'] !== '') ? $g['seoKeywords'] : 'Click With Confidence';
	$route = isset($page['route']) ? $page['route'] : '';
	$active = isset($page['active']) ? $page['active'] : '';
	$noindex = !empty($page['noindex']);
	$bodyClass = isset($page['bodyClass']) ? $page['bodyClass'] : '';
?><!DOCTYPE html>
<html lang="en" data-mode="industry" data-text="1" data-theme="light">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo cwc_e($title); ?></title>
	<base href="{{base_url}}" />
<?php if ($noindex): ?>
	<meta name="robots" content="noindex" />
<?php else: ?>
	<link rel="canonical" href="{{canonical_url}}<?php echo cwc_e($route); ?>" />
<?php endif; ?>
	<meta name="description" content="<?php echo cwc_e($description); ?>" />
	<meta name="keywords" content="<?php echo cwc_e($keywords); ?>" />
	<meta name="theme-color" content="#004AAD" />
	<meta name="color-scheme" content="light dark" />

	<!-- Facebook Open Graph -->
	<meta property="og:title" content="<?php echo cwc_e($title); ?>" />
	<meta property="og:description" content="<?php echo cwc_e($description); ?>" />
	<meta property="og:site_name" content="Click With Confidence" />
	<meta property="og:image" content="{{canonical_url}}gallery/web/share.jpg" />
	<meta property="og:image:width" content="1200" />
	<meta property="og:image:height" content="630" />
	<meta property="og:image:alt" content="Click With Confidence students presenting about lottery and sweepstakes scams" />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="{{canonical_url}}<?php echo cwc_e($route); ?>" />
	<meta name="twitter:card" content="summary_large_image" />
<?php if ($active === 'home'): ?>
	<script type="application/ld+json">
	{"@context":"https://schema.org","@type":"NGO","name":"Click With Confidence","url":"{{canonical_url}}","logo":"{{canonical_url}}gallery/favicons/favicon-192x192.png","description":"A student-led organization that helps senior citizens recognize, avoid, and report scams.","email":"info@clickwithconfidence.org","founder":{"@type":"Person","name":"Viraj Shah"},"sameAs":["https://www.instagram.com/clickwithconfidence1"]}
	</script>
<?php endif; ?>

	<script>
	/* Apply the visitor's display mode and text size before the page paints. */
	(function (d) {
		var mode = 'industry', size = '1', theme = 'light', html = d.documentElement;
		try {
			var q = (location.search.match(/[?&]mode=([a-z]+)/) || [])[1];
			if (q === 'readable' || q === 'interactive' || q === 'industry') {
				mode = q === 'readable' ? 'readable' : 'industry';
				localStorage.setItem('cwc-mode', mode);
			} else if (localStorage.getItem('cwc-mode')) {
				mode = localStorage.getItem('cwc-mode');
			}
			size = localStorage.getItem('cwc-text') || size;
			var t = localStorage.getItem('cwc-theme');
			theme = t === 'dark' ? 'dark' : 'light'; // light unless the visitor chose dark before
		} catch (e) {}
		html.setAttribute('data-theme', theme);
		html.setAttribute('data-mode', mode === 'readable' ? 'readable' : 'industry');
		html.setAttribute('data-text', /^[123]$/.test(size) ? size : '1');
		html.className += ' js';
		/* If the site script never loads, show everything rather than wait for animations. */
		setTimeout(function () { if (!window.__cwcReady) { html.className = html.className.replace(/\bjs\b/, ''); } }, 4000);
	})(document);
	</script>

	<link rel="preload" href="fonts/HelveticaNeueLTPro-HvCn.woff2" as="font" type="font/woff2" crossorigin />
	<link rel="preload" href="fonts/MinionPro-Regular.woff2" as="font" type="font/woff2" crossorigin />
	<link rel="stylesheet" href="<?php echo cwc_asset('css/cwc.css'); ?>" />

	<link rel="icon" type="image/svg+xml" href="gallery/favicon.svg" />
	<link rel="apple-touch-icon" sizes="180x180" href="gallery/favicons/favicon-180x180.png" />
</head>
<body class="<?php echo cwc_e($bodyClass); ?>">
<a class="skip-link" href="<?php echo cwc_e($route); ?>#main">Skip to main content</a>

<aside class="tee-banner" aria-label="Donation appeal">
	<a class="tee-banner__link" href="<?php echo $active === 'donate' ? cwc_e(CWC_GIVE_URL) : 'donate'; ?>">
		<span class="tee-banner__text"><strong>Donate:</strong> Help us get t-shirts!</span>
		<span class="tee-banner__cta">Donate now <?php echo cwc_icon('arrow'); ?></span>
	</a>
</aside>

<div class="topbar" role="region" aria-label="Announcement and display settings">
	<div class="container topbar__inner">
		<a class="topbar__notice" href="presentations">
			<span>Check out the Docs &amp; Presentations page to see CwC&rsquo;s Fraud Insights Report!</span>
			<?php echo cwc_icon('arrow'); ?>
		</a>
		<div class="topbar__tools">
			<div class="mode-switch" role="group" aria-label="Display mode">
				<button type="button" class="mode-switch__btn" data-mode-set="industry" aria-pressed="true">Interactive</button>
				<button type="button" class="mode-switch__btn" data-mode-set="readable" aria-pressed="false">Readable</button>
			</div>
			<?php echo cwc_text_size_control(); ?>
			<?php echo cwc_theme_toggle(); ?>
		</div>
	</div>
</div>

<header class="site-header" id="top">
	<div class="container site-header__inner">
		<a class="brand" href="{{base_url}}">
			<img class="brand__logo logo-light" src="gallery/logo-wide.svg" alt="Click With Confidence" width="432" height="72" />
			<img class="brand__logo logo-dark" src="gallery/logo-wide-dark.svg" alt="Click With Confidence" width="432" height="72" />
		</a>

		<nav class="site-nav" id="site-nav" aria-label="Main menu">
			<ul class="site-nav__list">
				<?php echo cwc_menu_links($active, 'site-nav__link'); ?>
			</ul>
		</nav>

		<div class="header-tools">
			<button type="button" class="mode-toggle" role="switch" aria-checked="false" data-mode-toggle>
				<span class="mode-toggle__track" aria-hidden="true"><span class="mode-toggle__dot"></span></span>
				<span class="mode-toggle__label">Readable</span>
			</button>
			<?php echo cwc_text_size_control(); ?>
			<?php echo cwc_theme_toggle('theme-toggle--header'); ?>
<?php if ($active !== 'donate'): ?>
			<a class="btn btn--primary btn--sm header-donate" href="donate"><span>Donate</span></a>
<?php endif; ?>
			<button type="button" class="nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
				<span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main" tabindex="-1">
<?php
}

/** Closes <main> and prints the footer, cookie notice and scripts. */
function cwc_page_end($page = array()) {
	$active = isset($page['active']) ? $page['active'] : '';
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<img class="site-footer__shield logo-light" src="gallery/logo-shield.svg" alt="" width="72" height="72" loading="lazy" />
			<img class="site-footer__shield logo-dark" src="gallery/logo-shield-dark.svg" alt="" width="72" height="72" loading="lazy" />
			<a class="btn btn--light" href="<?php echo $active === 'donate' ? cwc_e(CWC_GIVE_URL) : 'donate'; ?>"><span>Donate now</span></a>
		</div>

		<nav class="site-footer__nav" aria-label="Footer menu">
			<ul>
				<?php echo cwc_menu_links($active, 'site-footer__link'); ?>
			</ul>
		</nav>

		<div class="site-footer__social">
			<p class="site-footer__follow">Follow us on Social Media!</p>
			<a class="social-icon" href="https://www.instagram.com/clickwithconfidence1"><img src="gallery_gen/9ffdcd79bc98bfee77bc60074021edb8_fit.png?ts=1789585350" alt="Click With Confidence on Instagram" width="44" height="44" loading="lazy" /></a>
		</div>
	</div>
	<div class="site-footer__base">
		<div class="container">
			<p class="site-footer__email"><a href="{{base_url}}#contact">Bring us to your community</a> &middot; <a href="mailto:info@clickwithconfidence.org">info@clickwithconfidence.org</a> &middot; <a href="{{base_url}}#report-a-scam">Report a scam</a> &middot; <a href="privacy-policy">Privacy policy</a></p>
			<p class="site-footer__hosting"><a href="https://www.kualo.com/free-charity-hosting">Kualo Free Charity Hosting</a></p>
		</div>
	</div>
</footer>

<div class="cookie-notice" role="region" aria-label="Cookie notice" hidden>
	<p class="cookie-notice__text">We use cookies (and gather certain personal information) to provide you with a better online experience. By visiting our website you accept our terms.</p>
	<div class="cookie-notice__actions">
		<button type="button" class="btn btn--ghost btn--sm" data-cookie="reject">Reject</button>
		<button type="button" class="btn btn--primary btn--sm" data-cookie="accept">Got it</button>
	</div>
</div>

<script src="<?php echo cwc_asset('js/cwc.js'); ?>" defer></script>
</body>
</html>
<?php
}
