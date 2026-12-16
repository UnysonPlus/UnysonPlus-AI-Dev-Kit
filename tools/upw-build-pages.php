<?php
/**
 * upw-build-pages.php — compose UnysonPlus page-builder pages programmatically (via `wp eval-file`).
 *
 * A small helper library for building ANY UnysonPlus page — a full site page, a demo, or a quick
 * test page — as a page-builder tree, with Animation Engine effects that actually render, and with
 * the page left EDITABLE in the visual builder. You describe sections/columns/elements as a PHP
 * array and call upw_build_page(); it stores the value the way the builder itself does.
 *
 * ── Why a helper (the non-obvious storage detail) ───────────────────────────────────────────────
 * The builder value is a JSON tree kept in post meta `fw:opt:ext:pb:page-builder:json` (with a
 * `..:builder_active` flag). Two traps when writing it by hand:
 *   1. fw_set_db_post_option($id,'page-builder',...) runs the option's input-sanitizer, which — given
 *      a hand-built value — can empty the whole tree. Don't use it; write the meta keys directly.
 *   2. fw_get_db_post_option() reads the `..:json` meta key, NOT the aggregate `fw_options` meta. If
 *      you only write one of them they disagree. upw_build_page() writes both + the active flag.
 * Do those two things and Animation-Engine attributes (scroll_keyframes, gsap_motion, scroll_reveal,
 * parallax, hover, text_effect, …) survive intact — they ARE registered on every shortcode's builder
 * options, so the tree keeps them. Verified: the page renders the effect AND opens cleanly in the
 * visual builder. (The front end re-renders builder content from this value on each request, so the
 * effect's baker + JS/CSS enqueue fire normally.)
 *
 * ── Usage (a page spec is ~15 lines) ────────────────────────────────────────────────────────────
 *   <?php
 *   require __DIR__ . '/upw-build-pages.php';   // spec beside this lib; else an absolute path to your kit clone
 *   $page = array(
 *     upw_section(array( upw_column('1_2', array(
 *       upw_element('special_heading', array('title'=>'Welcome','heading'=>'h1','alignment'=>'left',
 *         'scroll_keyframes'=> upw_skf(array('y'=>60,'opacity'=>0), null, array())) ),
 *       upw_element('text_block', array('text'=>'<p>Intro copy.</p>')),
 *     )), upw_column('1_2', array(
 *       upw_element('media_image', array()),  // the Image element's tag is media_image (not image)
 *     ))),
 *   );
 *   echo upw_build_page('about', 'About Us', $page);   // slug (created if missing) or numeric ID
 *
 * RUN:  wp --path=/path/to/your/wordpress eval-file spec.php
 * MIRROR: run the same spec against each install that needs the page.
 */

if ( ! function_exists( 'upw_element' ) ) :

/** A leaf element. $shortcode = the registered tag, e.g. 'special_heading','text_block','button','media_image','counter','icon_box'. */
function upw_element( $shortcode, $atts = array() ) {
	if ( ! isset( $atts['unique_id'] ) ) {
		$atts['unique_id'] = substr( md5( $shortcode . wp_json_encode( $atts ) . mt_rand() ), 0, 13 );
	}
	return array( 'type' => 'simple', 'shortcode' => $shortcode, '_items' => array(), 'atts' => $atts );
}

/** A column. $width: '1_1','1_2','1_3','2_3','1_4','3_4','1_5','5_6', etc. $atts optional (inner_class…). */
function upw_column( $width, $items, $atts = array() ) {
	return array( 'type' => 'column', 'width' => $width, '_items' => $items, 'atts' => $atts );
}

/** A section wrapping one or more columns. $atts = section options (background, padding, bg_effect…). */
function upw_section( $columns, $atts = array() ) {
	return array( 'type' => 'section', '_items' => $columns, 'atts' => $atts );
}

/** A tall empty spacer section (vh) — gives scroll-driven effects room to travel. */
function upw_spacer( $vh = 60 ) {
	return upw_section( array( upw_column( '1_1', array(
		upw_element( 'code_block', array( 'code' => '<div style="height:' . intval( $vh ) . 'vh"></div>', 'render_as_code' => 'no' ) ),
	) ) ) );
}

