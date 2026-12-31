<?php
/**
 * Page cache without a plugin. Off until Settings → SiteFlicker → Page cache is ticked.
 *
 * Finished pages are saved as wp-content/cache/siteflicker/<path>/index.html. The rules from
 * sf_cache_rules(), pasted above "# BEGIN WordPress" in .htaccess, let Apache serve them
 * without starting WordPress. Without those rules the files are saved but never used.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

/** Is the cache switched on? */
function sf_cache_on() {
	return (bool) get_option( 'sf_page_cache', 0 );
}

/** Cache folder, no trailing slash. */
function sf_cache_dir() {
	return WP_CONTENT_DIR . '/cache/siteflicker';
}

/** File for a URL path, or '' when the path is not a plain page address. */
function sf_cache_file( $path ) {
	return preg_match( '#^/(?:[a-z0-9-]+/)*$#', $path ) ? sf_cache_dir() . $path . 'index.html' : '';
}

/** Rules for .htaccess. */
function sf_cache_rules() {
	$host = preg_quote( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$rel  = '/' . trim( str_replace( wp_normalize_path( ABSPATH ), '', wp_normalize_path( sf_cache_dir() ) ), '/' );
	return implode(
		"\n",
		array(
			'# BEGIN SiteFlicker cache',
			'<IfModule mod_rewrite.c>',
			'RewriteEngine On',
			'RewriteCond %{REQUEST_METHOD} ^(GET|HEAD)$',
			'RewriteCond %{HTTP_HOST} ^' . $host . '$ [NC]',
			'RewriteCond %{HTTPS} =on [OR]',
			'RewriteCond %{HTTP:X-Forwarded-Proto} =https',
			'RewriteCond %{QUERY_STRING} ^$',
			'RewriteCond %{HTTP_COOKIE} !(wordpress_logged_in|wp-postpass|comment_author) [NC]',
			'RewriteCond %{DOCUMENT_ROOT}' . $rel . '%{REQUEST_URI}index.html -f',
			'RewriteRule ^(.*/)?$ ' . $rel . '%{REQUEST_URI}index.html [L]',
			'</IfModule>',
			'# END SiteFlicker cache',
		)
	);
}

/** May this request be saved for everyone? */
function sf_cache_allowed() {
	if ( ! sf_cache_on() || is_user_logged_in() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! empty( $_SERVER['QUERY_STRING'] ) ) {
		return false;
	}
	if ( strtolower( $_SERVER['HTTP_HOST'] ?? '' ) !== strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) ) {
		return false;
	}
	if ( is_404() || is_search() || is_preview() || is_feed() || is_robots() || is_customize_preview() || post_password_required() ) {
		return false;
	}
	foreach ( array_keys( $_COOKIE ) as $name ) {
		if ( preg_match( '#^(wordpress_logged_in|wp-postpass|comment_author)#', $name ) ) {
			return false;
		}
	}
	return '' !== sf_cache_file( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) );
}

// Start late: redirects have already happened and a template is about to be printed.
add_filter(
	'template_include',
	function ( $template ) {
		if ( sf_cache_allowed() ) {
			ob_start( 'sf_cache_store' );
		}
		return $template;
	},
	PHP_INT_MAX
);

