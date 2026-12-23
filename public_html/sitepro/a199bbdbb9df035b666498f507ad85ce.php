<?php
// Leadership — route: /leadership
require_once dirname(__FILE__) . '/cwc.inc.php';
cwc_page_start(array(
	'title'       => 'Leadership | Click With Confidence',
	'description' => 'Meet the students who lead Click With Confidence.',
	'route'       => 'leadership',
	'active'      => 'leadership',
	'bodyClass'   => 'page-leadership',
));

// Team members. Leave 'src' empty to show the CWC logo placeholder until a photo is available.
$cwcTeam = array(
	array('src' => 'gallery/web/team-viraj-shah.webp',                                                    'w' => 640, 'h' => 960, 'name' => 'Viraj Shah',                       'role' => 'President'),
	array('src' => 'gallery/web/team-sakhi-thacker.webp',       'w' => 640, 'h' => 1030, 'name' => 'Sakhi Thacker',                    'role' => 'Business Connections Officer'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Jaswanth Sai Sreenivas Pothineni', 'role' => 'Video Content Officer 1'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Aaroh Deshpande',                  'role' => 'Video Content Officer 2'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Luanne Wang',                      'role' => 'Outreach Officer 1'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Kai Edgerton',                     'role' => 'Outreach Officer 2'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Deeya Kharva',                     'role' => 'Outreach Officer 3'),
	array('src' => 'gallery/web/team-minyul-jung.webp',       'w' => 800, 'h' => 800, 'name' => 'Minyul Jung',                      'role' => 'Scribe'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Liam Bowers',                      'role' => 'Head Media Coordinator 1 & Presentation Developer 1'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Atharv Sharma',                    'role' => 'Media Coordinator 2'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Ejaz Mohammed',                    'role' => 'Social Media Officer 1'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Aaron Sibi',                       'role' => 'Social Media Officer 2'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Advaith Raman',                    'role' => 'Graphics Coordinator'),
	array('src' => 'gallery/web/team-luke-walsh.webp',       'w' => 800, 'h' => 800, 'name' => 'Luke Walsh',                       'role' => 'Social Media'),
	array('src' => 'gallery/web/team-jacob-michael.webp',       'w' => 640, 'h' => 813,  'name' => 'Jacob Michael',                    'role' => 'Outreach'),
	array('src' => 'gallery/web/team-aarna-vaidya.webp',       'w' => 640, 'h' => 853, 'name' => 'Aarna Vaidya',                     'role' => 'Outreach'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Niket Dharia',                     'role' => 'Merchandise Officer'),
	array('src' => '',                                                                          'w' => 0,    'h' => 0,    'name' => 'Adarsh Senthukumaran',            'role' => 'Web Officer'),
);
?>

<section class="page-band band">
	<canvas class="particles" aria-hidden="true"></canvas>
	<div class="container">
		<h1 class="page-band__title reveal">Leadership</h1>
	</div>
</section>

<section class="section">
	<div class="container container--mid">
		<ul class="team" role="list">
			<?php foreach ($cwcTeam as $i => $member): ?>
			<li class="team-card reveal" data-delay="<?php echo $i % 3; ?>">
				<figure>
					<?php if ($member['src'] !== ''): ?>
					<div class="team-card__photo">
						<img src="<?php echo $member['src']; ?>" alt="<?php echo cwc_e($member['name']); ?>" width="<?php echo $member['w']; ?>" height="<?php echo $member['h']; ?>" loading="<?php echo $i < 3 ? 'eager' : 'lazy'; ?>" />
					</div>
					<?php else: ?>
					<div class="team-card__photo team-card__photo--placeholder">
						<img class="logo-light" src="gallery/logo-shield.svg" alt="" width="500" height="500" loading="lazy" />
						<img class="logo-dark" src="gallery/logo-shield-dark.svg" alt="" width="500" height="500" loading="lazy" />
					</div>
					<?php endif; ?>
					<figcaption class="team-card__caption">
						<span class="team-card__name"><?php echo cwc_e($member['name']); ?></span>
						<span class="team-card__role"><?php echo cwc_e($member['role']); ?></span>
					</figcaption>
				</figure>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php cwc_page_end(array('active' => 'leadership'));