/**
 * A Flexbox (Div) — the MODERN layout primitive (prefer this over upw_section/upw_column for new pages).
 * Children go DIRECTLY in $items (a flexbox lays them out itself — no column wrapper). $atts merges over
 * the defaults; the ones you'll set:
 *   html_tag:      'div' (default) | 'section' (a content band) | 'article' | 'aside' | 'main' | 'header' | 'footer' | 'nav'
 *   display:       'flex' (default — a 1-D row/stack) | 'grid' (2-D columns) | 'block' (normal flow)
 *   grid_columns:  for display=grid — a number ('3' = 3 equal columns) or a raw value ('1fr 2fr' for 1/3+2/3)
 *   content_width: a { value, unit } max-width for a band's content (empty = full; a section-tag Div contains
 *                  to the theme container by default)
 */
function upw_flexbox( $items, $atts = array() ) {
	$atts = array_merge( array( 'html_tag' => 'div', 'display' => 'flex' ), $atts );
	if ( ! isset( $atts['unique_id'] ) ) {
		$atts['unique_id'] = substr( md5( 'flexbox' . wp_json_encode( $atts ) . mt_rand() ), 0, 13 );
	}
	return array( 'type' => 'flexbox', '_items' => $items, 'atts' => $atts );
}

/**
 * A modern SECTION band — a Flexbox tagged <section>, content contained to the site width by default.
 * The Div-first replacement for upw_section(): children (elements or nested Divs) go in $items.
 *
 * TWO THINGS THAT SILENTLY DO NOTHING HERE, both found by measuring a built page rather than by
 * reading the options:
 *
 * 1. `gap` ON A BLOCK BAND. This used to force `display: block` unconditionally. The flexbox element
 *    happily accepts a `gap` att and emits `fw-gap-N` -> `row-gap: 56px`, and `row-gap` does nothing
 *    whatsoever on a block container. So every band that asked for a gap got its spacing from
 *    whatever stray margins its children happened to carry instead. The band now switches to a flex
 *    column WHEN AND ONLY WHEN the caller passes a gap: a stacked band lays out identically either
 *    way, so this changes nothing for callers that never asked, and starts honouring the ones that
 *    did. (Flex also stops adjacent margins collapsing, which is why it is not the blanket default:
 *    an existing build that leaned on collapsed margins would grow.)
 *
 * 2. `padding_top` / `padding_bottom` ARE NOT OPTIONS ON A FLEXBOX. The Styling tab exposes ONE
 *    composite `spacing` option (margin + padding), whose value is a map of Bootstrap-style utility
 *    CLASS NAMES from the site's spacing scale -- not pixel numbers. `padding_top => '96'` is an
 *    unknown key, dropped without a word, and the band renders the stock 64px while the build
 *    reports a rhythm it does not have. Use upw_pad() below.
 */
function upw_div_section( $items, $atts = array() ) {
	// 3. A BAND'S BACKGROUND IS FULL-BLEED. `full_width` defaults to 'no', which contains the whole
	//    section INCLUDING its background, so a tinted or coloured band renders as a floating box
	//    with the page showing down both sides instead of as a band. That is the single thing that
	//    most makes a generated page look unfinished, and it is a default rather than a decision.
	//    'yes' is what the option's own help calls "the classic full-bleed hero / colour-band
	//    pattern": the background spans the window, the CONTENT stays contained to the site width.
	//    Pass full_width => 'no' deliberately for the rare card-like band that should float.
	$base = array( 'html_tag' => 'section', 'display' => 'block', 'full_width' => 'yes' );
	if ( isset( $atts['gap'] ) && '' !== $atts['gap'] ) {
		$base['display']   = 'flex';
		$base['direction'] = array( 'base' => 'column', 'md' => '', 'lg' => '' );
	}
	return upw_flexbox( $items, array_merge( $base, $atts ) );
}

/**
 * Build a `spacing` att — the ONLY way to set a band's padding (see the note above).
 *
 * $top / $bottom are spacing-scale SLUGS, not pixels: the scale is Theme Settings > General >
 * Spacing (`unysonplus_get_spacing_scale()`), Bootstrap's 0-5 plus the theme's larger steps. On the
 * stock scale 7 = 4rem, 10 = 6rem, 12 = 8rem. Pass '' to leave a side at the theme default.
 *
 *   upw_div_section( $items, array_merge( upw_pad( '10', '10' ), array( 'gap' => '5' ) ) )
 */