/** Save the finished page. Always returns the page unchanged. */
function sf_cache_store( $html ) {
	if ( 200 !== http_response_code() || false === stripos( $html, '</html>' ) ) {
		return $html;
	}
	$file = sf_cache_file( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) );
	if ( '' === $file || ! wp_mkdir_p( dirname( $file ) ) ) {
		return $html;
	}
	$tmp = $file . '.' . getmypid() . '.tmp';
	// Write first, rename after: visitors never get a half-written file.
	if ( false !== file_put_contents( $tmp, $html . "\n<!-- cached " . gmdate( 'c' ) . ' -->' ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
		rename( $tmp, $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $html;
}

/** Delete saved pages: all of them, or only those older than $age seconds. */
function sf_cache_clear( $age = 0 ) {
	$dir = sf_cache_dir();
	if ( ! is_dir( $dir ) ) {
		return;
	}
	$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
	foreach ( $files as $f ) {
		if ( $f->isFile() && ( ! $age || $f->getMTime() < time() - $age ) ) {
			@unlink( $f->getPathname() ); // phpcs:ignore
		}
	}
}

/** Clear once, at the end of the request that changed something, then rebuild in the background. */
function sf_cache_changed() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	add_action(
		'shutdown',
		function () {
			sf_cache_clear();
			if ( sf_cache_on() && ! wp_next_scheduled( 'sf_cache_warm' ) ) {
				wp_schedule_single_event( time() + 30, 'sf_cache_warm' );
			}
		},
		0
	);
}
foreach ( array( 'deleted_post', 'created_term', 'edited_term', 'delete_term', 'wp_update_nav_menu', 'switch_theme', 'customize_save_after', 'upgrader_process_complete', 'activated_plugin', 'deactivated_plugin', 'wp_ajax_edit-theme-plugin-file' ) as $sf_hook ) {
	add_action( $sf_hook, 'sf_cache_changed', 1, 0 );
}
add_action(
	'save_post',
	function ( $id, $post ) {
		if ( ! wp_is_post_revision( $id ) && ! wp_is_post_autosave( $id ) && 'auto-draft' !== $post->post_status ) {
			sf_cache_changed();
		}
	},
	10,
	2
);
foreach ( array( 'updated_option', 'added_option' ) as $sf_hook ) {
	add_action(
		$sf_hook,
		function ( $name ) {
			$watch = array( 'blogname', 'blogdescription', 'show_on_front', 'page_on_front', 'page_for_posts', 'posts_per_page', 'permalink_structure', 'blog_public', 'date_format', 'timezone_string', 'gmt_offset', 'site_icon' );
			if ( in_array( $name, $watch, true ) || 0 === strpos( $name, 'sf_' ) ) {
				sf_cache_changed();
			}
		}
	);
}

/** Hourly: drop pages older than 12 hours and save the missing ones again. */
add_action(
	'init',
	function () {
		$next = wp_next_scheduled( 'sf_cache_hourly' );
		if ( sf_cache_on() && ! $next ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', 'sf_cache_hourly' );
		} elseif ( ! sf_cache_on() && $next ) {
			wp_clear_scheduled_hook( 'sf_cache_hourly' );
		}
	}
);
add_action(
	'sf_cache_hourly',
	function () {
		sf_cache_clear( 12 * HOUR_IN_SECONDS );
		sf_cache_warm();
	}
);
add_action( 'sf_cache_warm', 'sf_cache_warm' );

/** Visit public pages that have no saved copy, a few per run. */
function sf_cache_warm() {
	if ( ! sf_cache_on() ) {
		return;
	}
	$ids = get_posts(
		array(
			'post_type'   => array( 'page', 'post', 'project' ),
			'post_status' => 'publish',
			'numberposts' => 100,
			'orderby'     => array( 'post_type' => 'ASC', 'menu_order' => 'ASC' ),
			'fields'      => 'ids',
		)
	);
	$n = 0;
	foreach ( $ids as $id ) {
		$url  = get_permalink( $id );
		$file = sf_cache_file( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		if ( '' === $file || is_file( $file ) ) {
			continue;
		}
		wp_remote_get( $url, array( 'timeout' => 10, 'redirection' => 0 ) );
		if ( ++$n >= 20 ) {
			wp_schedule_single_event( time() + 60, 'sf_cache_warm' );
			break;
		}
	}
}

/**
 * Pages served by Apache never start WordPress, so its scheduled jobs (including scheduled posts)
 * would stall. Each visit asks for them quietly once the browser is idle.
 */
add_action(
	'wp_footer',
	function () {
		if ( ! sf_cache_allowed() ) {
			return;
		}
		printf(
			"<script>(window.requestIdleCallback||function(f){setTimeout(f,4000)})(function(){fetch(%s,{priority:'low',credentials:'omit'}).catch(function(){})},{timeout:8000});</script>\n",
			wp_json_encode( wp_parse_url( site_url( '/wp-cron.php' ), PHP_URL_PATH ) )
		);
	},
	100
);

/**
 * Hourly: publish scheduled posts that missed their time.
 *
 * WordPress gives each scheduled post a one-off job. If that job is lost, the post waits forever
 * ("Missed schedule"). This runs whether or not the page cache is on.
 */
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'sf_late_posts' ) ) {
			wp_schedule_event( time() + 5 * MINUTE_IN_SECONDS, 'hourly', 'sf_late_posts' );
		}
	}
);
add_action(
	'sf_late_posts',
	function () {
		$late = get_posts(
			array(
				'post_type'   => 'post',
				'post_status' => 'future',
				'numberposts' => 3,
				'orderby'     => 'date',
				'order'       => 'ASC',
				'fields'      => 'ids',
				'date_query'  => array(
					array(
						'column' => 'post_date_gmt',
						'before' => gmdate( 'Y-m-d H:i:s', time() - 2 * MINUTE_IN_SECONDS ),
					),
				),
			)
		);
		foreach ( $late as $id ) {
			wp_publish_post( $id );
		}
	}
);
add_action(
	'switch_theme',
	function () {
		wp_clear_scheduled_hook( 'sf_late_posts' );
	}
);
