<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue scripts and styles
 */

// Remove parent theme's default enqueues.
add_action( 'wp_enqueue_scripts', 'understrap_remove_scripts', 20 );
function understrap_remove_scripts() {
	wp_dequeue_style( 'understrap-styles' );
	wp_deregister_style( 'understrap-styles' );

	wp_dequeue_script( 'understrap-scripts' );
	wp_deregister_script( 'understrap-scripts' );
}

// Child theme styles/scripts, incl. jQuery (footer-loaded, no migrate).
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );
function theme_enqueue_styles() {
	$the_theme = wp_get_theme();

	wp_enqueue_style( 'child-understrap-styles', get_stylesheet_directory_uri() . '/css/child-theme.min.css', array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'parent-style', get_stylesheet_directory_uri() . '/style.css', array(), $the_theme->get( 'Version' ) );
	

	if ( ! is_admin() ) {
		wp_deregister_script( 'jquery' );
		wp_register_script( 'jquery', includes_url( '/js/jquery/jquery.min.js' ), array(), null, true );
	}
	wp_enqueue_script( 'jquery' );

	wp_enqueue_script( 'child-understrap-scripts', get_stylesheet_directory_uri() . '/js/child-theme.min.js', array(), $the_theme->get( 'Version' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

// Strip jquery-migrate now that we register our own jQuery build.
add_action( 'wp_default_scripts', 'jj_remove_jquery_migrate' );
function jj_remove_jquery_migrate( $scripts ) {
	if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
		$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}
}

/**
 * Theme setup
 */

add_action( 'after_setup_theme', 'add_child_theme_textdomain' );
function add_child_theme_textdomain() {
	load_child_theme_textdomain( 'understrap-child', get_stylesheet_directory() . '/languages' );
}

register_nav_menus( array(
	'primary'   => __( 'Primary Navigation', 'understrap' ),
	'secondary' => __( 'Secondary Navigation', 'understrap' ),
) );



/**
 * Shortcodes
 */

add_shortcode( 'wpb_childpages', 'wpb_list_child_pages' );
function wpb_list_child_pages() {
	global $post;

	$parent_id  = ( is_page() && $post->post_parent ) ? $post->post_parent : $post->ID;
	$childpages = wp_list_pages( 'sort_column=menu_order&title_li=&child_of=' . $parent_id . '&echo=0' );

	return $childpages ? '<ul class="wpb_page_list">' . $childpages . '</ul>' : '';
}


/**
 * 2026 refresh: dark interior pages + case study template
 */

// Case studies in reading order. Images and blurbs match the home page cards.
function jjd_case_studies() {
	$img = get_stylesheet_directory_uri() . '/img/';
	return array(
		700 => array( 'img' => $img . 'swamp-thumb.jpg',  'blurb' => "Rebuilt and rebranded one of North Florida's most prominent tourism organizations." ),
		534 => array( 'img' => $img . 'rocket-thumb.jpg', 'blurb' => "Developed the online presence for Florida's largest veteran-focused non-profits." ),
		116 => array( 'img' => $img . 'hotdog-thumb.jpg', 'blurb' => "Designed and developed the website for one of the nation's oldest food manufacturers." ),
		13  => array( 'img' => $img . 'church-thumb.jpg', 'blurb' => "Reimagined the online reputation for Tallahassee's largest Episcopal church." ),
		1082 => array( 'img' => $img . 'wos-thumb.jpg', 'blurb' => "Brought one consistent set of headings, buttons and navigation to Tallahassee's free festival of literature and music." ),
	);
}

// Current, previous and next case study for a page ID, or null.
function jjd_case_study_nav( $id ) {
	$all = array_filter(
		jjd_case_studies(),
		function ( $pid ) use ( $id ) {
			return $pid === $id || 'publish' === get_post_status( $pid );
		},
		ARRAY_FILTER_USE_KEY
	);
	if ( ! isset( $all[ $id ] ) ) {
		return null;
	}
	$ids = array_keys( $all );
	$i   = array_search( $id, $ids, true );
	$n   = count( $ids );
	$out = array();
	foreach ( array( 'current' => $i, 'prev' => ( $i - 1 + $n ) % $n, 'next' => ( $i + 1 ) % $n ) as $key => $idx ) {
		$pid         = $ids[ $idx ];
		$out[ $key ] = $all[ $pid ] + array(
			'title' => wp_specialchars_decode( get_the_title( $pid ), ENT_QUOTES ),
			'url'   => get_permalink( $pid ),
		);
	}
	return $out;
}

// Body classes: dark ground on every interior page except the old shop pages.
add_filter( 'body_class', 'jjd_refresh_body_class' );
function jjd_refresh_body_class( $classes ) {
	if ( ! is_front_page() && ! is_page( array( 524, 525, 526, 527 ) ) ) {
		$classes[] = 'jjd-dark';
	}
	if ( is_page() && isset( jjd_case_studies()[ get_queried_object_id() ] ) ) {
		$classes[] = 'jjd-cs';
	}
	return $classes;
}

add_action( 'wp_enqueue_scripts', 'jjd_refresh_styles', 20 );
function jjd_refresh_styles() {
	$file = '/css/jjd-2026.css';
	wp_enqueue_style( 'jjd-2026', get_stylesheet_directory_uri() . $file, array( 'parent-style' ), filemtime( get_stylesheet_directory() . $file ) );
}


/**
 * Split a case study's blocks into cover lede, meta rail and body.
 * Content in the editor is unchanged: the first .interior-hero block becomes the
 * cover lede, the first Responsibilities/Role/Tools row becomes the rail, and every
 * h2 in the body gets an id for the section links.
 */
function jjd_case_study_parts( $id ) {
	$blocks = parse_blocks( get_post_field( 'post_content', $id ) );
	$lede   = '';
	$meta   = array();
	$rest   = array();
	$found_meta = false;

	foreach ( $blocks as $b ) {
		$class = isset( $b['attrs']['className'] ) ? $b['attrs']['className'] : '';
		if ( '' === $lede && 'core/columns' === $b['blockName'] && false !== strpos( $class, 'interior-hero' ) ) {
			$lede = trim( wp_strip_all_tags( render_block( $b ) ) );
			continue;
		}
		if ( ! $found_meta && 'core/columns' === $b['blockName'] ) {
			$html = render_block( $b );
			if ( preg_match( '#<strong>\s*(Responsibilities|Role|Tools)#i', $html ) ) {
				preg_match_all( '#<p[^>]*>(.*?)</p>#s', $html, $ps );
				foreach ( $ps[1] as $p ) {
					if ( ! preg_match( '#<strong>(.*?)</strong>(.*)#s', $p, $m ) ) {
						continue;
					}
					$label = trim( wp_strip_all_tags( $m[1] ) );
					$value = trim( preg_replace( '#^(\s*<br\s*/?>\s*)+#i', '', $m[2] ) );
					if ( '' !== $label && '' !== $value ) {
						$meta[] = array( 'label' => $label, 'value' => $value );
					}
				}
				$found_meta = true;
				continue;
			}
		}
		$rest[] = $b;
	}

	// Drop spacer blocks left at the very top.
	while ( $rest && ( null === $rest[0]['blockName'] && '' === trim( $rest[0]['innerHTML'] ) || 'core/spacer' === $rest[0]['blockName'] ) ) {
		array_shift( $rest );
	}

	$body     = apply_filters( 'the_content', serialize_blocks( $rest ) );
	$sections = array();
	$body     = preg_replace_callback(
		'#<h2([^>]*)>(.*?)</h2>#s',
		function ( $m ) use ( &$sections ) {
			$label = trim( wp_strip_all_tags( $m[2] ) );
			if ( '' === $label || false !== strpos( $m[1], ' id=' ) ) {
				return $m[0];
			}
			$slug = sanitize_title( $label );
			$base = $slug;
			$n    = 2;
			while ( isset( $sections[ $slug ] ) ) {
				$slug = $base . '-' . $n++;
			}
			$sections[ $slug ] = $label;
			return '<h2 id="' . esc_attr( $slug ) . '"' . $m[1] . '>' . $m[2] . '</h2>';
		},
		$body
	);

	return array( 'lede' => $lede, 'meta' => $meta, 'sections' => $sections, 'body' => $body );
}

// Case study rail: mark the section in view.
add_action( 'wp_footer', 'jjd_case_study_toc_script' );
function jjd_case_study_toc_script() {
	if ( ! is_page( array_keys( jjd_case_studies() ) ) ) {
		return;
	}
	?>
<script>
(function () {
	var links = document.querySelectorAll('.jj-cs-toc a');
	if (!links.length || !('IntersectionObserver' in window)) return;
	var byId = {};
	links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (!e.isIntersecting) return;
			links.forEach(function (a) { a.classList.remove('is-on'); a.removeAttribute('aria-current'); });
			var a = byId[e.target.id];
			if (a) { a.classList.add('is-on'); a.setAttribute('aria-current', 'true'); }
		});
	}, { rootMargin: '-25% 0px -65% 0px' });
	Object.keys(byId).forEach(function (id) { var el = document.getElementById(id); if (el) io.observe(el); });
})();
</script>
	<?php
}


