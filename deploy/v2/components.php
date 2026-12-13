<?php
/**
 * Components for the merged design (core blocks + classes in themes/rd-child/style.css).
 * Loaded by lib.php. Instruction from the owner: "I wish to have the whole works ... use agents to do many
 * alternatives and fight each one till you reach the best possible one".
 */

if (!defined('ABSPATH')) {
	exit;
}

function rd_chip($t) {
	return '<span class="rd-chip">' . $t . '</span>';
}

/** Raw HTML block for markup core has no block for (description list). */
function rd_html($h) {
	return "<!-- wp:html -->$h<!-- /wp:html -->\n";
}

function rd_ol(array $items, $cls = '') {
	$c = '{"ordered":true' . ($cls ? ',"className":"' . $cls . '"' : '') . '}';
	$o = "<!-- wp:list $c --><ol class=\"wp-block-list" . ($cls ? " $cls" : '') . "\">";
	foreach ($items as $i) {
		$o .= "<!-- wp:list-item --><li>$i</li><!-- /wp:list-item -->";
	}
	return $o . "</ol><!-- /wp:list -->\n";
}

function rd_ulc(array $items, $cls) {
	$o = "<!-- wp:list {\"className\":\"$cls\"} --><ul class=\"wp-block-list $cls\">";
	foreach ($items as $i) {
		$o .= "<!-- wp:list-item --><li>$i</li><!-- /wp:list-item -->";
	}
	return $o . "</ul><!-- /wp:list -->\n";
}

/** Section header: big serif numeral as index, eyebrow, h2, optional intro. */
function rd_head($num, $eyebrow, $title, $intro = '', $level = 2) {
	return rd_group(($num !== '' ? rd_p($num, 'rd-index') : '') . rd_p($eyebrow, 'rd-eyebrow') . rd_h($title, $level) . ($intro ? rd_p($intro, 'rd-intro') : ''), 'rd-head');
}

/** Cover-block hero. The scrim is a CSS gradient that is dark only on the text side. */
function rd_cover($id, $alt, $caption, $inner) {
	$url = wp_get_attachment_image_url($id, 'full');
	$cap = '<p class="rd-hero__cap">' . $caption . '</p>';
	return "<!-- wp:cover {\"url\":\"$url\",\"id\":$id,\"dimRatio\":0,\"align\":\"full\",\"className\":\"rd-hero\"} -->\n"
		. "<div class=\"wp-block-cover alignfull rd-hero\"><span aria-hidden=\"true\" class=\"wp-block-cover__background has-background-dim-0 has-background-dim\"></span>"
		. "<img class=\"wp-block-cover__image-background wp-image-$id\" alt=\"" . esc_attr($alt) . "\" src=\"$url\" data-object-fit=\"cover\" fetchpriority=\"high\" loading=\"eager\" decoding=\"async\" sizes=\"(max-width: 600px) 98vw, 100vw\"/>"
		. "<div class=\"wp-block-cover__inner-container\">\n$inner$cap\n</div></div>\n<!-- /wp:cover -->\n";
}

/** Company details card. A details block: collapsed on phones, forced open on desktop by CSS. rows = [[label, valueHtml]]. */
function rd_facts($title, array $rows) {
	$dl = '<dl class="rd-facts__list">';
	foreach ($rows as $r) {
		$dl .= '<div><dt>' . $r[0] . '</dt><dd>' . $r[1] . '</dd></div>';
	}
	$dl .= '</dl>';
	return "<!-- wp:details {\"className\":\"rd-facts\"} --><details class=\"wp-block-details rd-facts\"><summary>$title</summary>" . rd_html($dl) . "</details><!-- /wp:details -->\n";
}

/** Four tap cards. items = [[title, sub, href]]. */
function rd_chooser(array $items) {
	$l = array();
	foreach ($items as $i) {
		$l[] = '<a href="' . $i[2] . '"><strong>' . $i[0] . '</strong><span>' . $i[1] . '</span></a>';
	}
	return rd_ulc($l, 'rd-choose');
}

/** Numbered stage cards. items = [[title, text, [[label, href]]]]. */
function rd_stages(array $items) {
	$l = array();
	foreach ($items as $i) {
		$tags = '';
		foreach ($i[2] as $t) {
			$tags .= '<a class="rd-tag" href="' . $t[1] . '">' . $t[0] . '</a>';
		}
		$l[] = '<strong>' . $i[0] . '</strong><span class="rd-stage__text">' . $i[1] . '</span><span class="rd-tags">' . $tags . '</span>';
	}
	return rd_ol($l, 'rd-stages');
}

