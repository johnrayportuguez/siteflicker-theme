<?php
/**
 * A clean, curated block editor: short inserter, no remote clutter, robots in the inserter,
 * a Project details panel and two helpful dashboard widgets.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

// No remote / core pattern clutter, Openverse or font library.
add_filter( 'should_load_remote_block_patterns', '__return_false' );
add_action(
	'init',
	function () {
		remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
	}
);
add_filter(
	'block_editor_settings_all',
	function ( $settings ) {
		$settings['enableOpenverseMediaCategory'] = false;
		$settings['fontLibraryEnabled']           = false;
		$settings['canLockBlocks']                = true;
		return $settings;
	}
);

// Hide rarely needed blocks from the inserter (they still render if ever used).
add_filter(
	'register_block_type_args',
	function ( $args, $name ) {
		$hidden = array(
			'core/verse', 'core/pullquote', 'core/archives', 'core/calendar', 'core/rss', 'core/tag-cloud',
			'core/latest-comments', 'core/page-list', 'core/loginout', 'core/term-description', 'core/nextpage',
			'core/more', 'core/freeform', 'core/html', 'core/shortcode', 'core/footnotes', 'core/avatar',
			'core/post-author-name', 'core/post-comments-form', 'core/comments', 'core/latest-posts',
			'core/categories', 'core/media-text', 'core/text-columns', 'core/legacy-widget', 'core/widget-group',
			'core/home-link', 'core/query-title', 'core/post-terms', 'core/read-more',
		);
		if ( in_array( $name, $hidden, true ) ) {
			$args['supports']             = $args['supports'] ?? array();
			$args['supports']['inserter'] = false;
		}
		return $args;
	},
	10,
	2
);

// Editor script: robot variations, project details panel, button style tidy-up.
add_action(
	'enqueue_block_editor_assets',
	function () {
		$file = SF_DIR . '/assets/js/editor.js';
		wp_enqueue_script(
			'siteflicker-editor',
			SF_URI . '/assets/js/editor.js',
			array( 'wp-blocks', 'wp-dom-ready', 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-data', 'wp-core-data', 'wp-i18n' ),
			SF_VERSION . '.' . filemtime( $file ),
			true
		);
		wp_localize_script( 'siteflicker-editor', 'SF', array( 'bots' => SF_URI . '/assets/bots/' ) );
	}
);

/**
 * Dashboard: remove noise, add "Editing your site" and "To-do".
 */
add_action(
	'wp_dashboard_setup',
	function () {
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
		remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
		remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );

		wp_add_dashboard_widget( 'sf_help', __( 'Editing your site', 'siteflicker' ), 'sf_dashboard_help' );
		wp_add_dashboard_widget( 'sf_todo', __( 'To-do: placeholders to fill in', 'siteflicker' ), 'sf_dashboard_todo' );
	}
);

/** Dashboard help widget. */
function sf_dashboard_help() {
	$items = array(
		array( __( 'Change any text', 'siteflicker' ), __( 'Pages → open a page → click the text and type. Use List View (≡ icon, top-left) to jump to a named section like "Hero" or "Timeline".', 'siteflicker' ) ),
		array( __( 'Swap an image or screenshot', 'siteflicker' ), __( 'Click the image → Replace. Project screenshots are each project\'s Featured image.', 'siteflicker' ) ),
		array( __( 'Change a link or button', 'siteflicker' ), __( 'Click the button or linked text → the link icon in the toolbar.', 'siteflicker' ) ),
		array( __( 'Phone, email, socials', 'siteflicker' ), __( 'Edit the synced pattern "Contact links" once (Appearance → Editor → Patterns). It updates everywhere.', 'siteflicker' ) ),
		array( __( 'Menu, header, footer', 'siteflicker' ), __( 'Appearance → Editor → Patterns → Template parts → Header / Footer.', 'siteflicker' ) ),
		array( __( 'Add a job to the timeline', 'siteflicker' ), __( 'Resume page → List View → select a "Role" group → ⋮ → Duplicate, then edit the text.', 'siteflicker' ) ),
		array( __( 'Add a project or app', 'siteflicker' ), __( 'Projects → Add new. Fill in "Project details" in the sidebar, pick a Type and set a Featured image.', 'siteflicker' ) ),
		array( __( 'Robots and effects', 'siteflicker' ), __( 'Insert "Robot: …" from the inserter. Robot speech lines are its caption (separate lines with |). Effects are under Styles in the block sidebar.', 'siteflicker' ) ),
		array( __( 'Analytics, open-to-work badge', 'siteflicker' ), __( 'Settings → SiteFlicker.', 'siteflicker' ) ),
	);
	echo '<ul style="margin:0">';
	foreach ( $items as $i ) {
		printf( '<li style="margin-bottom:.6em"><strong>%s</strong><br><span style="color:#50575e">%s</span></li>', esc_html( $i[0] ), esc_html( $i[1] ) );
	}
	echo '</ul>';
}

/** Lists posts that still contain "[Edit" placeholders. */
function sf_dashboard_todo() {
	global $wpdb;
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT ID, post_title, post_type FROM {$wpdb->posts} WHERE post_status IN ('publish','draft') AND post_type IN ('page','post','project','wp_block','wp_template_part') AND post_content LIKE '%[Edit%' ORDER BY post_type, post_title LIMIT 40"
	);
	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'All placeholders are filled in. 🎉', 'siteflicker' ) . '</p>';
		return;
	}
	echo '<p>' . esc_html__( 'These still contain "[Edit: …]" placeholder text:', 'siteflicker' ) . '</p><ul>';
	foreach ( $rows as $r ) {
		$link = 'wp_block' === $r->post_type ? admin_url( 'site-editor.php?postType=wp_block&postId=' . $r->ID ) : get_edit_post_link( $r->ID );
		printf( '<li><a href="%s">%s</a> <span style="color:#50575e">(%s)</span></li>', esc_url( (string) $link ), esc_html( $r->post_title ), esc_html( $r->post_type ) );
	}
	echo '</ul>';
}
