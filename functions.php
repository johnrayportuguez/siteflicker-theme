<?php
/**
 * SiteFlicker theme bootstrap.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

define( 'SF_VERSION', '1.1.1' );
define( 'SF_DIR', get_template_directory() );
define( 'SF_URI', get_template_directory_uri() );

foreach ( array( 'markup', 'content', 'landing', 'patterns', 'setup', 'post-types', 'block-styles', 'render', 'editor', 'settings', 'seo', 'analytics', 'page-cache', 'seed' ) as $sf_file ) {
	require_once SF_DIR . '/inc/' . $sf_file . '.php';
}