/** Compact status list: one single-chip row per item. rows = [[label, chipText, extraHtml]]. */
/**
 * Document / standard register rows: name, tag, optional ask-link HTML.
 * Pass $plainTags true for long standard references (not status chips).
 */
function rd_file(array $rows, $plainTags = false) {
	$l = array();
	foreach ($rows as $r) {
		$tag = $plainTags
			? '<span class="rd-file__tag">' . $r[1] . '</span>'
			: rd_chip($r[1]);
		$l[] = '<span class="rd-file__name">' . $r[0] . '</span> ' . $tag . (!empty($r[2]) ? ' <span class="rd-file__ask">' . $r[2] . '</span>' : '');
	}
	return rd_ulc($l, 'rd-file');
}

/** Compact three-slot project row. */
function rd_slots($slotTitle, array $labels, $tbs, $n = 3) {
	$o = '';
	for ($i = 1; $i <= $n; $i++) {
		$o .= rd_group(rd_p('<strong>' . $slotTitle . ' ' . $i . '</strong> ' . rd_chip($tbs)) . rd_p(implode(' &middot; ', $labels)), 'rd-slot');
	}
	return rd_group($o, 'rd-slots');
}

/** Stacked parameter cards. items = [[name, category]]. */
function rd_params(array $items) {
	$l = array();
	foreach ($items as $i) {
		$l[] = '<strong>' . $i[0] . '</strong><span>' . $i[1] . '</span>';
	}
	return rd_ulc($l, 'rd-params');
}

/** Full-width pull-quote band. */
function rd_quote_band($text) {
	$q = "<!-- wp:quote --><blockquote class=\"wp-block-quote\"><!-- wp:paragraph --><p>$text</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->\n";
	return rd_group(rd_group($q, 'rd-container'), 'rd-band', true);
}

function rd_form_block($id, $title) {
	return '<!-- wp:shortcode -->[contact-form-7 id="' . $id . '" title="' . $title . '"]<!-- /wp:shortcode -->' . "\n";
}

/**
 * Inner-page hero band (Phase A shell): Deep Current panel + copy + optional media.
 * $mediaHtml = rd_img(...) or rd_media_slot(...). Keep one H1 in $title via rd_h(..., 1).
 */
function rd_page_hero($eyebrow, $title, $lead, $btnsHtml = '', $mediaHtml = '') {
	$text = rd_p($eyebrow, 'rd-eyebrow') . rd_h($title, 1) . ($lead ? rd_p($lead, 'rd-lead') : '') . $btnsHtml;
	$inner = $mediaHtml
		? rd_group(rd_group($text, 'rd-page-hero__text') . $mediaHtml, 'rd-page-hero__grid')
		: rd_group($text, 'rd-page-hero__text');
	return rd_group(rd_group($inner, 'rd-container'), 'rd-section rd-page-hero', true);
}

/** Dashed photo slot until a real image is supplied. */
function rd_media_slot($caption) {
	$mark = isset($GLOBALS['rd_sample']) ? $GLOBALS['rd_sample'] : 'Sample';
	return rd_html(
		'<figure class="rd-media-slot">'
		. '<span class="rd-media-slot__frame" aria-hidden="true"></span>'
		. '<span class="rd-media-slot__mark">' . esc_html($mark) . '</span>'
		. '<figcaption class="rd-media-slot__cap">' . esc_html($caption) . '</figcaption>'
		. '</figure>'
	);
}

/**
 * Privacy-friendly YouTube facades (click-to-load). Each item: id, title, caption.
 */
function rd_yt_videos(array $videos) {
	if (!$videos) {
		return '';
	}
	$html = '<div class="rd-videos">';
	foreach ($videos as $v) {
		$id = isset($v['id']) ? $v['id'] : '';
		$title = isset($v['title']) ? $v['title'] : '';
		$cap = isset($v['caption']) ? $v['caption'] : $title;
		if ($id === '') {
			continue;
		}
		$thumb = 'https://i.ytimg.com/vi/' . rawurlencode($id) . '/hqdefault.jpg';
		$html .= '<article class="rd-yt">'
			. '<button type="button" class="rd-yt__facade" data-yt-id="' . esc_attr($id) . '" data-yt-title="' . esc_attr($title) . '" aria-label="' . esc_attr($title) . '">'
			. '<img class="rd-yt__thumb" src="' . esc_url($thumb) . '" width="480" height="360" alt="" loading="lazy" decoding="async">'
			. '<span class="rd-yt__play" aria-hidden="true"></span>'
			. '<span class="rd-yt__caption">' . esc_html($cap) . '</span>'
			. '</button></article>';
	}
	$html .= '</div>';
	return rd_html($html);
}

