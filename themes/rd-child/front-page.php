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

$eng_path    = $t('/services/engineering-services/', '/fr/nos-services/services-ingenierie/');
$lab_path    = $t('/services/water-laboratory/', '/fr/nos-services/laboratoire-eau/');
$experts_url = '#experts';

$stats = array(
	array('10+', $t('Years of experience', 'Ans d’expérience'), $t('In engineering and infrastructure across Africa', 'En ingénierie et infrastructures en Afrique')),
	array('3', $t('African regions', 'Régions d’Afrique'), $t('Central, West and East', 'Centrale, de l’Ouest et de l’Est')),
	array('2', $t('Areas of Work', 'Métiers'), $t('Engineering office and works contractor', 'Bureau d’études et entreprise de travaux')),
	array('1', $t('Integrated laboratory', 'Laboratoire intégré'), $t('To verify the quality of our projects', 'Pour vérifier la qualité de nos ouvrages')),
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

// Regional programme themes (leadership track record) + paired field photos from loaded media.
$projects = array(
	array(
		'file'   => 'field-community-works.jpg',
		'tag'    => $t('Central Africa · Emergency', 'Afrique centrale · Urgence'),
		'title'  => $t('Emergency WASH, shelter and health infrastructure', 'Infrastructures d’urgence EAH, abris et santé'),
		'place'  => $t('Central Africa', 'Afrique centrale'),
		'scope'  => $t('Rapid projects for displaced persons in difficult security settings that align with donor standards.', 'Travaux réalisés rapidement pour des populations déplacées, selon les normes des bailleurs et en environnement sécuritaire difficile.'),
		'result' => $t('Emergency delivery under constrained conditions', 'Livraison d’urgence en conditions contraintes'),
	),
	array(
		'file'   => 'field-site-overview.jpg',
		'tag'    => $t('East Africa & Indian Ocean · Resilience', 'Afrique de l’Est et océan Indien · Résilience'),
		'title'  => $t('Disaster risk reduction and climate adaptation', 'Réduction des risques de catastrophes et adaptation climatique'),
		'place'  => $t('East Africa & Indian Ocean', 'Afrique de l’Est et océan Indien'),
		'scope'  => $t('Infrastructure designed and built to withstand cyclones, floods and droughts.', 'Des infrastructures conçues et construites pour résister aux cyclones, inondations et sécheresses.'),
		'result' => $t('Climate-resilient works', 'Ouvrages résilients au climat'),
	),
	array(
		'file'   => 'field-water-point.jpg',
		'tag'    => $t('West & Central Africa · Water systems', 'Afrique de l’Ouest et centrale · Systèmes d’eau'),
		'title'  => $t('Water supply systems and technical assistance', 'Systèmes d’adduction d’eau et assistance technique'),
		'place'  => $t('West & Central Africa', 'Afrique de l’Ouest et centrale'),
		'scope'  => $t('Boreholes, kiosks, networks and treatment — designed, built, rehabilitated and improved to last.', 'Forages, kiosques, réseaux et traitement — conçus, construits, réhabilités et évolués pour durer.'),
		'result' => $t('Durable water systems', 'Systèmes d’eau durables'),
	),
);

$recent = array(
	array(
		'file'  => 'terrain-filtres-charbon.jpg',
		'tag'   => $t('Limbe · Nov 2026', 'Limbé · nov. 2026'),
		'title' => $t('Water treatment installation', 'Installation de traitement d’eau'),
		'scope' => $t('Cartridge replacement and water analysis.', 'Remplacement de cartouches et analyse de l’eau.'),
	),
	array(
		'file'  => 'field-site-infrastructure.jpg',
		'tag'   => $t('Douala 3e · Dec 2026', 'Douala 3e · déc. 2026'),
		'title' => $t('Assessment of three boreholes', 'Évaluation de trois forages'),
		'scope' => $t('Technical diagnosis and rehabilitation of a water system in a public facility.', 'Diagnostic technique avant réhabilitation, dans un établissement public.'),
	),
	array(
		'file'  => 'pollution-analyse-echantillon.jpg',
		'tag'   => $t('Douala-Bonabéri · 2026', 'Douala-Bonabéri · 2026'),
		'title' => $t('Effluent water analysis', 'Analyse de rejets d’eau'),
		'scope' => $t('Effluent analysis for a client in the port zone.', 'Analyse de rejets pour un client de la zone portuaire.'),
	),
);

$partners = array('AWA', 'RDWB', 'CAWST', 'SGS', 'HYDRAC', 'NMAG Group', 'ATZ', 'CSIPA', 'FNE', 'MINEPDED', 'Engineers Without Borders', 'ABC SARL');

$values = array(
	array($t('Integrity', 'Intégrité'), $t('Honest work, honest results.', 'Un travail honnête, des résultats honnêtes.')),
	array($t('Technical excellence', 'Excellence technique'), $t('We certify only what we have verified.', 'Nous ne certifions que ce que nous avons vérifié.')),
	array($t('Safety', 'Sécurité'), $t('No work is too urgent to be done safely.', 'Aucun travail n’est trop urgent pour être fait en sécurité.')),
	array($t('Respect', 'Respect'), $t('For colleagues, clients, communities and the environment.', 'Envers collègues, clients, communautés et environnement.')),
	array($t('Responsibility', 'Responsabilité'), $t('We own our mistakes and we correct them.', 'Nous assumons nos erreurs et nous les corrigeons.')),
);

$expertise = array(
	array('book', $t('Specialised training', 'Formation spécialisée'), $t('Master’s in water, sanitation and health engineering (University of Leeds).', 'Master d’ingénieur en eau, assainissement et santé (Université de Leeds).')),
	array('doc', $t('Research-backed', 'Appuyés par la recherche'), $t('Peer-reviewed publications on climate vulnerability and innovation funded by the Royal Academy of Engineering.', 'Publications évaluées par les pairs sur la vulnérabilité climatique et innovation financée par la Royal Academy of Engineering.')),
	array('users', $t('Multilingual teams', 'Équipes multilingues'), $t('We work in French, English and Swahili.', 'Nous travaillons en français, anglais et swahili sur tout le continent.')),
);

$site_dir = trailingslashit(get_stylesheet_directory()) . 'img/site/';
$site_uri = trailingslashit(get_stylesheet_directory_uri()) . 'img/site/';
$site_img = function ($file, $alt, $class = '') use ($site_dir, $site_uri) {
	if (!file_exists($site_dir . $file)) {
		return '';
	}
	list($w, $h) = @getimagesize($site_dir . $file) ?: array(800, 800);
	return '<img' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' src="' . esc_url($site_uri . $file) . '" width="' . (int) $w . '" height="' . (int) $h . '" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">';
};

// Stage portraits: prefer loaded site photos that read clearly at hero size.
// Guylain uses the branded field shot (terrain-equipe-rd) — same person, works-supervision story.
$experts = array(
	array(
		'file'  => 'christian-ngang-stage.jpg',
		'focus' => '50% 18%',
		'name'  => 'Ngang Christian Fru',
		'chip'  => $t('Founder · WASH', 'Fondateur · EAH'),
		'role'  => $t('Founder · Water, sanitation and health engineer', 'Fondateur · Ingénieur eau, assainissement et santé'),
		'line'  => $t('10+ years of infrastructure engineering across Central, West and East Africa; Chevening scholar (University of Leeds).', 'Plus de 10 ans d’ingénierie et de projets d’infrastructures en Afrique centrale, de l’Ouest et de l’Est ; boursier Chevening (Université de Leeds).'),
	),
	array(
		'file'  => 'patrick-lazo-bahati-stage.jpg',
		'focus' => '50% 22%',
		'name'  => 'Patrick Lazo Bahati',
		'chip'  => $t('Architecture · WASH', 'Architecture · EAH'),
		'role'  => $t('Architect · Humanitarian and WASH infrastructure', 'Architecte · Infrastructures humanitaires et EAH'),
		'line'  => $t('Project leadership for WASH and humanitarian works: quality, international standards and local realities.', 'Pilotage de projets EAH et d’infrastructures humanitaires : qualité des ouvrages, normes internationales et adaptation aux réalités locales.'),
	),
	array(
		'file'  => 'guylain-ntumba-field.jpg',
		'focus' => '48% 20%',
		'name'  => 'Guylain Ntumba Paswanzambi',
		'chip'  => $t('Hydraulics · Works', 'Hydraulique · Travaux'),
		'role'  => $t('Civil engineer · Hydraulics and works supervision', 'Ingénieur BTP · Hydraulique et supervision des travaux'),
		'line'  => $t('Design, sizing and bills of quantities for WASH works, then on-site construction supervision.', 'Conception, dimensionnement et devis des ouvrages EAH, puis supervision de leur construction sur le terrain.'),
	),
	array(
		'file'  => 'pamelo-malengera-stage.jpg',
		'focus' => '50% 18%',
		'name'  => 'Pamelo Mulindwa Malengera',
		'chip'  => $t('Hydraulics · Design', 'Hydraulique · Conception'),
		'role'  => $t('Hydraulic engineer · Design and WASH estimates', 'Ingénieur hydraulicien · Conception et devis EAH'),
		'line'  => $t('Gravity schemes of 11 and 16 km: intake, reservoirs, standpipes. AutoCAD, Civil 3D, Epanet, QGIS.', 'Adductions gravitaires de 11 et 16 km : captage, réservoirs, bornes-fontaines. AutoCAD, Civil 3D, Epanet, QGIS.'),
	),
	array(
		'file'  => 'ange-danielle-maguia-tonou-stage.jpg',
		'focus' => '50% 16%',
		'name'  => 'Ange Danielle Maguia Tonou',
		'chip'  => $t('Lab · Water quality', 'Labo · Qualité de l’eau'),
		'role'  => $t('Biochemist · Water quality analysis · Physico-chemistry and microbiology', 'Biochimiste · Analyses de la qualité de l’eau · Physico-chimie et microbiologie'),
		'line'  => $t('Hands-on experience sampling and analysing clean water and wastewater. Skills in physico-chemical and microbiological analyses for water quality control.', 'Expérience pratique du prélèvement et de l’analyse d’échantillons d’eaux propres et d’eaux usées. Compétences en analyses physico-chimiques et microbiologiques, au service du contrôle de la qualité de l’eau.'),
	),
	array(
		'file'  => '',
		'initials' => 'KS',
		'name'  => 'Kum Solange Mbong',
		'chip'  => $t('Solar energy', 'Énergie solaire'),
		'role'  => $t('Environmental engineer · Solar energy', 'Ingénieure environnement · Énergie solaire'),
		'line'  => $t('Master in environmental engineering (University of Bamenda). Design and installation of solar systems.', 'Master en génie de l’environnement (Université de Bamenda). Conception et installation de systèmes solaires.'),
	),
);

// Curated field gallery — strongest loaded works photos for international scan.
$field_shots = array(
	array('field-solar-roof-install.jpg', $t('Solar installation on a corrugated roof', 'Installation solaire sur toiture')),
	array('field-solar-crew.jpg', $t('R&D crew preparing solar panels on site', 'Équipe R&D préparant des panneaux solaires sur site')),
	array('field-sanitation-block.jpg', $t('Completed community latrine block', 'Bloc de latrines communautaires achevé')),
	array('field-latrines-femme-medair.jpg', $t('Completed sanitation block with programme signage', 'Bloc sanitaire achevé avec signalétique de programme')),
	array('field-handwash-station.jpg', $t('Handwashing station at a sanitation site', 'Station de lavage des mains sur un site sanitaire')),
	array('field-works-detail.jpg', $t('On-site civil works in progress', 'Travaux civils en cours sur site')),
	array('field-solar-array.jpg', $t('Solar array install in progress', 'Champ solaire en cours d’installation')),
	array('field-site-overview.jpg', $t('Site overview of water infrastructure works', 'Vue d’ensemble d’ouvrages hydrauliques')),
	array('labo-equipe-analyse.jpg', $t('Laboratory team reviewing analysis results', 'Équipe du laboratoire échangeant sur des résultats')),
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
					<p class="rd-land__sub"><?php echo $e('Water, sanitation and energy — design, lab, training and supply under one roof.', 'Eau, assainissement et énergie — conception, labo, formation et fourniture sous le même toit.'); ?></p>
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
				<?php
				// Yellow-underline marks with popovers — hero tagline only (company slogan).
				$hero_mark = function ($word, $tip) {
					return '<button type="button" class="rd-mark rd-mark--tip" aria-expanded="false">'
						. '<span class="rd-mark__word">' . esc_html($word) . '</span>'
						. '<span class="rd-mark__tip" role="tooltip">' . esc_html($tip) . '</span>'
						. '</button>';
				};
				?>
				<?php if ($fr) : ?>
					<p class="rd-land__tagline">La <?php echo $hero_mark('rigueur', 'De l’étude au contrôle — nous vérifions les méthodes avant de certifier les résultats.'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> de l’étude, la <?php echo $hero_mark('solidité', 'Des ouvrages livrés pour durer : construits, essayés et assumés sur le terrain.'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> de l’ouvrage.</p>
				<?php else : ?>
					<p class="rd-land__tagline">The <?php echo $hero_mark('rigour', 'From study to supervision — we verify methods before we certify results.'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> of study, the <?php echo $hero_mark('solidity', 'Works handed over to last: built, tested and accountable in the field.'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> of the works.</p>
				<?php endif; ?>
			</div>
		</div>
		<?php
		$hero_slides = array(
			array(
				'file' => 'hero-ingenieur-inspection.jpg',
				'cap'  => $t('Water treatment unit check', 'Contrôle d’une unité de traitement d’eau'),
				'alt'  => $t('R&D engineer in PPE inspecting a water treatment unit', 'Ingénieur R&D, casque et gilet, contrôlant une unité de traitement d’eau'),
			),
			array(
				'file' => 'tableau-commande-rd.jpg',
				'cap'  => $t('Control panel setup', 'Paramétrage du tableau de commande'),
				'alt'  => $t('Technician configuring a control screen in company PPE', 'Technicien R&D paramétrant un écran de commande'),
			),
			array(
				'file' => 'travaux-reservoir.jpg',
				'cap'  => $t('Stainless reservoir assembly', 'Montage des réservoirs inox'),
				'alt'  => $t('Technician fitting the lid of a stainless reservoir', 'Technicien montant le couvercle d’un réservoir inox'),
			),
			array(
				'file' => 'reglage-filtration-membranaire.jpg',
				'cap'  => $t('Membrane filtration setup', 'Réglage de la filtration membranaire'),
				'alt'  => $t('Technician adjusting valves on a membrane filtration unit', 'Technicien réglant les vannes d’une unité de filtration membranaire'),
			),
			array(
				'file' => 'bureau-etudes-controle.jpg',
				'cap'  => $t('Pre-commissioning checks', 'Vérification avant mise en service'),
				'alt'  => $t('Engineer checking a filtration installation with a control notebook', 'Ingénieur vérifiant une installation de filtration, carnet de contrôle en main'),
			),
			array(
				'file' => 'pollution-analyse-echantillon.jpg',
				'cap'  => $t('Pollution control: effluent analysis', 'Contrôle de la pollution : analyse d’effluents'),
				'alt'  => $t('Technician in protective gear analysing an effluent sample', 'Technicienne en tenue de protection analysant un échantillon d’effluent'),
			),
			array(
				'file' => 'labo-equipe-analyse.jpg',
				'cap'  => $t('In the lab: reviewing results', 'Au laboratoire : revue des résultats d’analyse'),
				'alt'  => $t('Two lab team members reviewing results', 'Deux membres de l’équipe en blouse de laboratoire échangeant sur des résultats'),
			),
			array(
				'file' => 'terrain-filtres-charbon.jpg',
				'cap'  => $t('Activated-carbon filtration', 'Filtration au charbon actif'),
				'alt'  => $t('Activated-carbon cartridges in a stainless filter', 'Cartouches de filtration au charbon actif dans un filtre inox'),
			),
			array(
				'file' => 'terrain-equipe-rd.jpg',
				'cap'  => $t('Equipped and trained teams', 'Des équipes équipées et formées'),
				'alt'  => $t('R&D Engineering Solutions team member in PPE', 'Membre de l’équipe R&D Engineering Solutions en tenue de sécurité'),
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
			<?php $head('01', $t('Two aspects, one engineering standard', 'Deux métiers, une même exigence d’ingénierie'), $t('Trust us with engineering, works — or both, on separate projects.', 'Confiez-nous l’ingénierie, les travaux — ou les deux, sur des projets distincts.')); ?>
			<div class="rd-metiers">
				<article class="rd-metier">
					<figure class="rd-metier__pic"><?php echo $site_img('bureau-etudes-controle.jpg', $t('Engineer checking a filtration installation with a control notebook', 'Ingénieur vérifiant une installation de filtration, carnet de contrôle en main'), 'rd-metier__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
					<p class="rd-metier__badge"><?php echo $e('Engineering office', 'Bureau d’études'); ?></p>
					<h3><?php echo $e('Independent engineering project supervision', 'Ingénierie et conseil'); ?></h3>
					<p><?php echo $e('Independent engineering made accessible to you — from the first study to project handover.', 'Une ingénierie indépendante à vos côtés — de la première étude à la réception des travaux.'); ?></p>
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
					<figure class="rd-metier__pic"><?php echo $site_img('travaux-reservoir.jpg', $t('Technician fitting the lid of a stainless reservoir', 'Technicien montant le couvercle d’un réservoir inox'), 'rd-metier__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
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
				<div class="rd-pair__item rd-pair__item--media">
					<figure class="rd-pair__pic"><?php echo $site_img('labo-protocoles-prelevement.jpg', $t('Lab team reviewing sampling protocols', 'Équipe du laboratoire consultant les protocoles de prélèvement'), 'rd-pair__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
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
			<div class="rd-band__statements">
				<p class="rd-band__mission"><strong><?php echo $e('Vision', 'Vision'); ?>.</strong> <?php echo $e('To be the reference engineering partner in Africa for water, sanitation and energy — works designed with rigour and built to last.', 'Être le partenaire d’ingénierie de référence en Afrique pour l’eau, l’assainissement et l’énergie, avec des ouvrages conçus avec rigueur et bâtis pour durer.'); ?></p>
				<p class="rd-band__mission"><strong><?php echo $e('Mission', 'Mission'); ?>.</strong> <?php echo $e('Support governments, NGOs, companies and communities from study through delivery — with integrity, technical excellence and respect for people and the environment.', 'Accompagner les gouvernements, les ONG, les entreprises et les communautés, de l’étude à la réalisation, avec intégrité, excellence technique et respect des personnes et de l’environnement.'); ?></p>
			</div>
			<ul class="rd-values" aria-label="<?php echo esc_attr($t('Our values', 'Nos valeurs')); ?>">
				<?php foreach ($values as $val) : ?>
					<li><strong><?php echo esc_html($val[0]); ?></strong><span><?php echo esc_html($val[1]); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<p><a class="rd-btn rd-land__primary rd-btn--ico" href="<?php echo esc_attr($experts_url); ?>"><?php echo rd_icon('users', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Meet our experts', 'Rencontrer nos experts'); ?></span></a></p>
		</div>
	</section>

	<section class="rd-section rd-reveal" id="sectors">
		<div class="rd-container">
			<?php $head('02', $t('Sectors', 'Secteurs'), $t('Our areas of intervention', 'Nos domaines d’intervention')); ?>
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
			<?php $head('03', $t('How to work with us', 'Comment travailler avec nous'), $t('Entrust any of these roles to us.', 'Choisissez le rôle que vous nous confiez.')); ?>
			<div class="rd-paths">
				<article class="rd-path">
					<h3><?php echo $e('As an engineering firm', 'Comme bureau d’études'); ?></h3>
					<ol class="rd-path__steps">
						<?php foreach ($bureau_path as $step) : ?>
							<li><?php echo esc_html($step); ?></li>
						<?php endforeach; ?>
					</ol>
					<p><?php echo $e('For public institutions, donors and NGOs that need technical control independent of the contractor.', 'Pour les institutions publiques, bailleurs et ONG qui ont besoin d’un contrôle technique indépendant de l’entreprise.'); ?></p>
				</article>
				<article class="rd-path">
					<h3><?php echo $e('As a project contractor', 'Comme entreprise de travaux'); ?></h3>
					<ol class="rd-path__steps">
						<?php foreach ($works_path as $step) : ?>
							<li><?php echo esc_html($step); ?></li>
						<?php endforeach; ?>
					</ol>
					<p><?php echo $e('For clients who already have designs (or need design-builds) and need compliant works.', 'Pour les clients qui disposent de plans (ou souhaitent une conception-réalisation) et veulent un ouvrage conforme.'); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section class="rd-section rd-reveal" id="projects">
		<div class="rd-container">
			<?php $head('04', $t('References · Hydraulics', 'Références · Hydraulique'), $t('Hydraulics specialists, proven in Africa’s most demanding contexts.', 'Spécialistes de l’hydraulique, éprouvés dans les contextes les plus exigeants d’Afrique.')); ?>
			<p class="rd-land__lead"><?php echo $e('Hydraulics is our core trade. Leadership brings more than ten years of water, sanitation and hydraulic infrastructure programmes for international humanitarian and development organisations — in conflict zones, disaster-exposed regions and fast-growing cities.', 'L’hydraulique est notre cœur de métier. Notre direction cumule plus de dix ans de programmes d’eau, d’assainissement et d’infrastructures hydrauliques pour des organisations humanitaires et de développement internationales — en zones de conflit, en régions exposées aux catastrophes et dans des villes en forte croissance.'); ?></p>
			<ul class="rd-refs rd-refs--cases">
				<?php foreach ($projects as $i => $p) : ?>
					<li class="rd-reveal" style="--rd-stagger: <?php echo (int) $i; ?>">
						<?php if (!empty($p['file'])) : ?>
							<figure class="rd-refs__pic">
								<?php echo $site_img($p['file'], $p['title'], 'rd-refs__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</figure>
						<?php endif; ?>
						<div class="rd-refs__body">
							<p class="rd-refs__tag"><?php echo esc_html($p['tag']); ?></p>
							<h3><?php echo esc_html($p['title']); ?></h3>
							<p><?php echo esc_html($p['scope']); ?></p>
							<?php if (!empty($p['result'])) : ?>
								<p class="rd-refs__result"><?php echo esc_html($p['result']); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="rd-recent">
				<h3><?php echo $e('Recent interventions in Cameroon', 'Interventions récentes au Cameroun'); ?></h3>
				<ul class="rd-refs rd-refs--recent rd-refs--cases">
					<?php foreach ($recent as $i => $p) : ?>
						<li class="rd-reveal" style="--rd-stagger: <?php echo (int) $i; ?>">
							<?php if (!empty($p['file'])) : ?>
								<figure class="rd-refs__pic">
									<?php echo $site_img($p['file'], $p['title'], 'rd-refs__img'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</figure>
							<?php endif; ?>
							<div class="rd-refs__body">
								<p class="rd-refs__tag"><?php echo esc_html($p['tag']); ?></p>
								<h4><?php echo esc_html($p['title']); ?></h4>
								<p><?php echo esc_html($p['scope']); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php
			$shot_tiles = '';
			foreach ($field_shots as $shot) {
				$img = $site_img($shot[0], $shot[1], 'rd-shots__img');
				if ('' === $img) {
					continue;
				}
				$shot_tiles .= '<li><figure class="rd-marquee__shot">' . $img . '<figcaption>' . esc_html($shot[1]) . '</figcaption></figure></li>';
			}
			?>
			<?php if ($shot_tiles) : ?>
				<div class="rd-shots-marquee">
					<input type="checkbox" id="rd-shots-marquee-pause" class="rd-marquee__toggle" aria-controls="rd-field-marquee">
					<div class="rd-shots-marquee__head">
						<p class="rd-shots-marquee__label"><?php echo $e('Teams in the field', 'Nos équipes en action'); ?></p>
						<label for="rd-shots-marquee-pause" class="rd-marquee__btn">
							<span class="rd-marquee__off"><?php echo $e('Pause scrolling', 'Mettre en pause'); ?></span>
							<span class="rd-marquee__on"><?php echo $e('Resume scrolling', 'Reprendre le défilement'); ?></span>
						</label>
					</div>
					<div class="rd-marquee rd-marquee--shots" id="rd-field-marquee">
						<ul class="rd-marquee__track" aria-label="<?php echo esc_attr($t('Teams in the field', 'Nos équipes en action')); ?>">
							<?php echo $shot_tiles; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo str_replace('<li>', '<li aria-hidden="true">', $shot_tiles); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</ul>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="rd-section rd-section--mist rd-reveal" id="experts">
		<div class="rd-container">
			<?php $head('05', $t('Experts', 'Experts'), $t('The engineers behind every work.', 'Les ingénieurs derrière chaque ouvrage.')); ?>
			<div class="rd-experts" data-rd-experts aria-roledescription="<?php echo esc_attr($t('carousel', 'carrousel')); ?>" aria-label="<?php echo esc_attr($t('Team experts', 'Experts de l’équipe')); ?>">
				<div class="rd-experts__stage">
					<?php foreach ($experts as $i => $ex) : ?>
						<article
							class="rd-experts__slide<?php echo 0 === (int) $i ? ' is-active' : ''; ?>"
							data-rd-experts-slide
							aria-hidden="<?php echo 0 === (int) $i ? 'false' : 'true'; ?>"
							aria-label="<?php echo esc_attr(sprintf($t('Expert %1$d of %2$d', 'Expert %1$d sur %2$d'), $i + 1, count($experts))); ?>"
						>
							<figure class="rd-experts__pic">
								<?php if (!empty($ex['file'])) : ?>
									<?php
									$focus = isset($ex['focus']) ? $ex['focus'] : '50% 18%';
									$img = $site_img($ex['file'], $t('Portrait of ', 'Portrait de ') . $ex['name'], 'rd-experts__img');
									$img = str_replace(
										'class="rd-experts__img"',
										'class="rd-experts__img" style="object-position:' . esc_attr($focus) . '"',
										$img
									);
									if (0 === (int) $i) {
										$img = str_replace(' loading="lazy"', ' loading="eager"', $img);
									}
									echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
								<?php else : ?>
									<span class="rd-experts__initials" aria-hidden="true"><?php echo esc_html(isset($ex['initials']) ? $ex['initials'] : ''); ?></span>
								<?php endif; ?>
							</figure>
							<div class="rd-experts__copy">
								<h3 class="rd-experts__name"><?php echo esc_html($ex['name']); ?></h3>
								<p class="rd-experts__role"><?php echo esc_html($ex['role']); ?></p>
								<p class="rd-experts__line"><?php echo esc_html($ex['line']); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<div class="rd-experts__controls">
					<button type="button" class="rd-experts__arrow" data-rd-experts-prev aria-label="<?php echo esc_attr($t('Previous expert', 'Expert précédent')); ?>">
						<?php echo rd_icon('arrow', array('size' => 18, 'class' => 'rd-ico rd-experts__arrow-ico rd-experts__arrow-ico--prev')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<div class="rd-experts__dots" role="tablist" aria-label="<?php echo esc_attr($t('Choose an expert', 'Choisir un expert')); ?>">
						<?php foreach ($experts as $i => $ex) : ?>
							<button
								type="button"
								class="rd-experts__dot<?php echo 0 === (int) $i ? ' is-active' : ''; ?>"
								data-rd-experts-dot
								role="tab"
								aria-selected="<?php echo 0 === (int) $i ? 'true' : 'false'; ?>"
								aria-label="<?php echo esc_attr($ex['name']); ?>"
								tabindex="<?php echo 0 === (int) $i ? '0' : '-1'; ?>"
							></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="rd-experts__arrow" data-rd-experts-next aria-label="<?php echo esc_attr($t('Next expert', 'Expert suivant')); ?>">
						<?php echo rd_icon('arrow', array('size' => 18, 'class' => 'rd-ico rd-experts__arrow-ico')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
				<ul class="rd-experts__strip" role="list">
					<?php foreach ($experts as $i => $ex) : ?>
						<li>
							<button
								type="button"
								class="rd-experts__thumb<?php echo 0 === (int) $i ? ' is-active' : ''; ?>"
								data-rd-experts-thumb
								aria-current="<?php echo 0 === (int) $i ? 'true' : 'false'; ?>"
								aria-label="<?php echo esc_attr($ex['name'] . ' — ' . $ex['role']); ?>"
							>
								<span class="rd-experts__thumb-pic" aria-hidden="true">
									<?php if (!empty($ex['file'])) : ?>
										<?php
										$focus = isset($ex['focus']) ? $ex['focus'] : '50% 18%';
										$thumb = $site_img($ex['file'], '', 'rd-experts__thumb-img');
										$thumb = str_replace(
											'class="rd-experts__thumb-img"',
											'class="rd-experts__thumb-img" style="object-position:' . esc_attr($focus) . '"',
											$thumb
										);
										echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										?>
									<?php else : ?>
										<span class="rd-experts__thumb-initials"><?php echo esc_html(isset($ex['initials']) ? $ex['initials'] : ''); ?></span>
									<?php endif; ?>
								</span>
								<span class="rd-experts__thumb-text">
									<span class="rd-experts__thumb-name"><?php echo esc_html($ex['name']); ?></span>
									<span class="rd-experts__thumb-role"><?php echo esc_html(isset($ex['chip']) ? $ex['chip'] : $ex['role']); ?></span>
								</span>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<ul class="rd-expertise rd-expertise--light">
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
					<p class="rd-partners__note"><?php echo $e('Organisations named in the company profile — clients, collaborators and institutional counterparts.', 'Organisations citées dans le profil d’entreprise — clients, collaborateurs et contreparties institutionnelles.'); ?></p>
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
			<p><?php echo $e('Send us your terms of reference, tender or project idea. An engineer replies within one working day.', 'Envoyez-nous vos termes de référence, votre appel d’offres ou votre idée de projet. Un ingénieur vous répond sous un jour ouvrable.'); ?></p>
			<ul class="rd-land__facts" aria-label="<?php echo esc_attr($t('How we help', 'Comment nous aidons')); ?>">
				<li><?php echo rd_icon('doc', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Do you have a ToR or a tender? Say so in your message — we reply with technical and financial offer.', 'Vous avez des TDR ou un appel d’offres ? Précisez-le dans votre message — nous répondons par une offre technique et financière.'); ?></span></li>
				<li><?php echo rd_icon('pin', array('size' => 18)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $e('Based in Makepe, Douala 5e. We mobilise teams across Central, West and East Africa.', 'Basés à Makepe, Douala 5e. Nous mobilisons nos équipes en Afrique centrale, de l’Ouest et de l’Est.'); ?></span></li>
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