// Cache-bust style.css by file date (Cloudflare keeps the old file while ?ver is unchanged).
add_action( 'wp_enqueue_scripts', 'jjd_version_parent_style', 15 );
function jjd_version_parent_style() {
	$file = get_stylesheet_directory() . '/style.css';
	wp_dequeue_style( 'parent-style' );
	wp_deregister_style( 'parent-style' );
	wp_enqueue_style( 'parent-style', get_stylesheet_directory_uri() . '/style.css', array( 'child-understrap-styles' ), filemtime( $file ) );
}

// Images: the theme's own zoom (js/jjd-zoom.js) replaces the core lightbox.
add_filter( 'render_block_data', 'jjd_disable_core_lightbox' );
function jjd_disable_core_lightbox( $block ) {
	if ( isset( $block['blockName'] ) && 'core/image' === $block['blockName'] ) {
		$block['attrs']['lightbox'] = array( 'enabled' => false );
	}
	return $block;
}

add_action( 'wp_enqueue_scripts', 'jjd_zoom_script', 20 );
function jjd_zoom_script() {
	if ( is_front_page() || is_page( array( 524, 525, 526, 527 ) ) ) {
		return;
	}
	$file = '/js/jjd-zoom.js';
	wp_enqueue_script( 'jjd-zoom', get_stylesheet_directory_uri() . $file, array(), filemtime( get_stylesheet_directory() . $file ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
