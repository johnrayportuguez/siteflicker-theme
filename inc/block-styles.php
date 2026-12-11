<?php
/**
 * Block style variations (the effect switches shown in the Styles panel) and pattern categories.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		$styles = array(
			'core/group'                => array(
				'glass-card'      => __( 'Glass card', 'siteflicker' ),
				'gradient-border' => __( 'Gradient border', 'siteflicker' ),
				'timeline'        => __( 'Timeline (scroll-linked)', 'siteflicker' ),
				'terminal'        => __( 'Terminal window', 'siteflicker' ),
			),
			'core/column'               => array(
				'glass-card'      => __( 'Glass card', 'siteflicker' ),
				'gradient-border' => __( 'Gradient border', 'siteflicker' ),
			),
			'core/heading'              => array(
				'glow'     => __( 'Glow text', 'siteflicker' ),
				'decode'   => __( 'Decode on scroll', 'siteflicker' ),
				'count-up' => __( 'Count up', 'siteflicker' ),
			),
			'core/paragraph'            => array(
				'prompt'     => __( 'Prompt label', 'siteflicker' ),
				'typewriter' => __( 'Typewriter', 'siteflicker' ),
				'marquee'    => __( 'Marquee', 'siteflicker' ),
				'tags'       => __( 'Tags', 'siteflicker' ),
				'badge'      => __( 'Status badge', 'siteflicker' ),
			),
			'core/button'               => array(
				'glass-pill'      => __( 'Glass pill', 'siteflicker' ),
				'gradient-border' => __( 'Gradient border', 'siteflicker' ),
			),
			'core/buttons'              => array(
				'filter-chips' => __( 'Filter chips', 'siteflicker' ),
			),
			'core/image'                => array(
				'robot'         => __( 'Robot', 'siteflicker' ),
				'browser-frame' => __( 'Browser frame', 'siteflicker' ),
			),
			'core/post-featured-image'  => array(
				'browser-frame' => __( 'Browser frame', 'siteflicker' ),
			),
			'core/list'                 => array(
				'commands' => __( 'Terminal commands', 'siteflicker' ),
				'chips'    => __( 'Chips', 'siteflicker' ),
			),
		);
		foreach ( $styles as $block => $variations ) {
			foreach ( $variations as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}

		$cats = array(
			'sf-pages'     => __( 'SiteFlicker: Full pages', 'siteflicker' ),
			'sf-hero'      => __( 'SiteFlicker: Hero', 'siteflicker' ),
			'sf-sections'  => __( 'SiteFlicker: Sections', 'siteflicker' ),
			'sf-work'      => __( 'SiteFlicker: Work', 'siteflicker' ),
			'sf-resume'    => __( 'SiteFlicker: Resume', 'siteflicker' ),
			'sf-contact'   => __( 'SiteFlicker: Contact', 'siteflicker' ),
			'sf-robots'    => __( 'SiteFlicker: Robots', 'siteflicker' ),
			'sf-utilities' => __( 'SiteFlicker: Utilities', 'siteflicker' ),
		);
		foreach ( $cats as $slug => $label ) {
			register_block_pattern_category( $slug, array( 'label' => $label ) );
		}
	}
);