/**
 * Theme photo strip from themes/rd-child/img/site/.
 * $shots = array of array($file, $caption).
 */
function rd_site_shots(array $shots, $aria = '', $extraClass = '') {
	$themeUri = trailingslashit(get_stylesheet_directory_uri()) . 'img/site/';
	$themeDir = trailingslashit(get_stylesheet_directory()) . 'img/site/';
	$class = 'rd-shots' . ($extraClass ? ' ' . $extraClass : '');
	$html = '<ul class="' . esc_attr($class) . '"' . ($aria ? ' aria-label="' . esc_attr($aria) . '"' : '') . '>';
	$n = 0;
	foreach ($shots as $shot) {
		$file = $shot[0];
		$cap = $shot[1];
		$path = $themeDir . $file;
		if (!file_exists($path)) {
			continue;
		}
		list($w, $h) = @getimagesize($path) ?: array(1200, 1200);
		$html .= '<li><img class="rd-shots__img" src="' . esc_url($themeUri . $file) . '" width="' . (int) $w . '" height="' . (int) $h . '" alt="' . esc_attr($cap) . '" loading="lazy" decoding="async"><span>' . esc_html($cap) . '</span></li>';
		$n++;
	}
	$html .= '</ul>';
	return $n ? rd_html($html) : '';
}

/**
 * Scrollable / marquee photo strip (same pattern as the home field gallery).
 * $shots = array of array($file, $caption).
 */
function rd_site_shots_marquee(array $shots, $label, $pauseOff, $pauseOn, $id = 'rd-shots-marquee') {
	$themeUri = trailingslashit(get_stylesheet_directory_uri()) . 'img/site/';
	$themeDir = trailingslashit(get_stylesheet_directory()) . 'img/site/';
	$tiles = '';
	foreach ($shots as $shot) {
		$file = $shot[0];
		$cap = $shot[1];
		$path = $themeDir . $file;
		if (!file_exists($path)) {
			continue;
		}
		list($w, $h) = @getimagesize($path) ?: array(1200, 1200);
		$tiles .= '<li><figure class="rd-marquee__shot"><img class="rd-shots__img" src="' . esc_url($themeUri . $file) . '" width="' . (int) $w . '" height="' . (int) $h . '" alt="' . esc_attr($cap) . '" loading="lazy" decoding="async"><figcaption>' . esc_html($cap) . '</figcaption></figure></li>';
	}
	if ($tiles === '') {
		return '';
	}
	$dup = str_replace('<li>', '<li aria-hidden="true">', $tiles);
	$toggleId = esc_attr($id . '-pause');
	$trackId = esc_attr($id);
	$html = '<div class="rd-shots-marquee">'
		. '<input type="checkbox" id="' . $toggleId . '" class="rd-marquee__toggle" aria-controls="' . $trackId . '">'
		. '<div class="rd-shots-marquee__head">'
		. '<p class="rd-shots-marquee__label">' . esc_html($label) . '</p>'
		. '<label for="' . $toggleId . '" class="rd-marquee__btn">'
		. '<span class="rd-marquee__off">' . esc_html($pauseOff) . '</span>'
		. '<span class="rd-marquee__on">' . esc_html($pauseOn) . '</span>'
		. '</label></div>'
		. '<div class="rd-marquee rd-marquee--shots" id="' . $trackId . '">'
		. '<ul class="rd-marquee__track" aria-label="' . esc_attr($label) . '">' . $tiles . $dup . '</ul>'
		. '</div></div>';
	return rd_html($html);
}

/** Ingerop-style two lists: services provided + technical skills / methods. */
function rd_scope_grid($servicesTitle, array $services, $skillsTitle, array $skills) {
	$left = rd_h($servicesTitle, 2) . rd_ulc($services, 'rd-scope__list');
	$right = rd_h($skillsTitle, 2) . rd_ulc($skills, 'rd-scope__list');
	return rd_group(rd_group($left, 'rd-scope__col') . rd_group($right, 'rd-scope__col'), 'rd-scope');
}

/** Closing CTA band used on inner pages. */
function rd_page_close($title, $lead, $btnsHtml, $extra = '') {
	return rd_section(
		rd_p(isset($GLOBALS['rd_work_with']) ? $GLOBALS['rd_work_with'] : 'Work with us', 'rd-eyebrow') .
		rd_h($title, 2) .
		($lead ? rd_p($lead) : '') .
		$btnsHtml .
		$extra,
		true,
		'rd-section--close',
		'contact'
	);
}

function rd_find_image($file) {
	$f = get_posts(array('post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_rd_source', 'meta_value' => $file, 'numberposts' => 1, 'fields' => 'ids'));
	return $f ? (int) $f[0] : 0;
}
