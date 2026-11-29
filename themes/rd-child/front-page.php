<?php
/**
 * Home: hero → stats → two métiers → independence/lab → sectors → dual process → references → expertise → contact.
 * Copy and reference data aligned to the approved Claude artifact proposal (FR source; EN parallel).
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

$rd_up  = wp_upload_dir();
$rd_dir = trailingslashit($rd_up['basedir']) . '2026/11/';
$rd_uri = trailingslashit($rd_up['baseurl']) . '2026/11/';
$rd_img = function ($name, $alt, $sizes, $class = '') use ($rd_dir, $rd_uri) {
	if (!file_exists($rd_dir . $name . '-768x768.webp')) {
		return '';
	}
	return '<img' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' src="' . esc_url($rd_uri . $name . '-768x768.webp') . '" srcset="' . esc_url($rd_uri . $name . '-300x300.webp') . ' 300w, ' . esc_url($rd_uri . $name . '-768x768.webp') . ' 768w" sizes="' . esc_attr($sizes) . '" width="768" height="768" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">';
};

$eng_path = $t('/services/engineering-services/', '/fr/nos-services/services-ingenierie/');
$lab_path = $t('/services/water-laboratory/', '/fr/nos-services/laboratoire-eau/');
$about    = $t('/about/', '/fr/a-propos/');

$stats = array(
	array('10+', $t('Years of experience', 'Ans d’expérience'), $t('In engineering and infrastructure across Africa', 'En ingénierie et infrastructures en Afrique')),
	array('3', $t('African regions', 'Régions d’Afrique'), $t('Central, West and East', 'Centrale, de l’Ouest et de l’Est')),
	array('2', $t('Lines of work', 'Métiers'), $t('Engineering office and works contractor', 'Bureau d’études et entreprise de travaux')),
	array('1', $t('Integrated laboratory', 'Laboratoire intégré'), $t('To verify the quality of our works', 'Pour vérifier la qualité de nos ouvrages')),
);

$hero_checks = array(
	$t('Studies and design', 'Études et conception'),
	$t('Works', 'Travaux'),
	$t('Works supervision', 'Contrôle des travaux'),
	$t('Integrated analysis laboratory', 'Laboratoire d’analyse intégré'),
);

$bureau_items = array(
	array('compass', $t('Hydraulic and energy studies', 'Études hydrauliques et énergétiques'), $t('Feasibility, hydrogeological and geophysical studies, energy needs and solar potential.', 'Études de faisabilité, études hydrogéologiques et géophysiques, évaluation des besoins énergétiques et du potentiel solaire.')),
	array('pencil', $t('Hydraulic and energy design', 'Conception hydraulique et énergétique'), $t('Water networks, pumping and treatment, PV and hybrid systems — drawings, specs and bills of quantities.', 'Réseaux d’eau, pompage et traitement, systèmes solaires photovoltaïques et hybrides — plans, spécifications techniques et devis quantitatifs.')),
	array('doc', $t('Tender documents and bid review', 'DAO et analyse des offres'), $t('Preparation of tender dossiers and evaluation of contractor bids.', 'Élaboration des dossiers d’appel d’offres et évaluation des offres des entreprises.')),
	array('hardhat', $t('Works supervision', 'Contrôle des travaux'), $t('Site supervision, quality control, progress reports and handover.', 'Maîtrise d’œuvre, contrôle qualité, rapports d’avancement, réception des travaux.')),
	array('flask', $t('Technical assessments and audits', 'Évaluations et audits techniques'), $t('Condition diagnostics, functionality surveys and rehabilitation plans.', 'Diagnostics d’état, enquêtes de fonctionnalité, plans de réhabilitation.')),
);

$works_items = array(
	array('hardhat', $t('Borehole drilling and rehabilitation', 'Forage et réhabilitation de forages'), $t('Drilling, development, pump installation and rehabilitation of failing boreholes.', 'Formation, développement, installation de pompes, réhabilitation de forages défaillants.')),
	array('drop', $t('Water supply systems', 'Systèmes d’adduction d’eau'), $t('Storage, distribution networks, kiosks and treatment units.', 'Stockage, réseau de distribution, kiosques et unités de traitement.')),
	array('building', $t('Sanitation works', 'Ouvrages d’assainissement'), $t('Latrines, septic tanks, handwashing facilities and drainage.', 'Latrines, fosses septiques, dispositifs de lavage des mains et drainage.')),
	array('sun', $t('Solar and energy systems', 'Systèmes solaires et énergétiques'), $t('Solar pumping, PV installations and hybrid power for buildings and water systems.', 'Pompage solaire, installations photovoltaïques et alimentation hybride pour bâtiments et systèmes d’eau.')),
	array('check', $t('Design–build', 'Conception-réalisation'), $t('One contract from design to handover for clients who want a single counterpart.', 'Un seul contrat de la conception à la réception, pour les clients qui veulent un interlocuteur unique.')),
);

$sectors = array(
	array('drop', $t('Water supply', 'Approvisionnement en eau'), $t('Urban and rural systems, boreholes, kiosks and distribution networks.', 'Systèmes urbains et ruraux, forages, kiosques et réseaux de distribution.')),
	array('sun', $t('Energy', 'Énergie'), $t('Photovoltaics, solar pumping and hybrid power for water systems, buildings and businesses.', 'Photovoltaïque, pompage solaire et alimentation hybride pour systèmes d’eau, bâtiments et entreprises.')),
	array('building', $t('Sanitation', 'Assainissement'), $t('Latrines, septic tanks and drainage, faecal sludge and wastewater.', 'Latrines, fosses septiques et drainage, boues de vidange et eaux usées.')),
	array('users', $t('Schools and health centres', 'Écoles et centres de santé'), $t('WASH infrastructure aligned with national and international standards.', 'Infrastructures EAH conformes aux normes nationales et internationales.')),
	array('shield', $t('Humanitarian and development', 'Humanitaire et développement'), $t('Emergency and long-term infrastructure for NGOs and development partners.', 'Infrastructures d’urgence et de long terme pour les ONG et les partenaires au développement.')),
);

$bureau_path = array(
	$t('Study', 'Étude'),
	$t('Design', 'Conception'),
	$t('Tender', 'Appel d’offres'),
	$t('Supervision', 'Contrôle'),
	$t('Handover', 'Réception'),
);
$works_path = array(
	$t('Site visit', 'Visite de site'),
	$t('Quote', 'Devis'),
	$t('Build', 'Construction'),
	$t('Testing', 'Essais'),
	$t('Handover', 'Réception'),
);

$projects = array(
	array(
		'tag'    => $t('Central Africa · Emergency', 'Afrique centrale · Urgence'),
		'title'  => $t('Emergency WASH, shelter and health infrastructure', 'Infrastructures d’urgence EAH, abris et santé'),
		'place'  => $t('Central Africa', 'Afrique centrale'),
		'scope'  => $t('Rapid works for displaced populations to donor standards in difficult security settings.', 'Travaux réalisés rapidement pour des populations déplacées, selon les normes des bailleurs et en environnement sécuritaire difficile.'),
		'result' => $t('Emergency delivery under constrained conditions', 'Livraison d’urgence en conditions contraintes'),
	),
	array(
		'tag'    => $t('East Africa & Indian Ocean · Resilience', 'Afrique de l’Est et océan Indien · Résilience'),
		'title'  => $t('Disaster risk reduction and climate adaptation', 'Réduction des risques de catastrophes et adaptation climatique'),
		'place'  => $t('East Africa & Indian Ocean', 'Afrique de l’Est et océan Indien'),
		'scope'  => $t('Infrastructure designed and built to withstand cyclones, floods and droughts.', 'Des infrastructures conçues et construites pour résister aux cyclones, inondations et sécheresses.'),
		'result' => $t('Climate-resilient works', 'Ouvrages résilients au climat'),
	),
	array(
		'tag'    => $t('West & Central Africa · Water systems', 'Afrique de l’Ouest et centrale · Systèmes d’eau'),
		'title'  => $t('Water supply systems and technical assistance', 'Systèmes d’adduction d’eau et assistance technique'),
		'place'  => $t('West & Central Africa', 'Afrique de l’Ouest et centrale'),
		'scope'  => $t('Boreholes, kiosks, networks and treatment — designed, built, rehabilitated and improved to last.', 'Forages, kiosques, réseaux et traitement — conçus, construits, réhabilités et évolués pour durer.'),
		'result' => $t('Durable water systems', 'Systèmes d’eau durables'),
	),
);

$expertise = array(
	array('book', $t('Specialised training', 'Formation spécialisée'), $t('Master’s in water, sanitation and health engineering (University of Leeds).', 'Master d’ingénieur en eau, assainissement et santé (Université de Leeds).')),
	array('doc', $t('Research-backed', 'Appuyés par la recherche'), $t('Peer-reviewed publications on climate vulnerability and innovation funded by the Royal Academy of Engineering.', 'Publications évaluées par les pairs sur la vulnérabilité climatique et innovation financée par la Royal Academy of Engineering.')),
	array('users', $t('Multilingual teams', 'Équipes multilingues'), $t('We work in French, English and Swahili across the continent.', 'Nous travaillons en français, anglais et swahili sur tout le continent.')),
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
						<h1 class="rd-land__title">Bureau d’études et travaux · <span class="rd-word" style="--rd-i:1">Afrique</span></h1>
						<p class="rd-land__sub rd-land__sub--lead"><span class="rd-word" style="--rd-i:2">Études hydrauliques</span> et <span class="rd-word" style="--rd-i:3">énergétiques</span>, <span class="rd-word" style="--rd-i:4">conception</span> et <span class="rd-word" style="--rd-i:5">construction</span>.</p>
					<?php else : ?>
						<h1 class="rd-land__title">Engineering and works office · <span class="rd-word" style="--rd-i:1">Africa</span></h1>
						<p class="rd-land__sub rd-land__sub--lead"><span class="rd-word" style="--rd-i:2">Hydraulic</span> and <span class="rd-word" style="--rd-i:3">energy</span> studies, <span class="rd-word" style="--rd-i:4">design</span> and <span class="rd-word" style="--rd-i:5">construction</span>.</p>
					<?php endif; ?>
					<p class="rd-land__sub"><?php echo $e('Water, sanitation and energy from Douala — design, lab, training and supply under one roof.', 'Eau, assainissement et énergie depuis Douala — conception, labo, formation et fourniture sous le même toit.'); ?></p>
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
		$upload    = wp_upload_dir();
		$up_base   = trailingslashit($upload['basedir']) . '2026/11/';
		$up_url    = trailingslashit($upload['baseurl']) . '2026/11/';
		$theme_img = trailingslashit(get_stylesheet_directory()) . 'img/';
		$theme_uri = trailingslashit(get_stylesheet_directory_uri()) . 'img/';

		$hero_slides = array(
			array(
				'file'  => 'hero-drilling.jpg',
				'theme' => true,
				'w'     => 700,
				'h'     => 938,
				'cap'   => $t('Borehole drilling', 'Forage'),
				'alt'   => $t('Driller operating a borehole drilling rig', 'Foreur actionnant une foreuse de forage'),
			),
			array(
				'file' => 'engineering-768x768.webp',
				'cap'  => $t('Water treatment unit check', 'Contrôle d’une unité de traitement d’eau'),
				'alt'  => $t('Engineer checking a water treatment unit', 'Ingénieur contrôlant une unité de traitement d’eau'),
			),
			array(
				'file' => 'laboratory-768x768.webp',
				'cap'  => $t('Membrane filtration setup', 'Réglage de la filtration membranaire'),
				'alt'  => $t('Laboratory technicians testing water samples', 'Techniciens de laboratoire analysant des échantillons d’eau'),
			),
			array(
				'file' => 'products-768x768.webp',
				'cap'  => $t('Stainless reservoir assembly', 'Montage des réservoirs inox'),
				'alt'  => $t('Water treatment products and kits', 'Produits et kits de traitement d’eau'),
			),
			array(
				'file' => 'training-768x768.webp',
				'cap'  => $t('Pre-commissioning checks', 'Vérification avant mise en service'),
				'alt'  => $t('Training session in progress', 'Session de formation en cours'),
			),
		);

		$slides_ready = array();
		foreach ($hero_slides as $slide) {
			$from_theme = !empty($slide['theme']);
			$path       = $from_theme ? ($theme_img . $slide['file']) : ($up_base . $slide['file']);
			if (!file_exists($path)) {
				continue;
			}
			$slide['src']   = $from_theme ? ($theme_uri . $slide['file']) : ($up_url . $slide['file']);
			$slides_ready[] = $slide;
		}
		?>
		<div class="rd-land__photo" data-rd-hero-process<?php echo count($slides_ready) > 1 ? '' : ' data-rd-hero-static'; ?>>
			<?php foreach ($slides_ready as $si => $slide) : ?>
				<figure class="rd-land__slide<?php echo 0 === $si ? ' is-active' : ''; ?>" data-cap="<?php echo esc_attr($slide['cap']); ?>">
					<img class="rd-land__img" src="<?php echo esc_url($slide['src']); ?>" width="<?php echo (int) (isset($slide['w']) ? $slide['w'] : 768); ?>" height="<?php echo (int) (isset($slide['h']) ? $slide['h'] : 768); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" <?php echo 0 === $si ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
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
			<ul class="rd-land__stats rd-land__stats--strip">
				<?php foreach ($stats as $s) : ?>
					<li>
						<strong><?php echo esc_html($s[0]); ?></strong>
						<span class="rd-land__stat-label"><?php echo esc_html($s[1]); ?></span>
						<span><?php echo esc_html($s[2]); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="rd-section rd-section--mist rd-reveal" id="services">
		<div class="rd-container">
			<?php $head('01', $t('Two lines, one engineering standard', 'Deux métiers, une même exigence d’ingénierie'), $t('Trust us with engineering, works — or both, on separate projects.', 'Confiez-nous l’ingénierie, les travaux — ou les deux, sur des projets distincts.')); ?>
			<div class="rd-metiers">
				<article class="rd-metier">
					<p class="rd-metier__badge"><?php echo $e('Engineering office', 'Bureau d’études'); ?></p>
					<h3><?php echo $e('Engineering and advice', 'Ingénierie et conseil'); ?></h3>
					<p><?php echo $e('Independent engineering beside you — from the first study to works handover.', 'Une ingénierie indépendante à vos côtés — de la première étude à la réception des travaux.'); ?></p>
					<ul class="rd-metier__list">
						<?php foreach ($bureau_items as $item) : ?>
							<li>
								<span class="rd-metier__ico" aria-hidden="true"><?php echo rd_icon($item[0], array('size' => 22)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><strong><?php echo esc_html($item[1]); ?></strong><span class="rd-metier__txt"><?php echo esc_html($item[2]); ?></span></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="rd-metier__cta"><a class="rd-btn rd-btn--ico" href="<?php echo $url($eng_path); ?>"><?php echo rd_icon('doc', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Request an engineering proposal', 'Demander une offre de prestation'); ?></span></a></p>
				</article>
				<article class="rd-metier rd-metier--works">
					<p class="rd-metier__badge rd-metier__badge--energy"><?php echo $e('Works', 'Travaux'); ?></p>
					<h3><?php echo $e('Works and construction', 'Travaux et construction'); ?></h3>
					<p><?php echo $e('Works delivered by a contractor that thinks like an engineer — to your drawings, or design–build.', 'Des ouvrages réalisés par une entreprise qui pense en ingénieur — selon vos plans, ou en conception-réalisation.'); ?></p>
					<ul class="rd-metier__list">
						<?php foreach ($works_items as $item) : ?>
							<li>
								<span class="rd-metier__ico" aria-hidden="true"><?php echo rd_icon($item[0], array('size' => 22)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><strong><?php echo esc_html($item[1]); ?></strong><span class="rd-metier__txt"><?php echo esc_html($item[2]); ?></span></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="rd-metier__cta"><a class="rd-btn rd-land__primary rd-btn--ico" href="<?php echo esc_url($quote); ?>"><?php echo rd_icon('quote', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Request a works quote', 'Demander un devis travaux'); ?></span></a></p>
				</article>
			</div>

			<div class="rd-pair">
				<div class="rd-pair__item">
					<span class="rd-pair__ico" aria-hidden="true"><?php echo rd_icon('shield', array('size' => 28)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php echo $e('Our independence rule', 'Notre règle d’indépendance'); ?></h3>
					<p><?php echo $e('On the same project we act either as engineering office or as works contractor — never both. We never supervise or take over our own works.', 'Sur un même projet, nous intervenons soit comme bureau d’études, soit comme entreprise de travaux — jamais les deux. Nous ne contrôlons ni ne réceptionnons jamais nos propres ouvrages.'); ?></p>
				</div>
				<div class="rd-pair__item">
					<span class="rd-pair__ico" aria-hidden="true"><?php echo rd_icon('flask', array('size' => 28)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php echo $e('Integrated water analysis laboratory', 'Laboratoire d’analyse de l’eau intégré'); ?></h3>
					<p><?php echo $e('Physico-chemical and microbiological analyses support both lines — studies, commissioning tests and follow-up.', 'Nos analyses physico-chimiques et microbiologiques appuient les deux métiers — études, essais de mise en service et suivi.'); ?></p>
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
			<p class="rd-band__body"><?php echo $e('Every work we deliver is studied, supervised and verified — because water or energy infrastructure must perform for years.', 'Chaque ouvrage que nous livrons est étudié, contrôlé et vérifié — parce qu’une infrastructure d’eau ou d’énergie doit fonctionner pendant des années.'); ?></p>
			<p><a class="rd-btn rd-land__primary rd-btn--ico" href="<?php echo $url($about); ?>"><?php echo rd_icon('users', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Meet our experts', 'Rencontrer nos experts'); ?></span></a></p>
		</div>
	</section>

	<section class="rd-section rd-reveal" id="sectors">
		<div class="rd-container">
			<?php $head('02', $t('Sectors', 'Secteurs'), $t('Our fields of intervention', 'Nos domaines d’intervention')); ?>
			<ul class="rd-sectors">
				<?php foreach ($sectors as $i => $sec) : ?>
					<li class="rd-reveal" style="--rd-stagger: <?php echo (int) $i; ?>">
						<span class="rd-sectors__ico" aria-hidden="true"><?php echo rd_icon($sec[0], array('size' => 28)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<strong><?php echo esc_html($sec[1]); ?></strong>
						<span><?php echo esc_html($sec[2]); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="rd-section rd-section--mist rd-reveal" id="process">
		<div class="rd-container">
			<?php $head('03', $t('How to work with us', 'Comment travailler avec nous'), $t('Choose the role you entrust to us.', 'Choisissez le rôle que vous nous confiez.')); ?>
			<div class="rd-paths">
				<article class="rd-path">
					<h3><?php echo $e('As engineering office', 'Comme bureau d’études'); ?></h3>
					<ol class="rd-path__steps">
						<?php foreach ($bureau_path as $step) : ?>
							<li><?php echo esc_html($step); ?></li>
						<?php endforeach; ?>
					</ol>
					<p><?php echo $e('For public institutions, donors and NGOs that need technical control independent of the contractor.', 'Pour les institutions publiques, bailleurs et ONG qui ont besoin d’un contrôle technique indépendant de l’entreprise.'); ?></p>
				</article>
				<article class="rd-path">
					<h3><?php echo $e('As works contractor', 'Comme entreprise de travaux'); ?></h3>
					<ol class="rd-path__steps">
						<?php foreach ($works_path as $step) : ?>
							<li><?php echo esc_html($step); ?></li>
						<?php endforeach; ?>
					</ol>
					<p><?php echo $e('For clients who already have drawings (or want design–build) and need compliant works.', 'Pour les clients qui disposent de plans (ou souhaitent une conception-réalisation) et veulent un ouvrage conforme.'); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section class="rd-section rd-reveal" id="projects">
		<div class="rd-container">
			<?php $head('04', $t('References · Hydraulics', 'Références · Hydraulique'), $t('Hydraulics specialists, proven in Africa’s most demanding contexts.', 'Spécialistes de l’hydraulique, éprouvés dans les contextes les plus exigeants d’Afrique.')); ?>
			<p class="rd-land__lead"><?php echo $e('Hydraulics is our core trade. Leadership brings more than ten years of water, sanitation and hydraulic infrastructure programmes for international humanitarian and development organisations — in conflict zones, disaster-exposed regions and fast-growing cities.', 'L’hydraulique est notre cœur de métier. Notre direction cumule plus de dix ans de programmes d’eau, d’assainissement et d’infrastructures hydrauliques pour des organisations humanitaires et de développement internationales — en zones de conflit, en régions exposées aux catastrophes et dans des villes en forte croissance.'); ?></p>
			<ul class="rd-refs">
				<?php foreach ($projects as $i => $p) : ?>
					<li class="rd-reveal" style="--rd-stagger: <?php echo (int) $i; ?>">
						<p class="rd-refs__tag"><?php echo esc_html($p['tag']); ?></p>
						<h3><?php echo esc_html($p['title']); ?></h3>
						<p><?php echo esc_html($p['scope']); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="rd-band rd-band--expertise rd-reveal" id="expertise">
		<div class="rd-container">
			<ul class="rd-expertise">
				<?php foreach ($expertise as $x) : ?>
					<li>
						<span class="rd-expertise__ico" aria-hidden="true"><?php echo rd_icon($x[0], array('size' => 26)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<strong><?php echo esc_html($x[1]); ?></strong>
						<span><?php echo esc_html($x[2]); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="rd-land__close rd-reveal" id="contact">
		<div class="rd-land__close-text">
			<p class="rd-eyebrow" style="color: rgba(255,255,255,0.75);"><?php echo $e('Contact', 'Contact'); ?></p>
			<h2><?php echo $e('Let’s talk about your project.', 'Parlons de votre projet.'); ?></h2>
			<p><?php echo $e('Send us your terms of reference, tender or project idea. An engineer replies within one working day.', 'Envoyez-nous vos termes de référence, votre appel d’offres ou votre idée de projet. Un ingénieur vous répond sous un jour ouvrable.'); ?></p>
			<ul class="rd-land__facts" aria-label="<?php echo esc_attr($t('How we help', 'Comment nous aidons')); ?>">
				<li><?php echo rd_icon('doc', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Have ToRs or a tender? Say so in your message — we reply with a technical and financial offer.', 'Vous avez des TDR ou un appel d’offres ? Précisez-le dans votre message — nous répondons par une offre technique et financière.'); ?></span></li>
				<li><?php echo rd_icon('pin', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Across Africa. We mobilise teams in Central, West and East Africa.', 'Partout en Afrique. Nous mobilisons nos équipes en Afrique centrale, de l’Ouest et de l’Est.'); ?></span></li>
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
				<a href="mailto:waterlab@rdengineeringsol.com">waterlab@rdengineeringsol.com</a>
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
