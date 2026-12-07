<?php
/**
 * Home: succinct flow — hero → stats → métiers → promise → process → work/photos → experts → partners → contact.
 * Geography: Cameroon, Chad and Congo.
 */
if (!defined('ABSPATH')) {
	exit;
}

$fr       = rd_is_fr();
$phone    = apply_filters('rd_phone', '+237655900902');
$phoneFmt = apply_filters('rd_phone_display', '+237 655 900 902');
$phoneAlt = apply_filters('rd_phone_alt', '+237695981047');
$phoneAltFmt = apply_filters('rd_phone_alt_display', '+237 695 981 047');
$wa       = 'https://wa.me/' . apply_filters('rd_whatsapp', '237655900902');
$quote    = apply_filters('rd_quote_url', home_url($fr ? '/fr/nous-contacter/' : '/contact/'));
$t        = function ($en, $frText) use ($fr) { return $fr ? $frText : $en; };
$e        = function ($en, $frText) use ($t) { return esc_html($t($en, $frText)); };
$url      = function ($path) { return esc_url(home_url($path)); };

$eng_path    = $t('/services/engineering-services/', '/fr/nos-services/services-ingenierie/');
$lab_path    = $t('/services/water-laboratory/', '/fr/nos-services/laboratoire-eau/');
$experts_url = '#experts';

$countries = array(
	$t('Cameroon', 'Cameroun'),
	$t('Chad', 'Tchad'),
	$t('Congo', 'Congo'),
);

$stats = array(
	array('10+', $t('Years in the field', 'Ans sur le terrain')),
	array('3', $t('Countries of focus', 'Pays d’intervention')),
	array('2', $t('Lines of work', 'Métiers')),
	array('1', $t('Integrated lab', 'Labo intégré')),
);

$hero_checks = array(
	$t('Studies & design', 'Études & conception'),
	$t('Works', 'Travaux'),
	$t('Supervision', 'Contrôle'),
	$t('Water lab', 'Labo d’eau'),
);

$bureau_items = array(
	array('compass', $t('Hydraulic & energy studies', 'Études hydrauliques & énergétiques')),
	array('pencil', $t('Design & BoQs', 'Conception & devis')),
	array('doc', $t('Tenders & bid review', 'DAO & analyse d’offres')),
	array('hardhat', $t('Works supervision', 'Contrôle des travaux')),
	array('flask', $t('Audits & diagnostics', 'Audits & diagnostics')),
);

$works_items = array(
	array('hardhat', $t('Boreholes', 'Forages')),
	array('drop', $t('Water supply', 'Adduction d’eau')),
	array('building', $t('Sanitation', 'Assainissement')),
	array('sun', $t('Solar & hybrid power', 'Solaire & hybride')),
	array('check', $t('Design–build', 'Conception-réalisation')),
);

$sectors = array(
	array('drop', 'terrain-filtres-charbon.jpg', $t('Water supply', 'Eau'), $t('Boreholes, networks, treatment.', 'Forages, réseaux, traitement.')),
	array('sun', 'tableau-commande-rd.jpg', $t('Energy', 'Énergie'), $t('Solar pumping and hybrid power.', 'Pompage solaire et hybride.')),
	array('building', 'travaux-reservoir.jpg', $t('Sanitation', 'Assainissement'), $t('Latrines, septic systems, drainage.', 'Latrines, fosses, drainage.')),
	array('users', 'terrain-equipe-rd.jpg', $t('Schools & health', 'Écoles & santé'), $t('WASH for public facilities.', 'EAH pour équipements publics.')),
	array('shield', 'labo-equipe-analyse.jpg', $t('Humanitarian', 'Humanitaire'), $t('Emergency and recovery works.', 'Urgence et relèvement.')),
);

$bureau_path = array($t('Study', 'Étude'), $t('Design', 'Conception'), $t('Tender', 'DAO'), $t('Supervise', 'Contrôle'), $t('Handover', 'Réception'));
$works_path  = array($t('Visit', 'Visite'), $t('Quote', 'Devis'), $t('Build', 'Travaux'), $t('Test', 'Essais'), $t('Handover', 'Réception'));

