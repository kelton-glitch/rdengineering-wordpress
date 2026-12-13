<?php
/**
 * Bilingual page content for the merged design (English and French built from one place, so the two stay in step).
 * Used by seed-pages.php (en) and seed-pages-fr.php (fr). Claims: only what BRIEF.md and the live site state.
 * Unknown facts are visible dashed "To be supplied" chips, never invented.
 * Owner instruction: "I wish to have the whole works ... use agents to do many alternatives and fight each one till you reach the best possible one".
 */

if (!defined('ABSPATH')) {
	exit;
}

/** Contact Form 7 forms (created once by title, then updated). kind = 'quote' | 'water'. Returns the form post ID. */
function rd_cf7_form($lang, $kind) {
	$fr = 'fr' === $lang;
	$titles = array(
		'quote' => $fr ? 'Demande de devis' : 'Quote request',
		'water' => $fr ? 'Demande d’analyse d’eau' : 'Water test request',
	);
	$title = $titles[$kind];
	$found = get_posts(array('post_type' => 'wpcf7_contact_form', 'title' => $title, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids'));
	$id = $found ? (int) $found[0] : wp_insert_post(array('post_type' => 'wpcf7_contact_form', 'post_status' => 'publish', 'post_title' => $title));
	$p = 'quote' === $kind ? 'q' : 'w';

	if ('quote' === $kind) {
		$form = $fr
			? '<div class="rd-form">'
			. '<p><label for="q-name">Nom complet *</label>[text* your-name id:q-name autocomplete:name]</p>'
			. '<p><label for="q-email">E-mail *</label>[email* your-email id:q-email autocomplete:email]</p>'
			. '<p><label for="q-phone">Téléphone ou WhatsApp</label>[tel your-phone id:q-phone autocomplete:tel]</p>'
			. '<p><label for="q-org">Organisation (facultatif)</label>[text organisation id:q-org autocomplete:organization]</p>'
			. '<p><label for="q-service">De quoi avez-vous besoin ? *</label>[select* service id:q-service "Services d’ingénierie" "Laboratoire d’analyse de l’eau" "Formation professionnelle" "Produits" "Autre"]</p>'
			. '<p><label for="q-msg">Décrivez votre projet *</label>[textarea* your-message id:q-msg]</p>'
			. '<p>[acceptance consent] J’accepte que RD Engineering Solution utilise ces informations pour répondre à ma demande. [/acceptance]</p>'
			. '<p>[submit "Envoyer la demande"]</p></div>'
			: '<div class="rd-form">'
			. '<p><label for="q-name">Full name *</label>[text* your-name id:q-name autocomplete:name]</p>'
			. '<p><label for="q-email">Email *</label>[email* your-email id:q-email autocomplete:email]</p>'
			. '<p><label for="q-phone">Phone or WhatsApp</label>[tel your-phone id:q-phone autocomplete:tel]</p>'
			. '<p><label for="q-org">Organisation (optional)</label>[text organisation id:q-org autocomplete:organization]</p>'
			. '<p><label for="q-service">What do you need? *</label>[select* service id:q-service "Engineering services" "Water laboratory" "Professional training" "Products" "Something else"]</p>'
			. '<p><label for="q-msg">Tell us about your project *</label>[textarea* your-message id:q-msg]</p>'
			. '<p>[acceptance consent] I agree that RD Engineering Solution may use these details to reply to my request. [/acceptance]</p>'
			. '<p>[submit "Send request"]</p></div>';
		$mail = array(
			'subject' => $fr ? '[Devis site web] [service] de [your-name]' : '[Website quote] [service] from [your-name]',
			'recipient' => 'services@rdengineeringsol.com',
			'body' => $fr
				? "Nom : [your-name]\nE-mail : [your-email]\nTéléphone : [your-phone]\nOrganisation : [organisation]\nService : [service]\n\nMessage :\n[your-message]\n\n-- Envoyé depuis le formulaire de devis du site (version française)"
				: "Name: [your-name]\nEmail: [your-email]\nPhone: [your-phone]\nOrganisation: [organisation]\nService: [service]\n\nMessage:\n[your-message]\n\n-- Sent from the website quote form",
		);
	} else {
		$form = $fr
			? '<div class="rd-form rd-form--compact">'
			. '<p><label for="w-name">Nom complet *</label>[text* your-name id:w-name autocomplete:name]</p>'
			. '<p><label for="w-email">E-mail *</label>[email* your-email id:w-email autocomplete:email]</p>'
			. '<p><label for="w-phone">Téléphone ou WhatsApp</label>[tel your-phone id:w-phone autocomplete:tel]</p>'
			. '<p><label for="w-source">Origine de l’eau *</label>[select* source id:w-source "Forage" "Puits" "Robinet" "Eau de surface" "Autre"]</p>'
			. '<p><label for="w-how">Échantillon *</label>[select* how id:w-how "J’apporterai l’échantillon au laboratoire" "Je souhaite un prélèvement sur site"]</p>'
			. '<p><label for="w-place">Lieu de l’eau (ville, quartier) *</label>[text* place id:w-place]</p>'
			. '<p><label for="w-msg">Motif de l’analyse et paramètres souhaités *</label>[textarea* your-message id:w-msg]</p>'
			. '<p>[acceptance consent] J’accepte que RD Engineering Solution utilise ces informations pour répondre à ma demande. [/acceptance]</p>'
			. '<p>[submit "Envoyer la demande d’analyse"]</p></div>'
			: '<div class="rd-form rd-form--compact">'
			. '<p><label for="w-name">Full name *</label>[text* your-name id:w-name autocomplete:name]</p>'
			. '<p><label for="w-email">Email *</label>[email* your-email id:w-email autocomplete:email]</p>'
			. '<p><label for="w-phone">Phone or WhatsApp</label>[tel your-phone id:w-phone autocomplete:tel]</p>'
			. '<p><label for="w-source">Where does the water come from? *</label>[select* source id:w-source "Borehole" "Well" "Tap" "Surface water" "Other"]</p>'
			. '<p><label for="w-how">Sample *</label>[select* how id:w-how "I will bring the sample to the laboratory" "I want on-site sampling"]</p>'
			. '<p><label for="w-place">Where is the water (town, area)? *</label>[text* place id:w-place]</p>'
			. '<p><label for="w-msg">Reason for testing and parameters you need *</label>[textarea* your-message id:w-msg]</p>'
			. '<p>[acceptance consent] I agree that RD Engineering Solution may use these details to reply to my request. [/acceptance]</p>'
			. '<p>[submit "Send test request"]</p></div>';
		$mail = array(
			'subject' => $fr ? '[Analyse d’eau] [source] de [your-name]' : '[Water test] [source] from [your-name]',
			'recipient' => 'rd_waterlab@rdengineeringsol.com',
			'body' => $fr
				? "Nom : [your-name]\nE-mail : [your-email]\nTéléphone : [your-phone]\nOrigine de l’eau : [source]\nÉchantillon : [how]\nLieu : [place]\n\nMotif et paramètres :\n[your-message]\n\n-- Envoyé depuis le formulaire d’analyse d’eau du site (version française)"
				: "Name: [your-name]\nEmail: [your-email]\nPhone: [your-phone]\nWater source: [source]\nSample: [how]\nLocation: [place]\n\nReason and parameters:\n[your-message]\n\n-- Sent from the website water test form",
		);
	}

	update_post_meta($id, '_form', wp_slash($form));
	update_post_meta($id, '_mail', wp_slash(array(
		'active' => true,
		'subject' => $mail['subject'],
		'sender' => 'RD Engineering Website <wordpress@rdengineeringsol.com>',
		'recipient' => $mail['recipient'],
		'body' => $mail['body'],
		'additional_headers' => 'Reply-To: [your-email]',
		'attachments' => '',
		'use_html' => false,
		'exclude_blank' => false,
	)));
	if ($fr) {
		update_post_meta($id, '_messages', wp_slash(array(
			'mail_sent_ok' => 'Merci pour votre message. Il a bien été envoyé.',
			'mail_sent_ng' => 'Une erreur s’est produite lors de l’envoi de votre message. Veuillez réessayer plus tard.',
			'validation_error' => 'Un ou plusieurs champs contiennent une erreur. Veuillez vérifier et réessayer.',
			'spam' => 'Une erreur s’est produite lors de l’envoi de votre message. Veuillez réessayer plus tard.',
			'accept_terms' => 'Vous devez accepter les conditions avant d’envoyer votre message.',
			'invalid_required' => 'Ce champ est obligatoire.',
			'invalid_too_long' => 'Ce champ est trop long.',
			'invalid_too_short' => 'Ce champ est trop court.',
			'invalid_email' => 'L’adresse e-mail saisie n’est pas valide.',
			'invalid_url' => 'L’URL n’est pas valide.',
			'invalid_tel' => 'Le numéro de téléphone n’est pas valide.',
		)));
	}
	update_post_meta($id, '_locale', $fr ? 'fr_FR' : 'en_US');
	// Submit stays enabled; a missing consent tick is reported as an error instead of a dead grey button.
	update_post_meta($id, '_additional_settings', "acceptance_as_validation: on\n");
	return $id;
}

/**
 * Page bodies for one language. $img = image IDs keyed hero/engineering/laboratory/training/products/team/community.
 * Returns array(key => html) for: home, services, service children, tenders, contact, faq, privacy.
 */
function rd_pages_content($lang, array $img) {
	$fr = 'fr' === $lang;
	$x = function ($en, $frs) use ($fr) {
		return $fr ? $frs : $en;
	};
	$U = $fr ? array(
		'home' => '/fr/', 'services' => '/fr/nos-services/', 'eng' => '/fr/nos-services/services-ingenierie/', 'lab' => '/fr/nos-services/laboratoire-eau/',
		'training' => '/fr/nos-services/formation-professionnelle/', 'products' => '/fr/nos-services/produits/',
		'tenders' => '/fr/appels-d-offres/', 'contact' => '/fr/nous-contacter/', 'experts' => '/fr/#experts',
	) : array(
		'home' => '/', 'services' => '/services/', 'eng' => '/services/engineering-services/', 'lab' => '/services/water-laboratory/',
		'training' => '/services/professional-training/', 'products' => '/services/products/',
		'tenders' => '/tenders/', 'contact' => '/contact/', 'experts' => '/#experts',
	);
	$tel = 'tel:+237655900902';
	$wa = 'https://wa.me/237655900902';
	$phone = '+237 655 900 902';
	$phoneAlt = '+237 695 981 047';
	$subjQuote = $x('Quote%20request', 'Demande%20de%20devis');
	$tbs = $x('To be supplied', 'À fournir');
	$tbc = $x('To be confirmed', 'À confirmer');
	$sample = $x('Sample', 'Exemple');
	$waNote = $x('WhatsApp on the main line; reply within one working day.', 'WhatsApp sur la ligne principale ; réponse sous un jour ouvrable.');
	$GLOBALS['rd_sample'] = $sample;
	$GLOBALS['rd_work_with'] = $x('Work with us', 'Travaillons ensemble');
	$GLOBALS['rd_todo'] = $x('To be completed:', 'À compléter :');
	$GLOBALS['rd_caption'] = $x('Illustrative image', 'Image d’illustration');
	$sampleNote = $x(
		'Facts below come from the company profile (December 2026). Ask by email for documents not yet published as downloads.',
		'Les faits ci-dessous viennent du profil d’entreprise (décembre 2026). Demandez par e-mail les pièces non encore publiées en téléchargement.'
	);
	$heroMedia = function ($id, $fallbackCap, $real = true) use ($x) {
		if ($id) {
			$cap = $real ? '' : $x('Illustrative image', 'Image d’illustration');
			return rd_img($id, 'rd-page-hero__media', $cap, 'large', 'sizes="(max-width: 899px) 92vw, 38vw" loading="eager" decoding="async"');
		}
		return rd_media_slot($fallbackCap);
	};
	$mail = function ($addr, $label = '') {
		return '<a href="mailto:' . $addr . '@rdengineeringsol.com">' . ($label ? $label : $addr . '@rdengineeringsol.com') . '</a>';
	};
	$hoursShort = $x('Mon to Fri, 9:00 to 18:00; Saturday by appointment', 'Du lundi au vendredi, de 9h à 18h ; samedi sur rendez-vous');
	$base = $x('Makepe, Douala 5e, Cameroon', 'Makepe, Douala 5e, Cameroun');
	$niu = 'M122518240901Y';
	$labOrder = $x('Order no. 000479/A/MINMIDT/SG/DDQ of 1 December 2026', 'Arrêté n° 000479/A/MINMIDT/SG/DDQ du 1er décembre 2026');
	$legalName = 'R&D Engineering Solutions SARL';

	// Primary action is the only filled blue button. Call and WhatsApp are outline, and desktop-only in the hero (the phone dock holds them).
	$heroBtns = rd_btns(array(
		array($x('Request a quote', 'Demander un devis'), $U['contact']),
		array($x('Call', 'Appeler') . ' ' . $phone, $tel, true, 'rd-desk-only'),
		array('WhatsApp', $wa, true, 'rd-desk-only'),
	)) . rd_p($waNote, 'rd-note');
	$closeBtns = rd_btns(array(
		array($x('Request a quote', 'Demander un devis'), $U['contact']),
		array($x('Call', 'Appeler') . ' ' . $phone, $tel, true),
		array('WhatsApp', $wa, true),
	)) . rd_p($waNote, 'rd-note');

	$emails = rd_ulc(array(
		'<span>' . $x('Engineering', 'Ingénierie') . '</span>' . $mail('services'),
		'<span>' . $x('Laboratory', 'Laboratoire') . '</span>' . $mail('rd_waterlab'),
		'<span>' . $x('Training', 'Formation') . '</span>' . $mail('training'),
		'<span>' . $x('Products', 'Produits') . '</span>' . $mail('products'),
	), 'rd-contacts');

	// Supplier due-diligence file: ONE compact list, one chip per row. Known PDF facts are shown; the rest stay gaps.
	$askDocs = $x('Request by email', 'Demander par e-mail');
	$fileRows = array(
		array($x('Legal name', 'Raison sociale'), $legalName),
		array($x('Tax identification number (NIU)', 'Numéro d’identification unique (NIU)'), $niu),
		array($x('Company registration certificate (RCCM scan)', 'Certificat d’immatriculation (scan RCCM)'), $tbs),
		array($x('UNGM registration', 'Enregistrement UNGM'), $tbc),
		array($x('Laboratory accreditation (MINMIDT)', 'Accréditation du laboratoire (MINMIDT)'), $labOrder),
		array($x('Professional certifications and team CVs', 'Certifications professionnelles et CV de l’équipe'), $x('Named team on the home page; full CVs on request', 'Équipe nommée sur l’accueil ; CV complets sur demande')),
		array($x('Client references and past project sheets', 'Références clients et fiches de projets réalisés'), $x('Recent interventions listed; full sheets on request', 'Interventions récentes listées ; fiches complètes sur demande')),
		array($x('Anti-corruption policy', 'Politique anti-corruption'), $tbs),
		array($x('Conflict-of-interest policy', 'Politique sur les conflits d’intérêts'), $tbs),
		array($x('Warranty terms for works and products', 'Conditions de garantie des travaux et des produits'), $x('To be defined', 'À définir')),
		array($x('Written after-sales and maintenance terms', 'Conditions écrites de service après-vente et de maintenance'), $tbs),
		array($x('Insurance and financial statements', 'Assurances et états financiers'), $tbs),
	);
	$fileBlock = rd_file($fileRows)
		. rd_p($x('The company profile (December 2026) is available on request by email. Ask for any missing scan or policy and it will be sent when ready.', 'Le profil d’entreprise (décembre 2026) est disponible sur demande par e-mail. Demandez tout scan ou politique manquant : il sera envoyé dès qu’il sera prêt.'), 'rd-note')
		. rd_btns(array(
			array($x('Ask for the supplier documents', 'Demander les documents fournisseur'), 'mailto:services@rdengineeringsol.com?subject=' . $x('Supplier%20documents%20request', 'Demande%20de%20documents%20fournisseur'), true),
			array($x('Request the company profile', 'Demander le profil d’entreprise'), 'mailto:services@rdengineeringsol.com?subject=' . $x('Company%20profile%20request', 'Demande%20de%20profil%20d%27entreprise'), true),
		));

	$slots = rd_slots($x('Project', 'Projet'), array($x('Location', 'Lieu'), $x('Scope', 'Périmètre'), $x('Measured result and its source', 'Résultat mesuré et sa source')), $tbs);

	/* ---------------------------------------------------------------- service cards */
	$cards = array(
		array($x('Engineering Services', 'Services d’ingénierie'),
			$x('Independent engineering office and works contractor for water, sanitation and energy — studies, design, supervision or construction, never both on the same project.', 'Bureau d’études indépendant et entreprise de travaux pour l’eau, l’assainissement et l’énergie — études, conception, contrôle ou construction, jamais les deux sur le même projet.'),
			$U['eng'], null, $img['engineering'],
			array($x('Hydraulic and energy studies', 'Études hydrauliques et énergétiques'), $x('Design, tender dossiers and works supervision', 'Conception, DAO et contrôle des travaux'), $x('Boreholes, networks, sanitation and solar works', 'Forages, réseaux, assainissement et travaux solaires'), $x('Design–build when you want one counterpart', 'Conception-réalisation si vous voulez un interlocuteur unique')),
			'engineering', rd_p($mail('services'), 'rd-card__mail')),
		array($x('Water Laboratory', 'Laboratoire d’analyse de l’eau'),
			$x('MINMIDT-approved pollution-control laboratory: physico-chemistry, microbiology, effluent monitoring, treatment advice and equipment supply.', 'Laboratoire de contrôle de pollution agréé MINMIDT : physico-chimie, microbiologie, suivi d’effluents, conseil en traitement et fourniture d’équipements.'),
			$U['lab'], $x('How water testing works', 'Comment fonctionnent les analyses'), $img['laboratory'], array(), 'laboratory', rd_p($mail('rd_waterlab'), 'rd-card__mail')),
		array($x('Professional Training', 'Formation professionnelle'),
			$x('Short, practical, certificating courses with Advanced WASH Africa (AWA) and RDWB — in Makepe, Douala, or online.', 'Formations courtes, pratiques et certifiantes avec Advanced WASH Africa (AWA) et RDWB — à Makepe, Douala, ou en ligne.'),
			$U['training'], null, $img['training'], array(), 'training', rd_p($mail('training'), 'rd-card__mail')),
		array($x('Products', 'Produits'),
			$x('Aquatabs, household and institutional filters, Mini RO (reverse osmosis), distilled water, plus reagents and field kits. Prices on request.', 'Aquatabs, filtres pour ménages et institutions, Mini RO (osmose inverse), eau distillée, plus réactifs et kits de terrain. Prix sur demande.'),
			$U['products'], null, $img['products'], array(), 'products', rd_p($mail('products'), 'rd-card__mail')),
	);
	$cardsPlain = $cards;
	foreach ($cardsPlain as $k => $c) {
		$cardsPlain[$k][6] = '';
	}

	$out = array();

	/* ---------------------------------------------------------------- HOME */
	$hero = rd_group(
		rd_group(
			rd_p($x('Water · Sanitation · Energy', 'Eau · Assainissement · Énergie'), 'rd-eyebrow') .
			rd_h($x('Engineering, water testing, training and products for water, sanitation and energy.', 'Ingénierie, analyse de l’eau, formation et produits pour l’eau, l’assainissement et l’énergie.'), 1) .
			rd_p($x('From Makepe, Douala 5e, Cameroon, for projects across Africa.', 'Depuis Makepe, Douala 5e, Cameroun, pour des projets partout en Afrique.'), 'rd-lead') .
			$heroBtns, 'rd-hero__text') .
		rd_facts($x('Company details', 'Informations sur l’entreprise'), array(
			array($x('Legal name', 'Dénomination'), 'RD Engineering Solution'),
			array($x('Base', 'Siège'), $base),
			array($x('Telephone', 'Téléphone'), '<a href="' . $tel . '">' . $phone . '</a>'),
			array($x('Hours', 'Horaires'), $hoursShort),
		)), 'rd-hero__grid');
	$home = rd_cover($img['hero'], $x('Illustration of an engineer with a clipboard kneeling at a hand-pump water point, with children and water containers nearby', 'Illustration : un ingénieur accroupi près d’un point d’eau à pompe manuelle, avec des enfants et des bidons d’eau à proximité'), $x('Illustrative image', 'Image d’illustration'), $hero);
	$home .= rd_section(
		rd_h($x('What do you need today?', 'De quoi avez-vous besoin ?'), 2, 'rd-choose-title') .
		rd_chooser(array(
			array($x('Engineering', 'Ingénierie'), $x('Design, build, maintain', 'Concevoir, construire, entretenir'), '#engineering'),
			array($x('Test my water', 'Analyser mon eau'), $x('Laboratory analysis', 'Laboratoire d’analyse'), '#laboratory'),
			array($x('Training', 'Formation'), $x('Courses and certificates', 'Cours et certificats'), '#training'),
			array($x('Products', 'Produits'), $x('Filters, solar, kits', 'Filtres, solaire, kits'), '#products'),
		)), false, 'rd-section--tight');
	$home .= rd_section(
		rd_head('01', $x('Four service lines', 'Quatre domaines d’activité'), $x('What we do, and who to write to', 'Ce que nous faisons, et à qui écrire'), $x('Each service line has its own contact address.', 'Chaque domaine d’activité a sa propre adresse e-mail.')) .
		rd_cards($cards), true, '', 'services');
	$home .= rd_section(
		rd_head('02', $x('One project, six stages', 'Un projet, six étapes'), $x('Where we fit in a water project', 'Notre place dans un projet d’eau'), $x('Use this to see which service line applies at each stage. Every project is different.', 'Servez-vous-en pour voir quel domaine d’activité intervient à chaque étape. Chaque projet est différent.')) .
		rd_stages(array(
			array($x('Advice and feasibility', 'Conseil et faisabilité'), $x('Consultancy and feasibility studies for water, sanitation and energy systems.', 'Conseil et études de faisabilité pour des systèmes d’eau, d’assainissement et d’énergie.'), array(array($x('Engineering', 'Ingénierie'), '#engineering'))),
			array($x('Test the water', 'Analyser l’eau'), $x('Laboratory analysis of the water, with on-site sampling available.', 'Analyses de laboratoire de l’eau, avec prélèvement sur site possible.'), array(array($x('Water Laboratory', 'Laboratoire'), $U['lab']))),
			array($x('Design the system', 'Concevoir le système'), $x('Design of water, sanitation and energy systems, with climate resilience planning and ESIAs.', 'Conception de systèmes d’eau, d’assainissement et d’énergie, avec planification de la résilience climatique et EIES.'), array(array($x('Engineering', 'Ingénierie'), '#engineering'))),
			array($x('Build and install', 'Construire et installer'), $x('Construction and supervision of water supply, sanitation facilities and renewable energy infrastructure.', 'Construction et supervision de systèmes d’approvisionnement en eau, d’installations sanitaires et d’infrastructures d’énergie renouvelable.'), array(array($x('Engineering', 'Ingénierie'), '#engineering'), array($x('Products', 'Produits'), '#products'))),
			array($x('Train people', 'Former les personnes'), $x('Technical courses for technicians and engineers, and community training on safe water, hygiene and sanitation.', 'Formations techniques pour techniciens et ingénieurs, et formation communautaire sur l’eau potable, l’hygiène et l’assainissement.'), array(array($x('Training', 'Formation'), '#training'))),
			array($x('Maintenance and support', 'Maintenance et assistance'), $x('Maintenance, plus distribution and after-sales support for products.', 'Maintenance, ainsi que distribution et service après-vente des produits.'), array(array($x('Engineering', 'Ingénierie'), '#engineering'), array($x('Products', 'Produits'), '#products'))),
		)), false, 'rd-section--stages', 'stages');
	$home .= rd_section(
		rd_head('03', $x('Project record', 'Références de projets'), $x('Projects will be shown like this', 'Les projets seront présentés ainsi'), $x('Each real project will get a location, a scope and a measured result with its source. Nothing is shown until it can be documented.', 'Chaque projet réel aura un lieu, un périmètre et un résultat mesuré avec sa source. Rien n’est affiché tant que cela ne peut pas être documenté.')) .
		$slots, true, '', 'projects');
	$home .= rd_section(
		rd_head('04', $x('For procurement teams', 'Pour les équipes achats'), $x('Supplier file: status of each item', 'Dossier fournisseur : état de chaque pièce'), $x('None of these documents is published yet. Ask for any of them by email and it will be supplied when available.', 'Aucune de ces pièces n’est encore publiée. Demandez-les par e-mail : elles seront fournies dès qu’elles seront disponibles.')) .
		$fileBlock, false, '', 'file');
	$home .= rd_section(
		rd_p($x('Work with us', 'Travaillons ensemble'), 'rd-eyebrow') .
		rd_h($x('Tell us about your project', 'Parlez-nous de votre projet'), 2) .
		rd_p($x('NGOs, municipalities, government agencies, companies, individuals, students and technicians are welcome. Say what you need, where the project is and who it is for.', 'ONG, municipalités, administrations, entreprises, particuliers, étudiants et techniciens sont les bienvenus. Indiquez ce dont vous avez besoin, où se trouve le projet et à qui il s’adresse.')) .
		$closeBtns . $emails .
		rd_p($base . '. ' . $hoursShort . '.', 'rd-note'), true, 'rd-section--close', 'contact');
	$out['home'] = $home;

	/* ---------------------------------------------------------------- SERVICES */
	$out['services'] = rd_page_hero(
			$x('Services', 'Services'),
			$x('Our services', 'Nos services'),
			$x('Four service lines. Tell us what you need and we will propose the right approach.', 'Quatre domaines d’activité. Dites-nous ce dont vous avez besoin et nous vous proposerons la bonne approche.'),
			$closeBtns
		) .
		rd_section(rd_cards($cardsPlain, 2) . rd_p($sampleNote, 'rd-note'), true) .
		rd_page_close(
			$x('Not sure where to start?', 'Vous ne savez pas par où commencer ?'),
			$x('Describe your project and we will reply with next steps. Every project is different.', 'Décrivez votre projet et nous vous répondrons avec les prochaines étapes. Chaque projet est différent.'),
			$closeBtns
		);

	/* ---------------------------------------------------------------- ENGINEERING (Ingerop-style scope + placeholders) */
	$engBtns = rd_btns(array(
		array($x('Request a quote', 'Demander un devis'), $U['contact']),
		array($x('Call', 'Appeler') . ' ' . $phone, $tel, true, 'rd-desk-only'),
		array('WhatsApp', $wa, true, 'rd-desk-only'),
	)) . rd_p($waNote, 'rd-note');
	$eng = rd_page_hero(
		$x('Services · Engineering', 'Services · Ingénierie'),
		$x('Engineering Services', 'Services d’ingénierie'),
		$x('Two lines under one engineering standard: independent studies and design, or works and construction — never both on the same project.', 'Deux métiers, une même exigence d’ingénierie : études et conception indépendantes, ou travaux et construction — jamais les deux sur le même projet.'),
		$engBtns,
		$heroMedia(isset($img['engineering']) ? $img['engineering'] : 0, $x('Field / works photo to be supplied', 'Photo de chantier à fournir'))
	);
	$eng .= rd_section(
		rd_head('01', $x('Who this is for', 'Pour qui'), $x('Buyers who need a clear engineering desk', 'Acheteurs qui ont besoin d’un bureau d’ingénierie clair'), $x('Governments, municipalities, NGOs, donors, companies and communities that must scope or build water, sanitation and energy works in Cameroon and across Africa.', 'Gouvernements, municipalités, ONG, bailleurs, entreprises et communautés qui doivent cadrer ou réaliser des ouvrages d’eau, d’assainissement et d’énergie au Cameroun et en Afrique.')) .
		rd_p($x('Independence rule: on each project you choose our role — engineering office or works contractor. We never supervise or take over our own works.', 'Règle d’indépendance : sur chaque projet, vous choisissez notre rôle — bureau d’études ou entreprise de travaux. Nous ne contrôlons ni ne réceptionnons jamais nos propres ouvrages.'), 'rd-note'));
	$eng .= rd_section(
		rd_head('02', $x('Scope of work', 'Périmètre'), $x('Engineering office and works', 'Bureau d’études et travaux'), $x('Deliverables match the company profile: study reports, drawings, bills of quantities, progress reports and as-built files.', 'Les livrables suivent le profil d’entreprise : rapports d’étude, plans, devis, rapports d’avancement et dossiers des ouvrages exécutés.')) .
		rd_scope_grid(
			$x('Engineering office', 'Bureau d’études'),
			array(
				$x('Hydraulic and energy studies: feasibility, hydrogeology, geophysics, energy needs and solar potential', 'Études hydrauliques et énergétiques : faisabilité, hydrogéologie, géophysique, besoins énergétiques et potentiel solaire'),
				$x('Design: water networks, pumping, treatment, PV and hybrid systems — drawings, specs and BoQs', 'Conception : réseaux d’eau, pompage, traitement, PV et hybrides — plans, spécifications et devis'),
				$x('Tender dossiers (DAO) and technical bid evaluation', 'Dossiers d’appel d’offres (DAO) et évaluation technique des offres'),
				$x('Works supervision: quality control, progress reporting, handover', 'Contrôle des travaux : maîtrise d’œuvre, contrôle qualité, réception'),
				$x('Assessments and audits: diagnostics and costed rehabilitation plans', 'Évaluations et audits : diagnostics et plans de réhabilitation chiffrés'),
			),
			$x('Works and construction', 'Travaux et construction'),
			array(
				$x('Borehole drilling, development, pump installation and rehabilitation', 'Foration, développement, installation de pompes et réhabilitation de forages'),
				$x('Water supply: storage, distribution networks, kiosks and treatment units', 'Adduction d’eau : stockage, réseaux, kiosques et unités de traitement'),
				$x('Sanitation: latrines, septic tanks, handwashing and drainage', 'Assainissement : latrines, fosses septiques, lave-mains et drainage'),
				$x('Solar and energy: solar pumping, PV and hybrid power', 'Solaire et énergie : pompage solaire, photovoltaïque et alimentation hybride'),
				$x('Design–build: one contract from design to commissioning', 'Conception-réalisation : un seul contrat de la conception à la mise en service'),
			)
		), true);
	$eng .= rd_section(
		rd_head('03', $x('Recent interventions', 'Interventions récentes'), $x('Documented work in Cameroon (2026)', 'Travaux documentés au Cameroun (2026)'), $x('Short sheets from the company profile. Full project packs on request.', 'Fiches courtes du profil d’entreprise. Dossiers complets sur demande.')) .
		rd_group(
			rd_group(
				rd_p('<strong>' . $x('Limbe · November 2026', 'Limbé · novembre 2026') . '</strong>') .
				rd_p($x('Water treatment installation: cartridge replacement and water analysis.', 'Installation de traitement d’eau : remplacement de cartouches et analyse de l’eau.')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>' . $x('Douala 3e · December 2026', 'Douala 3e · décembre 2026') . '</strong>') .
				rd_p($x('Technical assessment of three boreholes before rehabilitation in a public facility.', 'Évaluation technique de trois forages avant réhabilitation, dans un établissement public.')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>' . $x('Douala-Bonabéri · 2026', 'Douala-Bonabéri · 2026') . '</strong>') .
				rd_p($x('Effluent water analysis for a client in the port zone.', 'Analyse de rejets d’eau pour un client de la zone portuaire.')),
				'rd-slot'
			),
			'rd-slots'
		) .
		rd_site_shots(array(
			array('field-solar-roof-install.jpg', $x('Solar panel installation on a corrugated roof', 'Installation de panneaux solaires sur toiture')),
			array('field-solar-panel-lift.jpg', $x('Crew placing a solar panel on mounting rails', 'Équipe posant un panneau sur les rails')),
			array('field-latrines-femme-medair.jpg', $x('Sanitation block with MEDAIR / USAID signage', 'Bloc sanitaire avec signalétique MEDAIR / USAID')),
			array('field-sanitation-block.jpg', $x('Completed community latrine block', 'Bloc de latrines communautaires achevé')),
			array('field-site-infrastructure.jpg', $x('On-site infrastructure and monitoring works', 'Ouvrages et suivi sur site')),
			array('field-handwash-station.jpg', $x('Handwashing station at a sanitation site', 'Station de lavage des mains sur un site sanitaire')),
			array('field-solar-array.jpg', $x('Solar array install in progress', 'Champ solaire en cours d’installation')),
			array('field-community-works.jpg', $x('Community works intervention', 'Intervention de travaux communautaires')),
		), $x('Engineering and works in the field', 'Ingénierie et travaux sur le terrain'), 'rd-shots--page'));
	$eng .= rd_page_close(
		$x('Plan an engineering scope', 'Cadrez un périmètre d’ingénierie'),
		$x('Say what you need, where the site is, and who it is for. We reply from the engineering desk.', 'Indiquez le besoin, le site et le public. Nous répondons depuis le bureau d’ingénierie.'),
		$engBtns,
		rd_p($mail('services'), 'rd-note')
	);
	$out['engineering-services'] = $eng;

	/* ---------------------------------------------------------------- WATER LABORATORY */
	$labBtns = rd_btns(array(
		array($x('Request a water test', 'Demander une analyse d’eau'), '#water-test'),
		array($x('Call', 'Appeler') . ' ' . $phone, $tel, true, 'rd-desk-only'),
		array('WhatsApp', $wa, true, 'rd-desk-only'),
	)) . rd_p($waNote, 'rd-note');
	$lab = rd_page_hero(
		$x('Services · Water Laboratory', 'Services · Laboratoire d’analyse de l’eau'),
		$x('Water Laboratory', 'Laboratoire d’analyse de l’eau'),
		$x('MINMIDT-approved pollution-control laboratory in Makepe, Douala. Physico-chemistry, microbiology, effluent monitoring, treatment advice and equipment supply.', 'Laboratoire de contrôle de pollution agréé MINMIDT à Makepe, Douala. Physico-chimie, microbiologie, suivi d’effluents, conseil en traitement et fourniture d’équipements.'),
		$labBtns,
		$heroMedia(isset($img['laboratory']) ? $img['laboratory'] : 0, $x('Laboratory bench photo to be supplied', 'Photo de paillasse à fournir'))
	);
	$lab .= rd_section(
		rd_head('01', $x('Scope of testing', 'Périmètre d’analyse'), $x('Services provided and methods', 'Services fournis et méthodes'), $x('Each report compares results to applicable standards and recommends treatment when needed.', 'Chaque rapport compare les résultats aux normes applicables et recommande un traitement si nécessaire.')) .
		rd_scope_grid(
			$x('Services provided', 'Services fournis'),
			array(
				$x('Chemical analysis: pH, hardness, nitrates, heavy metals', 'Analyses chimiques : pH, dureté, nitrates, métaux lourds'),
				$x('Physical analysis: turbidity, TDS', 'Analyses physiques : turbidité, TDS'),
				$x('Microbiological analysis: E. coli', 'Analyses microbiologiques : E. coli'),
				$x('Pollution control: effluents and environmental monitoring', 'Contrôle de pollution : effluents et suivi environnemental'),
				$x('Treatment advice and installation support', 'Conseil en traitement et appui à l’installation'),
				$x('Supply of equipment and reagents', 'Fourniture d’équipements et de réactifs'),
				$x('On-site sampling on request', 'Prélèvement sur site sur demande'),
			),
			$x('Methods and skills', 'Méthodes et compétences'),
			array(
				$x('MINMIDT laboratory accreditation (order of 1 December 2026)', 'Agrément laboratoire MINMIDT (arrêté du 1er décembre 2026)'),
				$x('Cameroonian drinking-water standard NC 207:2018-03', 'Norme camerounaise de l’eau potable NC 207:2018-03'),
				$x('WHO Guidelines for drinking-water quality (4th ed., 2026 update)', 'Directives OMS pour la qualité de l’eau de boisson (4e éd., mise à jour 2026)'),
				$x('Sampling: ISO 5667 · ISO 19458', 'Prélèvement : ISO 5667 · ISO 19458'),
				$x('Physico-chemical and microbiological ISO methods (see register)', 'Méthodes ISO physico-chimiques et microbiologiques (voir registre)'),
			)
		));
	$labPhotoStrip = '';
	if (!empty($img['pollution1']) || !empty($img['pollution2']) || !empty($img['labProtocols'])) {
		$labPhotoStrip = rd_group(
			(!empty($img['pollution1']) ? rd_img($img['pollution1'], 'rd-shots__img', '', 'large', 'loading="lazy" decoding="async"') : '') .
			(!empty($img['pollution2']) ? rd_img($img['pollution2'], 'rd-shots__img', '', 'large', 'loading="lazy" decoding="async"') : '') .
			(!empty($img['labProtocols']) ? rd_img($img['labProtocols'], 'rd-shots__img', '', 'large', 'loading="lazy" decoding="async"') : ''),
			'rd-shots rd-shots--lab'
		);
	}
	$lab .= rd_section(
		rd_head('02', $x('What we test', 'Ce que nous analysons'), $x('Seven named parameters, three kinds of analysis', 'Sept paramètres nommés, trois types d’analyse'), $x('These are the parameters we list today. Need something that is not on this list? Ask.', 'Voici les paramètres que nous listons aujourd’hui. Vous avez besoin d’autre chose ? Demandez-nous.')) .
		rd_params(array(
			array('pH', $x('Chemical', 'Chimique')),
			array($x('Turbidity', 'Turbidité'), $x('Physical', 'Physique')),
			array($x('Total dissolved solids (TDS)', 'Solides dissous totaux (TDS)'), $x('Physical', 'Physique')),
			array($x('Hardness', 'Dureté'), $x('Chemical', 'Chimique')),
			array($x('Nitrates', 'Nitrates'), $x('Chemical', 'Chimique')),
			array($x('Heavy metals', 'Métaux lourds'), $x('Chemical', 'Chimique')),
			array('E. coli', $x('Microbiological', 'Microbiologique')),
		)) . $labPhotoStrip .
		rd_p($x('Applicable standards and method sheets are listed below — ask for copies by email.', 'Les normes applicables et fiches méthodes sont listées ci-dessous — demandez les copies par e-mail.'), 'rd-note'), true);
	$ask = function ($subj, $label) {
		return '<a href="mailto:rd_waterlab@rdengineeringsol.com?subject=' . $subj . '">' . $label . '</a>';
	};
	$lab .= rd_section(
		rd_head('03', $x('Standards register', 'Registre des normes'), $x('Accreditation, standards and methods', 'Agrément, normes et méthodes'), $x('Ask for any scan, limit values or method sheet by email.', 'Demandez tout scan, valeurs limites ou fiche méthode par e-mail.')) .
		rd_file(array(
			array(
				$x('Laboratory accreditation (MINMIDT)', 'Agrément du laboratoire (MINMIDT)'),
				$labOrder,
				$ask('Request%3A%20accreditation', $x('Request a copy', 'Demander une copie')),
			),
			array(
				$x('Cameroonian drinking-water standard', 'Norme camerounaise de l’eau potable'),
				'NC 207:2018-03',
				$ask('Request%3A%20NC207%20limit%20values', $x('Request limit values', 'Demander les valeurs limites')),
			),
			array(
				$x('WHO Guidelines for drinking-water quality', 'Directives de l’OMS pour la qualité de l’eau de boisson'),
				$x('4th edition, 2026 update', '4e édition, mise à jour 2026'),
				$ask('Request%3A%20WHO%20guideline%20values', $x('Request guideline values', 'Demander les valeurs guides')),
			),
			array(
				$x('Sampling and sample preservation', 'Prélèvement et conservation des échantillons'),
				'ISO 5667 · ISO 19458',
				$ask('Request%3A%20sampling%20bottles%20guidance', $x('Request bottles and handling guidance', 'Demander les flacons et consignes')),
			),
			array(
				$x('Physico-chemical analyses', 'Analyses physico-chimiques'),
				'ISO 10523 · 7027-1 · 7888 · 6059 · 6332 · 7890-3',
				$ask('Request%3A%20physicochemical%20methods%20list', $x('Request the list', 'Demander la liste')),
			),
			array(
				$x('Microbiological analyses', 'Analyses microbiologiques'),
				'ISO 9308-1 · ISO 7899-2',
				$ask('Request%3A%20microbiological%20methods%20list', $x('Request the list', 'Demander la liste')),
			),
		), true));
	$lab .= rd_quote_band($x('We certify only what we have verified — and every report states the applicable standard.', 'Nous ne certifions que ce que nous avons vérifié — et chaque rapport cite la norme applicable.'));
	$lab .= rd_section(
		rd_head('04', $x('How it works', 'Comment ça se passe'), $x('Four steps, from first message to results', 'Quatre étapes, du premier message aux résultats')) .
		rd_ol(array(
			'<strong>' . $x('Tell us about your project', 'Parlez-nous de votre projet') . '</strong><span>' . $x('What water, where, and what it is for.', 'Quelle eau, où, et pour quel usage.') . '</span>',
			'<strong>' . $x('We propose a testing plan', 'Nous proposons un plan d’analyses') . '</strong><span>' . $x('You receive a proposal for your project.', 'Vous recevez une proposition pour votre projet.') . '</span>',
			'<strong>' . $x('Testing begins', 'Les analyses commencent') . '</strong><span>' . $x('Visit the laboratory in Makepe, or ask for on-site sampling.', 'Venez au laboratoire à Makepe, ou demandez un prélèvement sur site.') . '</span>',
			'<strong>' . $x('Reports are delivered', 'Remise des rapports') . '</strong><span>' . $x('You receive results compared to applicable standards, with treatment advice when needed.', 'Vous recevez des résultats comparés aux normes applicables, avec conseil de traitement si besoin.') . '</span>',
		), 'rd-steps'), true);
	$ytUrl = 'https://www.youtube.com/@rdengineeringsolutions';
	$lab .= rd_section(
		rd_head('05', $x('Submit a sample', 'Soumettre un échantillon'), $x('Before you write, have these ready', 'Avant de nous écrire, préparez ceci')) .
		rd_ulc(array(
			$x('Your name, organisation and a phone number.', 'Votre nom, votre organisation et un numéro de téléphone.'),
			$x('Where the water comes from (borehole, well, tap, surface water, other).', 'D’où vient l’eau (forage, puits, robinet, eau de surface, autre).'),
			$x('The reason for testing, and any parameters you already know you need.', 'Le motif de l’analyse et les paramètres dont vous savez déjà avoir besoin.'),
			$x('Whether you will bring the sample or want on-site sampling.', 'Si vous apporterez l’échantillon ou souhaitez un prélèvement sur site.'),
			$x('Any earlier reports you hold.', 'Les rapports antérieurs que vous détenez, le cas échéant.'),
		), 'rd-check') .
		rd_h($x('Watch how water testing works', 'Voir comment se passent les analyses'), 3) .
		rd_html(
			'<div class="rd-video">'
			. '<a class="rd-video__link" href="' . esc_url($ytUrl) . '" rel="noopener noreferrer" target="_blank">'
			. '<span class="rd-video__play" aria-hidden="true"></span>'
			. '<span class="rd-video__label">' . esc_html($x('Open our YouTube channel', 'Ouvrir notre chaîne YouTube')) . '</span>'
			. '<span class="rd-video__meta">youtube.com/@rdengineeringsolutions</span>'
			. '</a></div>'
		) .
		rd_p($x('Prefer to write? ', 'Vous préférez écrire ? ') . $mail('rd_waterlab') . ' &middot; ' . $x('Call', 'Appeler') . ' <a href="' . $tel . '">' . $phone . '</a>. ' . $hoursShort . '.', 'rd-note'), false, '', 'water-test');
	$out['water-laboratory'] = $lab;

	/* ---------------------------------------------------------------- TENDERS */
	$out['tenders'] = rd_page_hero(
			$x('For institutional buyers', 'Pour les acheteurs institutionnels'),
			$x('Tenders and procurement', 'Appels d’offres et marchés'),
			$x('Information for NGOs, public bodies and companies that need to qualify a supplier.', 'Informations pour les ONG, les organismes publics et les entreprises qui doivent qualifier un fournisseur.'),
			rd_btns(array(
				array($x('Ask for supplier documents', 'Demander les documents fournisseur'), 'mailto:services@rdengineeringsol.com?subject=' . $x('Supplier%20documents%20request', 'Demande%20de%20documents%20fournisseur')),
				array($x('Request a quote', 'Demander un devis'), $U['contact'], true),
			))
		) .
		rd_section(
			rd_h($x('Company details', 'Informations sur l’entreprise'), 2) .
			rd_ul(array(
				'<strong>' . $x('Legal name:', 'Raison sociale :') . '</strong> ' . $legalName,
				'<strong>' . $x('Base:', 'Siège :') . '</strong> ' . $base,
				'<strong>' . $x('NIU:', 'NIU :') . '</strong> ' . $niu,
				'<strong>' . $x('Telephone:', 'Téléphone :') . '</strong> <a href="' . $tel . '">' . $phone . '</a> · ' . $phoneAlt,
				'<strong>' . $x('Hours:', 'Horaires :') . '</strong> ' . $hoursShort,
				'<strong>' . $x('Working languages:', 'Langues de travail :') . '</strong> ' . $x('French, English and Swahili', 'Français, anglais et swahili'),
				'<strong>' . $x('Intervention zone:', 'Zone d’intervention :') . '</strong> ' . $x('Central, West and East Africa', 'Afrique centrale, de l’Ouest et de l’Est'),
			)) .
			rd_h($x('Service categories', 'Catégories de services'), 2) .
			rd_ul(array(
				$x('Engineering office: studies, design, tender dossiers, works supervision, audits', 'Bureau d’études : études, conception, DAO, contrôle des travaux, audits'),
				$x('Works and construction: boreholes, water supply, sanitation, solar and design–build', 'Travaux et construction : forages, adduction, assainissement, solaire et conception-réalisation'),
				$x('MINMIDT-approved water analysis laboratory', 'Laboratoire d’analyse de l’eau agréé MINMIDT'),
				$x('Professional training with AWA / RDWB', 'Formation professionnelle avec AWA / RDWB'),
				$x('Supply of water treatment products and reagents', 'Fourniture de produits de traitement de l’eau et de réactifs'),
			)) .
			rd_h($x('Clients and partners (named in the company profile)', 'Clients et partenaires (nommés dans le profil d’entreprise)'), 2) .
			rd_p('AWA · RDWB · CAWST · SGS · HYDRAC · NMAG Group · ATZ · CSIPA · FNE · MINEPDED · Engineers Without Borders · ABC SARL', 'rd-note')) .
		rd_section(
			rd_head('01', $x('Procurement readiness', 'Pour les équipes achats'), $x('Supplier file: status of each item', 'Dossier fournisseur : état de chaque pièce'), $x('Known items from the December 2026 company profile are filled in. Ask for any scan not yet published as a download.', 'Les éléments connus du profil d’entreprise de décembre 2026 sont renseignés. Demandez tout scan non encore publié en téléchargement.')) .
			$fileBlock, true);

	/* ---------------------------------------------------------------- CONTACT */
	$reach = rd_group(
			rd_h($x('Other ways to reach us', 'Autres moyens de nous joindre'), 2) .
			rd_ulc(array(
				'<strong>' . $x('Phone:', 'Téléphone :') . '</strong> <a href="' . $tel . '">' . $phone . '</a> · ' . $phoneAlt,
				'<strong>' . $x('Engineering:', 'Ingénierie :') . '</strong> ' . $mail('services'),
				'<strong>' . $x('Laboratory:', 'Laboratoire :') . '</strong> ' . $mail('rd_waterlab'),
				'<strong>' . $x('Training:', 'Formation :') . '</strong> ' . $mail('training'),
				'<strong>' . $x('Products:', 'Produits :') . '</strong> ' . $mail('products'),
				'<strong>' . $x('Address:', 'Adresse :') . '</strong> ' . $base,
				'<strong>' . $x('Hours:', 'Horaires :') . '</strong> ' . $hoursShort,
			), 'rd-reach'), 'rd-aside');
	$out['contact'] = rd_page_hero(
			$x('Contact', 'Contact'),
			$x('Contact us and request a quote', 'Contactez-nous et demandez un devis'),
			$x('Tell us about your project and we will reply with next steps.', 'Parlez-nous de votre projet et nous vous répondrons avec les prochaines étapes.'),
			rd_btns(array(
				array($x('Call', 'Appeler') . ' ' . $phone, $tel, true),
				array('WhatsApp', $wa, true),
			)) . rd_p($waNote, 'rd-note')
		) .
		rd_section(
			rd_group(
				rd_group(rd_form_block(rd_cf7_form($lang, 'quote'), $x('Quote request', 'Demande de devis')), 'rd-split__main') . $reach,
				'rd-split'
			));

	/* ---------------------------------------------------------------- PROFESSIONAL TRAINING */
	$trainBtns = rd_btns(array(
		array($x('Request a quote', 'Demander un devis'), $U['contact']),
		array($x('Call', 'Appeler') . ' ' . $phone, $tel, true, 'rd-desk-only'),
		array('WhatsApp', $wa, true, 'rd-desk-only'),
	)) . rd_p($waNote, 'rd-note');
	$train = rd_page_hero(
		$x('Services · Training', 'Services · Formation'),
		$x('Professional Training', 'Formation professionnelle'),
		$x('Short, practical, certificating courses with Advanced WASH Africa (AWA) and the NGO RDWB — in Makepe, Douala, or online.', 'Formations courtes, pratiques et certifiantes avec Advanced WASH Africa (AWA) et l’ONG RDWB — à Makepe, Douala, ou en ligne.'),
		$trainBtns,
		$heroMedia(isset($img['training']) ? $img['training'] : 0, $x('Training session photo to be supplied', 'Photo de session de formation à fournir'))
	);
	$trainGallery = rd_site_shots(array(
		array('training-awa-instruction.jpg', $x('Classroom instruction', 'Instruction en salle')),
		array('training-awa-group-demo.jpg', $x('Group demonstration', 'Démonstration en groupe')),
		array('training-awa-field-kit.jpg', $x('Field testing kit', 'Kit de test terrain')),
		array('training-awa-equipment.jpg', $x('Equipment practice', 'Pratique matériel')),
		array('training-awa-mentor.jpg', $x('Mentoring on site', 'Mentorat sur site')),
		array('training-awa-pair-work.jpg', $x('Pair practice', 'Travail en binôme')),
		array('training-awa-station.jpg', $x('Practice station', 'Poste de pratique')),
		array('training-awa-collaboration.jpg', $x('Team collaboration', 'Collaboration d’équipe')),
		array('training-awa-review.jpg', $x('Laptop review in PPE', 'Revue sur ordinateur en EPI')),
		array('training-awa-session.jpg', $x('Training session', 'Session de formation')),
		array('training-awa-stand-demo.jpg', $x('Stand demonstration', 'Démonstration au stand')),
		array('training-awa-team-circle.jpg', $x('Team circle', 'Cercle d’équipe')),
	), $x('Training sessions', 'Sessions de formation'), 'rd-shots--training');
	$train .= rd_section(
		rd_head('01', $x('Programmes', 'Programmes'), $x('What we offer and how we deliver', 'Ce que nous proposons et comment nous le livrons'), $x('Named courses from the Advanced WASH Africa brochure. For technicians, graduates and project teams — calendars and fees stay on request.', 'Cours nommés dans la brochure Advanced WASH Africa. Pour techniciens, diplômés et équipes de projet — calendriers et tarifs restent sur demande.')) .
		rd_scope_grid(
			$x('Programmes offered', 'Programmes proposés'),
			array(
				$x('01 · Water Technician, Hygiene and Sanitation (WASH)', '01 · Technicien eau, hygiène et assainissement (WASH)'),
				$x('02 · Water Supply System Technician', '02 · Technicien en systèmes d’adduction d’eau'),
				$x('03 · Drilling and Hydrogeology Technician', '03 · Technicien forage et hydrogéologie'),
				$x('04 · Laboratory Technician – Water Analysis', '04 · Technicien de laboratoire – analyse de l’eau'),
				$x('05 · Biomedical Waste Management Technician', '05 · Technicien en gestion des déchets biomédicaux'),
				$x('06 · Hydraulic Modeling Technician', '06 · Technicien en modélisation hydraulique'),
			),
			$x('Delivery and outcomes', 'Modalités et résultats'),
			array(
				$x('Delivered with AWA and RDWB in Makepe, Douala', 'Dispensées avec AWA et RDWB à Makepe, Douala'),
				$x('Teaching approach: about 30% theory and 70% practice', 'Approche pédagogique : environ 30 % théorie et 70 % pratique'),
				$x('Duration: 3 months per programme', 'Durée : 3 mois par programme'),
				$x('Professional Qualification Certificate (CQP) on successful completion', 'Certificat de qualification professionnelle (CQP) à l’issue réussie'),
				$x('Corporate / on-site training on request', 'Formation en entreprise / sur site sur demande'),
				$x('Course calendar and fees', 'Calendrier et tarifs') . ' — ' . rd_chip($x('On request', 'Sur demande')),
			)
		) .
		$trainGallery, true);
	$train .= rd_section(
		rd_head('02', $x('Course sheets', 'Fiches de cours'), $x('Entry levels from the AWA brochure', 'Niveaux d’entrée d’après la brochure AWA'), $x('Ask for the full outline of any course.', 'Demandez le plan détaillé de tout cours.')) .
		rd_group(
			rd_group(
				rd_p('<strong>01 · ' . $x('Water Technician, Hygiene and Sanitation (WASH)', 'Technicien eau, hygiène et assainissement (WASH)') . '</strong>') .
				rd_p($x('Duration', 'Durée') . ': 3 ' . $x('months', 'mois') . ' · ' . $x('Diploma', 'Diplôme') . ': CQP · ' . $x('Entry', 'Entrée') . ': BEPC / CAP ' . $x('or equivalent', 'ou équivalent')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>02 · ' . $x('Water Supply System Technician', 'Technicien en systèmes d’adduction d’eau') . '</strong>') .
				rd_p($x('Duration', 'Durée') . ': 3 ' . $x('months', 'mois') . ' · ' . $x('Diploma', 'Diplôme') . ': CQP · ' . $x('Entry', 'Entrée') . ': ' . $x('Minimum BEPC', 'BEPC minimum')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>03 · ' . $x('Drilling and Hydrogeology Technician', 'Technicien forage et hydrogéologie') . '</strong>') .
				rd_p($x('Duration', 'Durée') . ': 3 ' . $x('months', 'mois') . ' · ' . $x('Diploma', 'Diplôme') . ': CQP · ' . $x('Entry', 'Entrée') . ': ' . $x('Scientific Baccalaureate recommended', 'Bac scientifique recommandé')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>04 · ' . $x('Laboratory Technician – Water Analysis', 'Technicien de laboratoire – analyse de l’eau') . '</strong>') .
				rd_p($x('Duration', 'Durée') . ': 3 ' . $x('months', 'mois') . ' · ' . $x('Diploma', 'Diplôme') . ': CQP · ' . $x('Entry', 'Entrée') . ': ' . $x('Scientific Baccalaureate recommended', 'Bac scientifique recommandé')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>05 · ' . $x('Biomedical Waste Management Technician', 'Technicien en gestion des déchets biomédicaux') . '</strong>') .
				rd_p($x('Duration', 'Durée') . ': 3 ' . $x('months', 'mois') . ' · ' . $x('Diploma', 'Diplôme') . ': CQP · ' . $x('Entry', 'Entrée') . ': ' . $x('Minimum BEPC', 'BEPC minimum')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>06 · ' . $x('Hydraulic Modeling Technician', 'Technicien en modélisation hydraulique') . '</strong>') .
				rd_p($x('Duration', 'Durée') . ': 3 ' . $x('months', 'mois') . ' · ' . $x('Diploma', 'Diplôme') . ': CQP · ' . $x('Entry', 'Entrée') . ': ' . $x('Scientific Baccalaureate recommended', 'Bac scientifique recommandé')),
				'rd-slot'
			),
			'rd-slots'
		));
	$train .= rd_section(
		rd_head('03', $x('How to enrol', 'Comment s’inscrire'), $x('Tell us the audience and topic', 'Indiquez le public et le thème')) .
		rd_ulc(array(
			$x('Who will attend (role and number of people).', 'Qui participera (rôle et nombre de personnes).'),
			$x('Preferred programme and whether Makepe, online or on-site.', 'Programme souhaité et modalité : Makepe, en ligne ou sur site.'),
			$x('Preferred dates or urgency.', 'Dates souhaitées ou urgence.'),
		), 'rd-check'), true);
	$train .= rd_section(
		rd_head('04', $x('Common questions', 'Questions fréquentes'), $x('Quick answers', 'Réponses rapides')) .
		rd_details($x('Who can enrol?', 'Qui peut s’inscrire ?'), $x('Technicians, drillers, recent graduates, project teams, NGO and municipal staff, and private companies upgrading field skills. Entry levels are stated per programme in the AWA brochure.', 'Techniciens, foreurs, jeunes diplômés, équipes de projet, agents d’ONG et de municipalités, et entreprises renforçant les compétences terrain. Les niveaux d’entrée sont indiqués par programme dans la brochure AWA.')) .
		rd_details($x('Do you provide certificates?', 'Délivrez-vous des certificats ?'), $x('Yes. Each listed programme leads to a Professional Qualification Certificate (CQP) on successful completion.', 'Oui. Chaque programme listé conduit à un certificat de qualification professionnelle (CQP) après réussite.')) .
		rd_details($x('Where do courses run?', 'Où se déroulent les formations ?'), $x('At Makepe, Douala (entrance Marie-Lumière, opposite the Indonesian consulate), online, or on-site for corporate programmes.', 'À Makepe, Douala (entrée Marie-Lumière, en face du consulat d’Indonésie), en ligne, ou sur site pour les programmes entreprise.')));
	$train .= rd_section(
		rd_head('05', $x('Videos', 'Vidéos'), $x('Meet AWA and the WASH technician path', 'Découvrir AWA et le parcours technicien WASH'), $x('Watch the centre presentation and the WASH technician training overview. Playback loads YouTube only after you press play.', 'Regardez la présentation du centre et l’aperçu de la formation technicien WASH. YouTube ne se charge qu’après un clic sur lecture.')) .
		rd_yt_videos(array(
			array(
				'id'      => 'YfljuKR-FHU',
				'title'   => $x('AWA presentation', 'Présentation d’AWA'),
				'caption' => $x('Who AWA is — vision, values and training approach', 'Qui est AWA — vision, valeurs et approche pédagogique'),
			),
			array(
				'id'      => '8bxf-gV7Hhc',
				'title'   => $x('WASH technician training', 'Formation technicien WASH'),
				'caption' => $x('WASH technician programme — modules, practice and certificate', 'Programme technicien WASH — modules, pratique et certificat'),
			),
		)));
	$train .= rd_page_close(
		$x('Plan a training', 'Planifiez une formation'),
		$x('Tell us the topic, audience and location. We reply from the training desk.', 'Indiquez le thème, le public et le lieu. Nous répondons depuis le bureau formation.'),
		$trainBtns,
		rd_p($mail('training'), 'rd-note')
	);
	$out['professional-training'] = $train;

	/* ---------------------------------------------------------------- PRODUCTS */
	$prodBtns = rd_btns(array(
		array($x('Request a product quote', 'Demander un devis produit'), $U['contact']),
		array($x('Call', 'Appeler') . ' ' . $phone, $tel, true, 'rd-desk-only'),
		array('WhatsApp', $wa, true, 'rd-desk-only'),
	)) . rd_p($waNote, 'rd-note');
	$prod = rd_page_hero(
		$x('Services · Products', 'Services · Produits'),
		$x('Products', 'Produits'),
		$x('Drinking-water disinfection, filtration, Mini RO and distilled water — plus reagents and laboratory equipment. Prices on request.', 'Désinfection de l’eau de boisson, filtration, Mini RO et eau distillée — plus réactifs et équipements de laboratoire. Prix sur demande.'),
		$prodBtns,
		$heroMedia(isset($img['products']) ? $img['products'] : 0, $x('Product / catalogue photo to be supplied', 'Photo catalogue / produit à fournir'))
	);
	$prod .= rd_section(
		rd_head('01', $x('Who this is for', 'Pour qui'), $x('Buyers who need supply with support', 'Acheteurs qui ont besoin de fourniture avec support'), $x('Households, institutions, projects, municipalities, NGOs and companies that need treatment products, kits or consumables with clear after-sales.', 'Ménages, institutions, projets, municipalités, ONG et entreprises qui ont besoin de produits de traitement, kits ou consommables avec un SAV clair.')));
	$prod .= rd_section(
		rd_head('02', $x('Catalogue', 'Catalogue'), $x('Named products and support', 'Produits nommés et support'), $x('SKUs, pack sizes, stock and lead times stay on request.', 'Références, conditionnements, stock et délais restent sur demande.')) .
		rd_scope_grid(
			$x('Product lines', 'Gammes de produits'),
			array(
				$x('Aquatabs / chlorine — to disinfect drinking water', 'Aquatabs / chlore — pour désinfecter l’eau de boisson'),
				$x('Water purifiers and Mini RO filters', 'Purificateurs d’eau et filtres Mini RO'),
				$x('Replacement cartridges for filtration units', 'Cartouches de rechange pour unités de filtration'),
				$x('Solar panels for water and energy systems', 'Panneaux solaires pour systèmes d’eau et d’énergie'),
				$x('Distilled water for technical and laboratory use', 'Eau distillée pour usage technique et de laboratoire'),
				$x('Laboratory equipment and reagents', 'Équipements et réactifs de laboratoire'),
			),
			$x('Commercial terms', 'Conditions commerciales'),
			array(
				$x('Prices on request', 'Prix sur demande'),
				$x('Distribution and delivery', 'Distribution et livraison') . ' — ' . rd_chip($x('On request', 'Sur demande')),
				$x('Warranty terms', 'Conditions de garantie') . ' — ' . rd_chip($tbs),
				$x('After-sales and maintenance', 'SAV et maintenance'),
				$x('Stock list / lead times', 'Stock / délais') . ' — ' . rd_chip($x('On request', 'Sur demande')),
			)
		), true);
	$prod .= rd_section(
		rd_head('03', $x('Product cards', 'Fiches produit'), $x('What we list today', 'Ce que nous listons aujourd’hui'), $x('Named in the company profile and the AWA brochure. Prices stay on request.', 'Nommés dans le profil d’entreprise et la brochure AWA. Les prix restent sur demande.')) .
		rd_group(
			rd_group(
				rd_p('<strong>Aquatabs / ' . $x('chlorine', 'chlore') . '</strong>') .
				rd_p($x('Use', 'Usage') . ': ' . $x('Disinfect drinking water', 'Désinfecter l’eau de boisson') . ' · ' . $x('Price', 'Prix') . ': ' . $x('On request', 'Sur demande')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>' . $x('Water purifiers (Mini RO)', 'Purificateurs d’eau (Mini RO)') . '</strong>') .
				rd_p($x('Use', 'Usage') . ': ' . $x('Household and institutional reverse-osmosis treatment', 'Traitement par osmose inverse pour ménages et institutions') . ' · ' . $x('Price', 'Prix') . ': ' . $x('On request', 'Sur demande')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>' . $x('Replacement cartridges', 'Cartouches de rechange') . '</strong>') .
				rd_p($x('Use', 'Usage') . ': ' . $x('Maintain filtration and treatment units', 'Entretenir les unités de filtration et de traitement') . ' · ' . $x('Price', 'Prix') . ': ' . $x('On request', 'Sur demande')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>' . $x('Solar panels', 'Panneaux solaires') . '</strong>') .
				rd_p($x('Use', 'Usage') . ': ' . $x('Power water and energy systems in the field', 'Alimenter les systèmes d’eau et d’énergie sur le terrain') . ' · ' . $x('Price', 'Prix') . ': ' . $x('On request', 'Sur demande')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>' . $x('Distilled water', 'Eau distillée') . '</strong>') .
				rd_p($x('Use', 'Usage') . ': ' . $x('Technical and laboratory use', 'Usage technique et de laboratoire') . ' · ' . $x('Price', 'Prix') . ': ' . $x('On request', 'Sur demande')),
				'rd-slot'
			) .
			rd_group(
				rd_p('<strong>' . $x('Laboratory equipment and reagents', 'Équipements et réactifs de laboratoire') . '</strong>') .
				rd_p($x('Use', 'Usage') . ': ' . $x('Support water analysis and field testing', 'Appuyer l’analyse de l’eau et les tests terrain') . ' · ' . $x('Price', 'Prix') . ': ' . $x('On request', 'Sur demande')),
				'rd-slot'
			),
			'rd-slots'
		) .
		rd_site_shots(array(
			array('terrain-filtres-charbon.jpg', $x('Activated-carbon filtration cartridges', 'Cartouches de filtration au charbon actif')),
			array('field-solar-roof-install.jpg', $x('Solar panels installed on a corrugated roof', 'Panneaux solaires installés sur toiture')),
			array('field-solar-panel-lift.jpg', $x('Crew placing a solar panel', 'Équipe posant un panneau solaire')),
			array('reglage-filtration-membranaire.jpg', $x('Membrane filtration unit', 'Unité de filtration membranaire')),
			array('travaux-reservoir.jpg', $x('Stainless reservoir components', 'Composants de réservoir inox')),
			array('hero-ingenieur-inspection.jpg', $x('Installed treatment equipment', 'Équipement de traitement installé')),
		), $x('Equipment and supply', 'Équipements et fourniture'), 'rd-shots--page'));
	$prod .= rd_section(
		rd_head('04', $x('Common questions', 'Questions fréquentes'), $x('Quick answers', 'Réponses rapides')) .
		rd_details($x('What do you supply?', 'Que fournissez-vous ?'), $x('Aquatabs, filters, Mini RO, distilled water, reagents and laboratory equipment.', 'Aquatabs, filtres, Mini RO, eau distillée, réactifs et équipements de laboratoire.')) .
		rd_details($x('After-sales support?', 'Service après-vente ?'), $x('Yes. Technical support, maintenance and replacement services.', 'Oui. Assistance technique, maintenance et remplacement.')) .
		rd_details($x('How do I get a quote?', 'Comment obtenir un devis ?'), $x('Contact us with your product needs; we reply with pricing and availability.', 'Contactez-nous avec vos besoins ; nous répondons avec prix et disponibilité.')), true);
	$prod .= rd_page_close(
		$x('Request a product quote', 'Demandez un devis produit'),
		$x('List the items or describe the need. We reply from the products desk.', 'Listez les articles ou décrivez le besoin. Nous répondons depuis le bureau produits.'),
		$prodBtns,
		rd_p($mail('products'), 'rd-note')
	);
	$out['products'] = $prod;

	/* ---------------------------------------------------------------- FAQ */
	$out['faq'] = rd_page_hero(
			$x('Help', 'Aide'),
			$x('Frequently asked questions', 'Foire aux questions'),
			$x('Short answers about engineering, the laboratory, training, products and how to reach us.', 'Réponses courtes sur l’ingénierie, le laboratoire, la formation, les produits et comment nous joindre.'),
			$closeBtns
		) .
		rd_section(
			rd_head('01', $x('Engineering', 'Ingénierie'), $x('Works and design', 'Travaux et conception')) .
			rd_details($x('What engineering services do you provide?', 'Quels services d’ingénierie proposez-vous ?'), $x('Design, construction, installation, maintenance and consultancy across water treatment, civil works and industrial systems.', 'Conception, construction, installation, maintenance et conseil pour le traitement de l’eau, le génie civil et les systèmes industriels.')) .
			rd_details($x('Small and large projects?', 'Petits et grands projets ?'), $x('Yes. From community systems to industrial or municipal works.', 'Oui. Des systèmes communautaires aux ouvrages industriels ou municipaux.')) .
			rd_details($x('Custom solutions?', 'Solutions sur mesure ?'), $x('Yes. Designs and plans are tailored to the site and client needs.', 'Oui. Conceptions et plans adaptés au site et aux besoins du client.'))) .
		rd_section(
			rd_head('02', $x('Water laboratory', 'Laboratoire d’eau'), $x('Testing and sampling', 'Analyses et prélèvements')) .
			rd_details($x('What does the laboratory offer?', 'Que propose le laboratoire ?'), $x('MINMIDT-approved physico-chemical, microbiological and pollution-control analyses, plus treatment advice and equipment supply.', 'Analyses physico-chimiques, microbiologiques et de contrôle de pollution agréées MINMIDT, plus conseil en traitement et fourniture d’équipements.')) .
			rd_details($x('Which parameters?', 'Quels paramètres ?'), $x('pH, turbidity, TDS, hardness, nitrates, heavy metals, E. coli and other key indicators.', 'pH, turbidité, TDS, dureté, nitrates, métaux lourds, E. coli et autres indicateurs clés.')) .
			rd_details($x('Who can use it?', 'Qui peut y faire appel ?'), $x('Individuals, companies, municipalities, NGOs and government agencies.', 'Particuliers, entreprises, municipalités, ONG et administrations.')) .
			rd_details($x('How do I submit a sample?', 'Comment soumettre un échantillon ?'), $x('Visit the laboratory in Makepe or ask for sampling guidelines; on-site sampling is available.', 'Venez au laboratoire à Makepe ou demandez les consignes ; le prélèvement sur site est possible.')), true) .
		rd_section(
			rd_head('03', $x('Training and products', 'Formation et produits'), $x('Courses and supply', 'Cours et fourniture')) .
			rd_details($x('What training do you provide?', 'Quelle formation proposez-vous ?'), $x('Six named AWA programmes (WASH, water supply, drilling/hydrogeology, water-lab analysis, biomedical waste, hydraulic modeling), plus corporate training on request.', 'Six programmes AWA nommés (WASH, adduction, forage/hydrogéologie, analyse labo, déchets biomédicaux, modélisation hydraulique), plus formation entreprise sur demande.')) .
			rd_details($x('Certificates?', 'Certificats ?'), $x('Yes. Listed programmes lead to a Professional Qualification Certificate (CQP).', 'Oui. Les programmes listés conduisent à un certificat de qualification professionnelle (CQP).')) .
			rd_details($x('What products do you supply?', 'Quels produits fournissez-vous ?'), $x('Aquatabs/chlorine, Mini RO purifiers, replacement cartridges, solar panels, distilled water, reagents and laboratory equipment.', 'Aquatabs/chlore, purificateurs Mini RO, cartouches de rechange, panneaux solaires, eau distillée, réactifs et équipements de laboratoire.')) .
			rd_details($x('After-sales?', 'SAV ?'), $x('Yes. Technical support, maintenance and replacement.', 'Oui. Assistance technique, maintenance et remplacement.'))) .
		rd_section(
			rd_head('04', $x('Contact', 'Contact'), $x('Reach the right desk', 'Joindre le bon bureau')) .
			rd_details($x('How do I contact you?', 'Comment vous contacter ?'), $x('Use the contact form, email or phone for enquiries and bookings.', 'Formulaire de contact, e-mail ou téléphone pour les demandes et réservations.')) .
			rd_details($x('Where are you based?', 'Où êtes-vous basés ?'), $x('Makepe, Douala 5e, Cameroon. We work across Central, West and East Africa.', 'Makepe, Douala 5e, Cameroun. Nous intervenons en Afrique centrale, de l’Ouest et de l’Est.')) .
			rd_details($x('Business hours?', 'Horaires ?'), $hoursShort), true) .
		rd_page_close(
			$x('Still need help?', 'Besoin d’aide encore ?'),
			$x('Send a clear request and we will route it to the right desk.', 'Envoyez une demande claire ; nous la dirigeons vers le bon bureau.'),
			$closeBtns
		);

	/* ---------------------------------------------------------------- PRIVACY */
	$out['privacy'] = rd_page_hero(
			$x('Legal', 'Mentions'),
			$x('Privacy policy', 'Politique de confidentialité'),
			$x('How we handle personal information collected through this website.', 'Comment nous traitons les informations personnelles collectées via ce site.'),
			rd_btns(array(
				array($x('Contact us', 'Nous contacter'), $U['contact'], true),
			))
		) .
		rd_section(
			rd_p($x(
				'Plain-language notice for this site. Have it reviewed against applicable Cameroonian data-protection rules when you formalise the legal text.',
				'Avis en langage clair pour ce site. À faire revoir au regard des règles camerounaises applicables lorsque le texte juridique sera finalisé.'
			), 'rd-note') .
			rd_h($x('What we collect', 'Ce que nous collectons'), 2) .
			rd_p($x('When you use the quote or contact form we receive the details you type: name, email, phone, organisation, service needed and your message. Phone calls, WhatsApp and direct emails also bring the details you choose to send.', 'Lorsque vous utilisez le formulaire de devis ou de contact, nous recevons les informations que vous saisissez : nom, e-mail, téléphone, organisation, besoin et message. Les appels, WhatsApp et e-mails directs apportent aussi les détails que vous choisissez d’envoyer.')) .
			rd_h($x('How we use it', 'Comment nous l’utilisons'), 2) .
			rd_p($x('We use these details only to reply to your request and to follow up on the work you ask for. We do not sell them.', 'Nous utilisons ces informations uniquement pour répondre à votre demande et assurer le suivi du travail demandé. Nous ne les vendons pas.')) .
			rd_h($x('Who sees it', 'Qui y a accès'), 2) .
			rd_p($x('Our team receives form submissions by email. Delivery uses ', 'Notre équipe reçoit les envois de formulaire par e-mail. L’acheminement passe par ') . '<a href="https://formsubmit.co/" rel="noopener noreferrer" target="_blank">FormSubmit</a>' . $x(', which processes the message so it can reach our inbox. The website host stores the site files and backups. Captcha and a honeypot field help limit automated abuse.', ', qui traite le message pour qu’il arrive dans notre boîte. L’hébergeur conserve les fichiers du site et les sauvegardes. Un captcha et un champ honeypot limitent les abus automatisés.')) .
			rd_h($x('Your choices', 'Vos choix'), 2) .
			rd_p($x('Write to ', 'Écrivez à ') . $mail('services') . $x(' to ask what we hold about you or to have it deleted.', ' pour savoir ce que nous détenons ou demander la suppression.')));

	return $out;
}
