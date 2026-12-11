<?php
/**
 * Projects (case studies and apps) with a type taxonomy and editable meta.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'project',
			array(
				'labels'        => array(
					'name'          => __( 'Projects', 'siteflicker' ),
					'singular_name' => __( 'Project', 'siteflicker' ),
					'add_new_item'  => __( 'Add new project', 'siteflicker' ),
					'edit_item'     => __( 'Edit project', 'siteflicker' ),
					'all_items'     => __( 'All projects', 'siteflicker' ),
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => false,
				'rewrite'       => array( 'slug' => 'work' ),
				'menu_icon'     => 'dashicons-portfolio',
				'menu_position' => 5,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions', 'page-attributes' ),
			)
		);

		register_taxonomy(
			'project_type',
			'project',
			array(
				'labels'            => array(
					'name'          => __( 'Project types', 'siteflicker' ),
					'singular_name' => __( 'Project type', 'siteflicker' ),
					'menu_name'     => __( 'Types', 'siteflicker' ),
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'work-type' ),
			)
		);

		$fields = array(
			'sf_client'   => __( 'Client', 'siteflicker' ),
			'sf_industry' => __( 'Industry', 'siteflicker' ),
			'sf_year'     => __( 'Year', 'siteflicker' ),
			'sf_live_url' => __( 'Live URL', 'siteflicker' ),
			'sf_stack'    => __( 'Stack', 'siteflicker' ),
		);
		foreach ( $fields as $key => $label ) {
			register_post_meta(
				'project',
				$key,
				array(
					'type'              => 'string',
					'label'             => $label,
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => '',
					'sanitize_callback' => 'sf_live_url' === $key ? 'esc_url_raw' : 'sanitize_text_field',
					'auth_callback'     => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
);
