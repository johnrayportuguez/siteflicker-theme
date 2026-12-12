<?php
/**
 * Theme supports, assets and performance clean-up.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		remove_theme_support( 'core-block-patterns' );
		add_post_type_support( 'page', 'excerpt' );
		add_editor_style( 'assets/css/site.css' );
		add_image_size( 'sf-card', 800, 600, true );
	}
);

/**
 * Front-end assets. One stylesheet and one deferred script for the whole site.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$css = SF_DIR . '/assets/css/site.css';
		$js  = SF_DIR . '/assets/js/main.js';
		wp_register_style( 'siteflicker', false, array(), SF_VERSION . '.' . filemtime( $css ) );
		wp_enqueue_style( 'siteflicker' );
		wp_add_inline_style( 'siteflicker', sf_inline_css( $css ) );
		wp_enqueue_script(
			'siteflicker',
			SF_URI . '/assets/js/main.js',
			array(),
			SF_VERSION . '.' . filemtime( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

// Load core block CSS only for blocks actually on the page.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );
// Keep code-style text intact ("--me" must not become an en dash).
add_filter( 'run_wptexturize', '__return_false' );

/**
 * /favicon.ico: WordPress redirects it to its own grey "W" logo when no Site Icon is set.
 * Search engines use this path as a fallback, so send it to the theme's favicon instead.
 */
add_action(
	'do_faviconico',
	function () {
		if ( ! has_site_icon() ) {
			wp_redirect( SF_URI . '/assets/brand/favicon.ico', 301 ); // phpcs:ignore WordPress.Security.SafeRedirect
			exit;
		}
	}
);

/**
 * Head: font preload, favicons, theme colour, no-JS fallback marker.
 */
add_action(
	'wp_head',
	function () {
		$u = SF_URI . '/assets';
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $u . '/fonts/jetbrains-mono.woff2' ) );
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $u . '/fonts/inter.woff2' ) );
		if ( ! has_site_icon() ) {
			// ?v= changes whenever the icon file changes, so browsers drop their cached favicon.
			$v = function ( $f ) use ( $u ) {
				return esc_url( $u . '/brand/' . $f . '?v=' . filemtime( SF_DIR . '/assets/brand/' . $f ) );
			};
			printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", $v( 'favicon.svg' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			printf( '<link rel="icon" href="%s" sizes="48x48">' . "\n", $v( 'favicon.ico' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			printf( '<link rel="apple-touch-icon" href="%s">' . "\n", $v( 'apple-touch-icon.png' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			printf( '<link rel="manifest" href="%s">' . "\n", $v( 'site.webmanifest' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<meta name="theme-color" content="#060A0D">' . "\n";
		echo '<meta name="color-scheme" content="dark light">' . "\n";
	},
	1
);

/**
 * Light / dark mode: set data-theme on <html> before anything paints, so there is no flash.
 * Order: the visitor's own choice (saved in localStorage), then the default from Settings → SiteFlicker.
 */
add_action(
	'wp_head',
	function () {
		$mode = get_option( 'sf_color_mode', 'dark' );
		$mode = in_array( $mode, array( 'dark', 'light', 'system' ), true ) ? $mode : 'dark';
		?>
<script>(function(d){var t;try{t=localStorage.getItem('sf-theme')}catch(e){}if(t!=='light'&&t!=='dark'){t=<?php echo wp_json_encode( $mode ); ?>;if(t==='system'){d.documentElement.setAttribute('data-sf-system','1');t=matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'}}d.documentElement.setAttribute('data-theme',t);var m=d.querySelector('meta[name=theme-color]');if(m)m.content=t==='light'?'#F3F7F5':'#060A0D';try{var x=+sessionStorage.getItem('sf-mx');sessionStorage.removeItem('sf-mx');if(x&&Date.now()-x<5000&&!matchMedia('(prefers-reduced-motion: reduce)').matches)d.documentElement.classList.add('sf-mx-in')}catch(e){}})(document);</script>
		<?php
	},
	2
);

// Remove emoji scripts, oEmbed discovery and other head bloat.
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	}
);
add_filter( 'emoji_svg_url', '__return_false' );

// Store new JPEG/PNG uploads as WebP when the server supports it.
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$formats['image/jpeg'] = 'image/webp';
			$formats['image/png']  = 'image/webp';
		}
		return $formats;
	}
);

// Allow the theme's own SVG robots/logo to be referenced as images (no SVG uploads are enabled).
add_action(
	'wp_body_open',
	function () {
		echo '<a class="skip-link screen-reader-text" href="#main">' . esc_html__( 'Skip to content', 'siteflicker' ) . '</a>';
		echo '<div class="sf-progress" aria-hidden="true"></div>';
	}
);

/**
 * The stylesheet printed inside <head> instead of linked, so the first paint does not wait for a
 * second download. Comments and extra whitespace are stripped and relative url()s made absolute.
 * Cached until the file changes.
 *
 * @param string $file Path to site.css.
 * @return string
 */
function sf_inline_css( $file ) {
	$key = 'sf_css_' . md5( $file . filemtime( $file ) . SF_URI );
	$css = get_transient( $key );
	if ( false !== $css ) {
		return $css;
	}
	$css = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$css = preg_replace( '#/\*.*?\*/#s', '', $css );
	$css = preg_replace( '#\s+#', ' ', $css );
	$css = preg_replace( '#\s*([{};,])\s*#', '$1', $css );
	$css = str_replace( ';}', '}', $css );
	$css = str_replace( 'url(../', 'url(' . SF_URI . '/assets/', $css );
	$css = trim( $css );
	set_transient( $key, $css, MONTH_IN_SECONDS );
	return $css;
}

/** Print small core block stylesheets (the menu's, for example) inline as well. */
add_filter(
	'styles_inline_size_limit',
	function () {
		return 60000;
	}
);