function upw_pad( $top = '', $bottom = '', $left = '', $right = '' ) {
	$empty = array( 'all' => '', 'top' => '', 'right' => '', 'bottom' => '', 'left' => '' );
	return array( 'spacing' => array(
		'margin'  => $empty,
		'padding' => array(
			'all'    => '',
			'top'    => '' === $top    ? '' : 'pt-' . $top,
			'right'  => '' === $right  ? '' : 'pe-' . $right,
			'bottom' => '' === $bottom ? '' : 'pb-' . $bottom,
			'left'   => '' === $left   ? '' : 'ps-' . $left,
		),
	) );
}

/** A GRID Div (columns). $cols = a number (equal columns) or a raw grid-template-columns value ('1fr 2fr').
 *  Children flow into the grid tracks; nest upw_flexbox() cells with a `width` preset for spans. */
function upw_grid( $items, $cols = 3, $atts = array() ) {
	return upw_flexbox( $items, array_merge( array( 'html_tag' => 'div', 'display' => 'grid', 'grid_columns' => (string) $cols ), $atts ) );
}

/**
 * Build a `scroll_keyframes` att value (Animation Engine — Scroll Keyframes).
 * Each of $start/$mid.v/$end is a SPARSE array of any of:
 *   x, y, scale, rotation, rotationX, rotationY, opacity, blur   (unset = default: move/rot 0, scale 1, opacity 1, blur 0)
 * $mid = null, or array('at'=>0-100,'ease'=>…,'v'=>array(…state…)). Easing: linear|out|in|inout|back|sine.
 * Progress auto-derives from a Scroll Story scene slice (if the element is inside one) else viewport travel.
 */
function upw_skf( $start, $mid = null, $end = array(), $end_ease = 'out', $run_on_mobile = 'yes' ) {
	// The module reads the Start / Middle / End tabs from keyframes.states (unprefixed keys inside each tab).
	$ident = array( 'x' => 0, 'y' => 0, 'scale' => 1, 'rotation' => 0, 'rotationX' => 0, 'rotationY' => 0, 'opacity' => 1, 'blur' => 0 );
	$state = function ( $vals ) use ( $ident ) { return array_merge( $ident, (array) $vals ); };
	return array( 'mode' => 'keyframes', 'keyframes' => array(
		'states' => array(
			'start' => $state( $start ),
			'mid'   => array_merge( array( 'enable' => $mid ? 'yes' : 'no', 'at' => $mid ? intval( $mid['at'] ) : 50, 'ease' => $mid ? (string) $mid['ease'] : 'out' ), $state( $mid ? $mid['v'] : array() ) ),
			'end'   => array_merge( array( 'ease' => (string) $end_ease ), $state( $end ) ),
		),
		'run_on_mobile' => $run_on_mobile,
	) );
}

/**
 * Dump the DEFAULT value shape of a shortcode's injected effect options — the reliable way to learn
 * the att shape for gsap_motion / scroll_reveal / parallax / hover / text_effect / etc. without
 * guessing. Returns array(option_id => default_value). Set the one or two keys you want, pass it as
 * the element att, and upw_build_page()'s report tells you if it baked.
 *   e.g. $d = upw_effect_defaults('special_heading'); $gsap = $d['gsap_motion']; $gsap['effect']='fade-up';
 */
function upw_effect_defaults( $shortcode = 'special_heading' ) {
	$sc = fw_ext( 'shortcodes' );
	$bd = $sc ? $sc->get_shortcode_builder_data( $shortcode ) : null;
	if ( ! $bd || empty( $bd['options'] ) ) { return array(); }
	$vals = fw_get_options_values_from_input( $bd['options'], array() );
	$fx   = array();
	foreach ( array( 'gsap_motion', 'scroll_keyframes', 'scroll_reveal', 'parallax', 'interaction', 'interaction__2', 'text_effect', 'physics', 'marquee', 'motion_path', 'confetti', 'flip_card', 'scroll_text_highlight', 'animation' ) as $k ) {
		if ( array_key_exists( $k, $vals ) ) { $fx[ $k ] = $vals[ $k ]; }
	}
	return $fx;
}