$recent = array(
	array(
		'file'  => 'reglage-filtration-membranaire.jpg',
		'tag'   => $t('Limbe · Nov 2026', 'Limbé · nov. 2026'),
		'title' => $t('Water treatment install', 'Traitement d’eau'),
		'scope' => $t('Cartridges replaced, water analysed.', 'Cartouches remplacées, eau analysée.'),
	),
	array(
		'file'  => 'bureau-etudes-controle.jpg',
		'tag'   => $t('Douala 3e · Dec 2026', 'Douala 3e · déc. 2026'),
		'title' => $t('Three borehole assessments', 'Trois forages évalués'),
		'scope' => $t('Diagnosis before rehabilitation.', 'Diagnostic avant réhabilitation.'),
	),
	array(
		'file'  => 'pollution-analyse-echantillon.jpg',
		'tag'   => $t('Bonabéri · 2026', 'Bonabéri · 2026'),
		'title' => $t('Effluent analysis', 'Analyse d’effluents'),
		'scope' => $t('Port-zone pollution control.', 'Contrôle de pollution, zone portuaire.'),
	),
);

$partners = array('AWA', 'RDWB', 'CAWST', 'SGS', 'HYDRAC', 'NMAG Group', 'ATZ', 'CSIPA', 'FNE', 'MINEPDED', 'Engineers Without Borders', 'ABC SARL');

$site_dir = trailingslashit(get_stylesheet_directory()) . 'img/site/';
$site_uri = trailingslashit(get_stylesheet_directory_uri()) . 'img/site/';
$site_img = function ($file, $alt, $class = '') use ($site_dir, $site_uri) {
	if (!file_exists($site_dir . $file)) {
		return '';
	}
	list($w, $h) = @getimagesize($site_dir . $file) ?: array(800, 800);
	return '<img' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' src="' . esc_url($site_uri . $file) . '" width="' . (int) $w . '" height="' . (int) $h . '" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">';
};

$experts = array(
	array(
		'file'  => 'christian-ngang.jpg',
		'name'  => 'Ngang Christian Fru',
		'role'  => $t('Founder · Water & sanitation engineer', 'Fondateur · Ingénieur eau & assainissement'),
		'line'  => $t('10+ years across Central Africa. Chevening scholar, University of Leeds.', 'Plus de 10 ans en Afrique centrale. Boursier Chevening, Université de Leeds.'),
	),
	array(
		'file'  => 'patrick-lazo-bahati.jpg',
		'name'  => 'Patrick Lazo Bahati',
		'role'  => $t('Architect · WASH & humanitarian works', 'Architecte · EAH & humanitaire'),
		'line'  => $t('Project leadership to international standards.', 'Pilotage de projets aux normes internationales.'),
	),
	array(
		'file'  => 'guylain-ntumba.jpg',
		'name'  => 'Guylain Ntumba Paswanzambi',
		'role'  => $t('Civil engineer · Hydraulics', 'Ingénieur BTP · Hydraulique'),
		'line'  => $t('Design, BoQs and site supervision.', 'Conception, devis et supervision de chantier.'),
	),
	array(
		'file'  => 'pamelo-malengera.jpg',
		'name'  => 'Pamelo Mulindwa Malengera',
		'role'  => $t('Hydraulic engineer · Design', 'Ingénieur hydraulicien · Conception'),
		'line'  => $t('Gravity schemes up to 16 km. AutoCAD, Civil 3D, Epanet.', 'Adductions gravitaires jusqu’à 16 km. AutoCAD, Civil 3D, Epanet.'),
	),
	array(
		'file'     => '',
		'initials' => 'AD',
		'name'     => 'Ange Danielle Maguia Tonou',
		'role'     => $t('Lab technician · Water analysis', 'Technicienne labo · Analyses d’eau'),
		'line'     => $t('Master II biochemistry. Centre Pasteur Cameroon practice.', 'Master II biochimie. Pratique Centre Pasteur Cameroun.'),
	),
	array(
		'file'     => '',
		'initials' => 'KS',
		'name'     => 'Kum Solange Mbong',
		'role'     => $t('Environmental engineer · Solar', 'Ingénieure environnement · Solaire'),
		'line'     => $t('Solar system design and installation.', 'Conception et installation de systèmes solaires.'),
	),
);