/**
 * Store a builder tree as a real, EDITABLE builder page and self-verify.
 * $target = numeric post ID or a page slug (page is created if the slug doesn't exist).
 * Returns a status string listing which effects baked. Leaves builder_active = true (visual builder works).
 */
function upw_build_page( $target, $title, $builder, $post_type = 'page' ) {
	if ( is_numeric( $target ) ) {
		$post_id = intval( $target );
	} else {
		$existing = get_page_by_path( $target, OBJECT, $post_type );
		$post_id  = $existing ? $existing->ID : wp_insert_post( array(
			'post_type' => $post_type, 'post_status' => 'publish', 'post_name' => $target, 'post_title' => $title,
		) );
	}

	$json = wp_json_encode( $builder );

	// CLEAN SLATE (the single most important step). The framework reads the builder value from the
	// flat `..:json` meta key; a stale aggregate `fw_options['page-builder']` (or leftover flat value)
	// can disagree with it and make fw_get_db_post_option() return the EMPTY default — the page then
	// renders NOTHING even though the meta looks full. Delete first, then write only the flat keys.
	delete_post_meta( $post_id, 'fw:opt:ext:pb:page-builder:json' );
	delete_post_meta( $post_id, 'fw:opt:ext:pb:page-builder:builder_active' );
	$fw = get_post_meta( $post_id, 'fw_options', true );
	if ( is_array( $fw ) ) { unset( $fw['page-builder'] ); update_post_meta( $post_id, 'fw_options', wp_slash( $fw ) ); /* slashed: or the page's own JS / CSS options lose their backslashes */ }

	// Store raw shortcode MARKUP as post_content (SEO/fallback). Do NOT render (do_shortcode/the_content)
	// here: rendering loads the builder value into the framework's request cache, which — because we
	// just cleared it above — gets flushed back as EMPTY on shutdown, wiping the value we store below.
	// The front end (builder active) re-renders from the builder value anyway, which also fires each
	// effect's enqueue, so no render is needed at build time.
	$ot         = fw()->backend->option_type( 'page-builder' );
	$shortcodes = str_replace( '\\', '\\\\', $ot->json_to_shortcodes( $json ) );

	// Direct row update — no wp_update_post (its save_post handler would re-sync/overwrite the value).
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'post_title' => $title, 'post_content' => $shortcodes ), array( 'ID' => $post_id ) );
	clean_post_cache( $post_id );

	// Write the builder value — LAST, no render after. Both storages must agree: the framework reads
	// the JSON from the flat `..:json` key but the ACTIVE FLAG from the `fw_options` aggregate, so
	// write both (delete-first above guarantees no stale disagreement).
	// update_post_meta() UNSLASHES what it stores, so wp_slash() the value first. Without it every
	// backslash in the JSON is stripped: escaped newlines and unicode turn into stray letters, and an
	// escaped quote in element markup breaks the JSON outright (the page then renders nothing).
	update_post_meta( $post_id, 'fw:opt:ext:pb:page-builder:json', wp_slash( $json ) );
	update_post_meta( $post_id, 'fw:opt:ext:pb:page-builder:builder_active', true );
	$fw = get_post_meta( $post_id, 'fw_options', true ); if ( ! is_array( $fw ) ) { $fw = array(); }
	$fw['page-builder'] = array( 'json' => $json, 'builder_active' => true );
	update_post_meta( $post_id, 'fw_options', wp_slash( $fw ) );
	if ( class_exists( 'FW_Cache' ) ) { try { FW_Cache::del( 'fw:ext:page-builder:json-to-shortcodes/' . $post_id ); } catch ( Exception $e ) {} }

	// Report effects present in the stored tree (front-end verify with curl — see the doc).
	$fx = array();
	foreach ( array( '"mode":"keyframes"' => 'scroll-keyframes', '"effect":"' => 'gsap/entrance', '"mode":"wipe"' => 'scroll-reveal', '"role":"layer"' => 'parallax' ) as $needle => $label ) {
		$c = substr_count( $json, $needle ); if ( $c ) { $fx[] = "$label:$c"; }
	}
	return "OK post #$post_id \"$title\" (builder editable) -> " . get_permalink( $post_id ) . "\n  effects in tree: " . ( $fx ? implode( ', ', $fx ) : '(none)' );
}

endif;