$head = function ($num, $eyebrow, $title) {
	echo '<div class="rd-head"><p class="rd-index">' . esc_html($num) . '</p><p class="rd-eyebrow">' . esc_html($eyebrow) . '</p><h2>' . esc_html($title) . '</h2></div>';
};

get_header();
?>
<main id="main" class="rd-land">
	<section class="rd-land__hero">
		<div class="rd-land__panel">
			<svg class="rd-land__flow" viewBox="0 0 2880 700" preserveAspectRatio="none" aria-hidden="true" focusable="false">
				<g fill="none" stroke="#16C4D6" stroke-width="2">
					<?php for ($i = 0; $i < 14; $i++) : $y = 40 + $i * 46; ?>
						<path d="M0 <?php echo (int) $y; ?>q180-<?php echo 24 + ($i % 4) * 14; ?> 360 0<?php echo str_repeat('t360 0', 7); ?>"/>
					<?php endfor; ?>
				</g>
			</svg>
			<div class="rd-land__panel-inner">
				<div class="rd-land__copy">
					<?php if ($fr) : ?>
						<h1 class="rd-land__title">Ingénierie eau &amp; énergie · <span class="rd-word" style="--rd-i:1">Cameroun</span>, <span class="rd-word" style="--rd-i:2">Tchad</span>, <span class="rd-word" style="--rd-i:3">Congo</span></h1>
						<p class="rd-land__sub rd-land__sub--lead"><?php echo esc_html('Études, conception, travaux et laboratoire — sous le même toit.'); ?></p>
					<?php else : ?>
						<h1 class="rd-land__title">Water &amp; energy engineering · <span class="rd-word" style="--rd-i:1">Cameroon</span>, <span class="rd-word" style="--rd-i:2">Chad</span>, <span class="rd-word" style="--rd-i:3">Congo</span></h1>
						<p class="rd-land__sub rd-land__sub--lead"><?php echo esc_html('Studies, design, works and laboratory — under one roof.'); ?></p>
					<?php endif; ?>
					<ul class="rd-land__countries" aria-label="<?php echo esc_attr($t('Countries of focus', 'Pays d’intervention')); ?>">
						<?php foreach ($countries as $country) : ?>
							<li><?php echo esc_html($country); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="rd-land__cta">
						<a class="rd-btn rd-land__primary rd-btn--ico" href="<?php echo esc_url($quote); ?>">
							<?php echo rd_icon('quote', array('size' => 20)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo $e('Request a quote', 'Demander un devis'); ?></span>
						</a>
						<a class="rd-btn rd-land__ghost rd-btn--ico" href="tel:<?php echo esc_attr($phone); ?>">
							<?php echo rd_icon('phone', array('size' => 20)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo $e('Call an engineer', 'Appeler un ingénieur'); ?></span>
						</a>
					</div>
					<ul class="rd-land__checks">
						<?php foreach ($hero_checks as $c) : ?>
							<li><?php echo rd_icon('check', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html($c); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php if ($fr) : ?>
					<p class="rd-land__tagline">La <span class="rd-mark">rigueur</span> de l’étude, la <span class="rd-mark">solidité</span> de l’ouvrage.</p>
				<?php else : ?>
					<p class="rd-land__tagline">The <span class="rd-mark">rigour</span> of study, the <span class="rd-mark">solidity</span> of the works.</p>
				<?php endif; ?>
			</div>
		</div>
		<?php
		$hero_slides = array(
			array(
				'file' => 'hero-ingenieur-inspection.jpg',
				'cap'  => $t('Treatment unit check', 'Contrôle d’unité de traitement'),
				'alt'  => $t('Engineer inspecting a water treatment unit', 'Ingénieur contrôlant une unité de traitement d’eau'),
			),
			array(
				'file' => 'travaux-reservoir.jpg',
				'cap'  => $t('Reservoir assembly', 'Montage de réservoir'),
				'alt'  => $t('Technician fitting a stainless reservoir lid', 'Technicien montant un couvercle de réservoir inox'),
			),
			array(
				'file' => 'bureau-etudes-controle.jpg',
				'cap'  => $t('Pre-commissioning', 'Avant mise en service'),
				'alt'  => $t('Engineer checking a filtration installation', 'Ingénieur vérifiant une installation de filtration'),
			),
			array(
				'file' => 'labo-equipe-analyse.jpg',
				'cap'  => $t('Lab results review', 'Revue des résultats labo'),
				'alt'  => $t('Lab team reviewing analysis results', 'Équipe du laboratoire sur des résultats d’analyse'),
			),
			array(
				'file' => 'terrain-equipe-rd.jpg',
				'cap'  => $t('Field teams', 'Équipes terrain'),
				'alt'  => $t('Team member in PPE on site', 'Membre de l’équipe en tenue de sécurité'),
			),
		);
		$slides_ready = array();
		foreach ($hero_slides as $slide) {
			$path = $site_dir . $slide['file'];
			if (!file_exists($path)) {
				continue;
			}
			list($w, $h) = @getimagesize($path) ?: array(1280, 1280);
			$slide['src'] = $site_uri . $slide['file'];
			$slide['w']   = $w;
			$slide['h']   = $h;
			$slides_ready[] = $slide;
		}
		?>
		<div class="rd-land__photo" data-rd-hero-process<?php echo count($slides_ready) > 1 ? '' : ' data-rd-hero-static'; ?>>
			<?php foreach ($slides_ready as $si => $slide) : ?>
				<figure class="rd-land__slide<?php echo 0 === $si ? ' is-active' : ''; ?>" data-cap="<?php echo esc_attr($slide['cap']); ?>">
					<img class="rd-land__img" src="<?php echo esc_url($slide['src']); ?>" width="<?php echo (int) $slide['w']; ?>" height="<?php echo (int) $slide['h']; ?>" alt="<?php echo esc_attr($slide['alt']); ?>" <?php echo 0 === $si ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
				</figure>
			<?php endforeach; ?>
			<?php if ($slides_ready) : ?>
				<span class="rd-hero__cap" data-rd-hero-cap><?php echo esc_html($slides_ready[0]['cap']); ?></span>
			<?php endif; ?>
			<?php if (count($slides_ready) > 1) : ?>
				<div class="rd-land__process" role="group" aria-label="<?php echo esc_attr($t('What we do', 'Ce que nous faisons')); ?>">
					<?php foreach ($slides_ready as $si => $slide) : ?>
						<button type="button" class="rd-land__dot<?php echo 0 === $si ? ' is-active' : ''; ?>" data-rd-hero-dot aria-label="<?php echo esc_attr($slide['cap']); ?>" aria-current="<?php echo 0 === $si ? 'true' : 'false'; ?>"></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="rd-section rd-section--tight rd-reveal" id="stats" aria-label="<?php echo esc_attr($t('Key figures', 'Chiffres clés')); ?>">
		<div class="rd-container">
			<ul class="rd-land__stats rd-land__stats--strip rd-land__stats--compact">
				<?php foreach ($stats as $s) : ?>
					<li>
						<strong><?php echo esc_html($s[0]); ?></strong>
						<span class="rd-land__stat-label"><?php echo esc_html($s[1]); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="rd-section rd-section--mist rd-reveal" id="services">
		<div class="rd-container">
			<?php $head('01', $t('Two lines', 'Deux métiers'), $t('Engineering office or works — never both on the same project.', 'Bureau d’études ou travaux — jamais les deux sur le même projet.')); ?>
			<div class="rd-metiers">
				<article class="rd-metier">
					<figure class="rd-metier__pic"><?php echo $site_img('bureau-etudes-controle.jpg', $t('Engineer checking a filtration installation', 'Ingénieur vérifiant une installation de filtration'), 'rd-metier__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
					<p class="rd-metier__badge"><?php echo $e('Engineering office', 'Bureau d’études'); ?></p>
					<h3><?php echo $e('Study, design, supervise', 'Étudier, concevoir, contrôler'); ?></h3>
					<ul class="rd-metier__list rd-metier__list--tight">
						<?php foreach ($bureau_items as $item) : ?>
							<li>
								<span class="rd-metier__ico" aria-hidden="true"><?php echo rd_icon($item[0], array('size' => 22)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><strong><?php echo esc_html($item[1]); ?></strong></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="rd-metier__cta"><a class="rd-btn rd-btn--ico" href="<?php echo $url($eng_path); ?>"><?php echo rd_icon('doc', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Engineering proposal', 'Offre d’ingénierie'); ?></span></a></p>
				</article>
				<article class="rd-metier rd-metier--works">
					<figure class="rd-metier__pic"><?php echo $site_img('travaux-reservoir.jpg', $t('Technician fitting a stainless reservoir', 'Technicien montant un réservoir inox'), 'rd-metier__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
					<p class="rd-metier__badge rd-metier__badge--energy"><?php echo $e('Works', 'Travaux'); ?></p>
					<h3><?php echo $e('Build and commission', 'Construire et mettre en service'); ?></h3>
					<ul class="rd-metier__list rd-metier__list--tight">
						<?php foreach ($works_items as $item) : ?>
							<li>
								<span class="rd-metier__ico" aria-hidden="true"><?php echo rd_icon($item[0], array('size' => 22)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><strong><?php echo esc_html($item[1]); ?></strong></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="rd-metier__cta"><a class="rd-btn rd-land__primary rd-btn--ico" href="<?php echo esc_url($quote); ?>"><?php echo rd_icon('quote', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Works quote', 'Devis travaux'); ?></span></a></p>
				</article>
			</div>

			<div class="rd-pair">
				<div class="rd-pair__item">
					<span class="rd-pair__ico" aria-hidden="true"><?php echo rd_icon('shield', array('size' => 28)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php echo $e('Independence rule', 'Règle d’indépendance'); ?></h3>
					<p><?php echo $e('One role per project: office or contractor. We never supervise our own works.', 'Un seul rôle par projet : bureau ou entreprise. Nous ne contrôlons jamais nos propres ouvrages.'); ?></p>
				</div>
				<div class="rd-pair__item rd-pair__item--media">
					<figure class="rd-pair__pic"><?php echo $site_img('labo-protocoles-prelevement.jpg', $t('Lab team with sampling protocols', 'Équipe labo et protocoles de prélèvement'), 'rd-pair__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
					<span class="rd-pair__ico" aria-hidden="true"><?php echo rd_icon('flask', array('size' => 28)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php echo $e('Integrated water lab', 'Labo d’eau intégré'); ?></h3>
					<p><?php echo $e('MINMIDT-approved analyses for studies, handover and follow-up.', 'Analyses agréées MINMIDT pour études, réception et suivi.'); ?></p>
					<p><a class="rd-text-link" href="<?php echo $url($lab_path); ?>"><?php echo $e('Water laboratory', 'Laboratoire d’eau'); ?> →</a></p>
				</div>
			</div>
		</div>
	</section>

	<section class="rd-band rd-band--promise rd-reveal" id="promise">
		<div class="rd-container">
			<?php if ($fr) : ?>
				<p class="rd-band__line">La <span class="rd-mark">rigueur</span> de l’étude, la <span class="rd-mark">solidité</span> de l’ouvrage.</p>
			<?php else : ?>
				<p class="rd-band__line">The <span class="rd-mark">rigour</span> of study, the <span class="rd-mark">solidity</span> of the works.</p>
			<?php endif; ?>
			<p class="rd-band__body"><?php echo $e('Studied, supervised, verified — built to last in Cameroon, Chad and Congo.', 'Étudié, contrôlé, vérifié — bâti pour durer au Cameroun, au Tchad et au Congo.'); ?></p>
			<p><a class="rd-btn rd-land__primary rd-btn--ico" href="<?php echo esc_attr($experts_url); ?>"><?php echo rd_icon('users', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Meet the team', 'Voir l’équipe'); ?></span></a></p>
		</div>
	</section>

	<section class="rd-section rd-reveal" id="sectors">
		<div class="rd-container">
			<?php $head('02', $t('Where we work', 'Où nous intervenons'), $t('Five fields. One engineering standard.', 'Cinq domaines. Une même exigence.')); ?>
			<ul class="rd-sectors rd-sectors--photo">
				<?php foreach ($sectors as $i => $sec) : ?>
					<li class="rd-reveal" style="--rd-stagger: <?php echo (int) $i; ?>">
						<figure class="rd-sectors__pic"><?php echo $site_img($sec[1], $sec[2], 'rd-sectors__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
						<span class="rd-sectors__ico" aria-hidden="true"><?php echo rd_icon($sec[0], array('size' => 22)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<strong><?php echo esc_html($sec[2]); ?></strong>
						<span><?php echo esc_html($sec[3]); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="rd-section rd-section--mist rd-reveal" id="process">
		<div class="rd-container">
			<?php $head('03', $t('How we work', 'Comment nous travaillons'), $t('Pick the role. We follow the path.', 'Choisissez le rôle. Nous suivons le parcours.')); ?>
			<div class="rd-paths">
				<article class="rd-path">
					<h3><?php echo $e('As engineering office', 'Comme bureau d’études'); ?></h3>
					<ol class="rd-path__steps">
						<?php foreach ($bureau_path as $step) : ?>
							<li><?php echo esc_html($step); ?></li>
						<?php endforeach; ?>
					</ol>
				</article>
				<article class="rd-path">
					<h3><?php echo $e('As works contractor', 'Comme entreprise de travaux'); ?></h3>
					<ol class="rd-path__steps">
						<?php foreach ($works_path as $step) : ?>
							<li><?php echo esc_html($step); ?></li>
						<?php endforeach; ?>
					</ol>
				</article>
			</div>
		</div>
	</section>

	<section class="rd-section rd-reveal" id="projects">
		<div class="rd-container">
			<?php $head('04', $t('Recent work', 'Travaux récents'), $t('Field proof from Cameroon — mobilised for Chad and Congo.', 'Preuves terrain au Cameroun — mobilisables au Tchad et au Congo.')); ?>
			<ul class="rd-work">
				<?php foreach ($recent as $i => $p) : ?>
					<li class="rd-reveal" style="--rd-stagger: <?php echo (int) $i; ?>">
						<figure class="rd-work__pic"><?php echo $site_img($p['file'], $p['title'], 'rd-work__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
						<div class="rd-work__body">
							<p class="rd-refs__tag"><?php echo esc_html($p['tag']); ?></p>
							<h3><?php echo esc_html($p['title']); ?></h3>
							<p><?php echo esc_html($p['scope']); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="rd-section rd-section--mist rd-reveal" id="experts">
		<div class="rd-container">
			<?php $head('05', $t('Team', 'Équipe'), $t('The engineers behind every work.', 'Les ingénieurs derrière chaque ouvrage.')); ?>
			<ul class="rd-team">
				<?php foreach ($experts as $i => $ex) : ?>
					<li class="rd-reveal" style="--rd-stagger: <?php echo (int) $i; ?>">
						<figure class="rd-team__pic">
							<?php if (!empty($ex['file'])) : ?>
								<?php echo $site_img($ex['file'], $t('Portrait of ', 'Portrait de ') . $ex['name'], 'rd-team__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php else : ?>
								<span class="rd-team__initials" aria-hidden="true"><?php echo esc_html(isset($ex['initials']) ? $ex['initials'] : ''); ?></span>
							<?php endif; ?>
						</figure>
						<div class="rd-team__body">
							<strong><?php echo esc_html($ex['name']); ?></strong>
							<span class="rd-team__role"><?php echo esc_html($ex['role']); ?></span>
							<span class="rd-team__line"><?php echo esc_html($ex['line']); ?></span>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<?php
	$partners = apply_filters('rd_partners', $partners);
	$partner_tiles = '';
	foreach ($partners as $partner) {
		$partner_tiles .= '<li><span class="rd-marquee__name">' . esc_html($partner) . '</span></li>';
	}
	?>
	<section class="rd-partners rd-reveal" id="partners" aria-labelledby="rd-partners-title">
		<div class="rd-container">
			<input type="checkbox" id="rd-marquee-pause" class="rd-marquee__toggle" aria-controls="rd-partners-marquee">
			<div class="rd-partners__head">
				<div>
					<p class="rd-eyebrow"><?php echo $e('06 · Network', '06 · Réseau'); ?></p>
					<h2 id="rd-partners-title"><?php echo $e('Clients and partners', 'Clients et partenaires'); ?></h2>
				</div>
				<label for="rd-marquee-pause" class="rd-marquee__btn">
					<span class="rd-marquee__off"><?php echo $e('Pause scrolling', 'Mettre en pause'); ?></span>
					<span class="rd-marquee__on"><?php echo $e('Resume scrolling', 'Reprendre le défilement'); ?></span>
				</label>
			</div>
			<div class="rd-marquee" id="rd-partners-marquee">
				<ul class="rd-marquee__track">
					<?php echo $partner_tiles; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo str_replace('<li>', '<li aria-hidden="true">', $partner_tiles); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</ul>
			</div>
		</div>
	</section>

	<section class="rd-land__close rd-reveal" id="contact">
		<div class="rd-land__close-text">
			<p class="rd-eyebrow" style="color: rgba(255,255,255,0.75);"><?php echo $e('Contact', 'Contact'); ?></p>
			<h2><?php echo $e('Let’s talk about your project.', 'Parlons de votre projet.'); ?></h2>
			<p><?php echo $e('Send ToRs, a tender or an idea. An engineer replies within one working day.', 'Envoyez TDR, appel d’offres ou idée. Un ingénieur répond sous un jour ouvrable.'); ?></p>
			<ul class="rd-land__facts" aria-label="<?php echo esc_attr($t('Coverage', 'Couverture')); ?>">
				<li><?php echo rd_icon('pin', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Cameroon, Chad and Congo.', 'Cameroun, Tchad et Congo.'); ?></span></li>
			</ul>
			<div class="rd-land__row">
				<a class="rd-btn rd-land__primary rd-btn--ico" href="<?php echo esc_url($quote); ?>">
					<?php echo rd_icon('quote', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo $e('Request a quote', 'Demander un devis'); ?></span>
				</a>
				<a class="rd-btn rd-land__ghost rd-btn--ico" href="tel:<?php echo esc_attr($phoneAlt); ?>">
					<?php echo rd_icon('phone', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html($phoneAltFmt); ?></span>
				</a>
				<a class="rd-btn rd-land__ghost rd-btn--ico" href="<?php echo esc_url($wa); ?>" rel="noopener">
					<?php echo rd_icon('chat', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>WhatsApp</span>
				</a>
			</div>
		</div>
		<ul class="rd-land__contacts">
			<li>
				<span class="rd-land__contacts-label"><?php echo rd_icon('phone', array('size' => 18, 'class' => 'rd-ico rd-ico--inline')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo $e('Main line', 'Ligne principale'); ?></span>
				<a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phoneFmt); ?></a>
			</li>
			<li>
				<span class="rd-land__contacts-label"><?php echo rd_icon('hardhat', array('size' => 18, 'class' => 'rd-ico rd-ico--inline')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo $e('Engineering', 'Bureau d’études'); ?></span>
				<a href="mailto:services@rdengineeringsol.com">services@rdengineeringsol.com</a>
			</li>
			<li>
				<span class="rd-land__contacts-label"><?php echo rd_icon('flask', array('size' => 18, 'class' => 'rd-ico rd-ico--inline')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo $e('Laboratory', 'Laboratoire'); ?></span>
				<a href="mailto:rd_waterlab@rdengineeringsol.com">rd_waterlab@rdengineeringsol.com</a>
			</li>
			<li>
				<span class="rd-land__contacts-label"><?php echo rd_icon('quote', array('size' => 18, 'class' => 'rd-ico rd-ico--inline')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo $e('Works quotes', 'Devis travaux'); ?></span>
				<a href="<?php echo esc_url($quote); ?>"><?php echo $e('Contact form', 'Formulaire de contact'); ?></a>
			</li>
		</ul>
	</section>
</main>
<?php
get_footer();
