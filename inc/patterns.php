<?php
/**
 * Block patterns: page layouts, sections, robots and the pieces used by templates.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

/** Header. */
/**
 * Services mega menu: one core Submenu block of plain Link blocks with descriptions.
 * Columns, headings and the card are drawn by CSS from the sf-mm-* classes.
 */
function sf_mega_menu_markup() {
	$link  = function ( $label, $url, $class, $desc = '' ) {
		$a = array( 'label' => $label, 'url' => $url, 'kind' => 'custom', 'className' => $class );
		if ( $desc ) {
			$a['description'] = $desc;
		}
		return sf_c( 'navigation-link', $a, true ) . "\n";
	};
	$inner = '';
	foreach ( array( 'service' => 'sf-mm-svc', 'area' => 'sf-mm-area' ) as $type => $cls ) {
		foreach ( sf_landing_pages() as $p ) {
			if ( $type === $p['type'] ) {
				$inner .= $link( $p['name'], $p['path'], $cls . ' sf-icon-' . $p['icon'], $p['desc'] );
			}
		}
	}
	$inner .= $link( 'Have a project?', '/contact/', 'sf-mm-cta', 'Tell me what you need and I will plan it with you.' );
	$inner .= $link( 'all services →', '/services/', 'sf-mm-all' );
	return sf_c(
		'navigation-submenu',
		array(
			'label'     => 'services',
			'url'       => '/services/',
			'kind'      => 'custom',
			'className' => 'sf-mega',
			'metadata'  => array( 'name' => 'Services mega menu' ),
		)
	) . "\n" . $inner . sf_e( 'navigation-submenu' ) . "\n";
}

function sf_header_markup() {
	$links = array( 'home' => '/', 'work' => '/work/', 'games' => 'https://siteflicker.com/games/', 'services' => '/services/', 'about' => '/about/', 'resume' => '/resume/', 'blog' => '/blog/', 'contact' => '/contact/' );
	$nav   = '';
	foreach ( $links as $label => $url ) {
		if ( 'services' === $label ) {
			$nav .= sf_mega_menu_markup();
			continue;
		}
		$nav .= sf_c(
			'navigation-link',
			array(
				'label' => $label,
				'url'   => $url,
				'kind'  => 'custom',
			),
			true
		) . "\n";
	}
	$navigation = sf_c(
		'navigation',
		array(
			'metadata'    => array( 'name' => 'Main menu' ),
			'overlayMenu' => 'mobile',
			'icon'        => 'menu',
			'openSubmenusOnClick' => false,
			'showSubmenuIcon'     => true,
			'layout'      => array(
				'type'           => 'flex',
				'justifyContent' => 'right',
			),
			'style'       => array( 'spacing' => array( 'blockGap' => '0.15rem' ) ),
		)
	) . "\n" . $nav . sf_e( 'navigation' ) . "\n";
	$logo       = sf_img(
		sf_asset( 'brand/logo.svg' ),
		array(
			'width' => '170px',
			'class' => 'sf-logo',
			'alt'   => 'SiteFlicker – home',
			'link'  => '/',
			'name'  => 'Logo',
		)
	);
	$btn        = sf_buttons( array( array( 'hire --me', '/contact/', array( 'class' => 'sf-hide-mobile' ) ) ), array( 'name' => 'Header button' ) );
	// Light/dark switch: a normal Button whose link is "#theme" (main.js turns it into the toggle).
	$toggle     = sf_buttons( array( array( 'Switch color mode', '#theme', array( 'class' => 'sf-theme-toggle' ) ) ), array( 'name' => 'Light/dark switch' ) );
	$row        = sf_group(
		$logo . sf_group( $navigation . $toggle . $btn, array( 'layout' => 'flex', 'wrap' => false, 'gap' => '30', 'name' => 'Menu and button' ) ),
		array( 'layout' => 'flex', 'justify' => 'space-between', 'wrap' => false, 'name' => 'Header row' )
	);
	return sf_group(
		$row,
		array(
			'tag'     => 'header',
			'class'   => 'sf-header',
			'align'   => 'full',
			'pad'     => array( '20', '20' ),
			'content' => '1320px',
			'name'    => 'Header',
		)
	);
}

/** Footer. */
function sf_footer_markup() {
	$brand  = sf_img(
		sf_asset( 'brand/logo.svg' ),
		array(
			'width' => '170px',
			'class' => 'sf-logo',
			'alt'   => 'SiteFlicker',
			'link'  => '/',
			'name'  => 'Logo',
		)
	);
	$brand .= sf_p( 'Senior Front-End and WordPress development by John Ray Portuguez. Fast, editable websites for businesses in the Philippines and worldwide.', array( 'size' => 'small', 'color' => 'muted' ) );
	$brand .= sf_p( 'open to work', array( 'class' => 'is-style-badge sf-open-to-work' ) );
	$links  = sf_p( 'sitemap', array( 'class' => 'is-style-prompt' ) )
		. sf_list(
			array( '<a href="/work/">work</a>', '<a href="https://siteflicker.com/games/">games</a>', '<a href="/services/">services</a>', '<a href="/about/">about</a>', '<a href="/resume/">resume</a>', '<a href="/blog/">blog</a>', '<a href="/contact/">contact</a>', '<a href="/privacy-policy/">privacy</a>' ),
			array( 'class' => 'sf-footer-links', 'name' => 'Footer links' )
		);
	$lists  = array( 'service' => '', 'area' => '' );
	foreach ( array( 'service' => 'services', 'area' => 'areas' ) as $type => $label ) {
		$items = array();
		foreach ( sf_landing_pages() as $p ) {
			if ( $type === $p['type'] ) {
				$items[] = sf_a( $p['path'], strtolower( $p['name'] ) );
			}
		}
		$lists[ $type ] = sf_p( $label, array( 'class' => 'is-style-prompt' ) ) . sf_list( $items, array( 'class' => 'sf-footer-links', 'name' => ucfirst( $type ) . ' links' ) );
	}
	$cont   = sf_p( 'contact', array( 'class' => 'is-style-prompt' ) )
		. sf_p( 'It\'s {time} in Manila.<br>+63 961 127 6811<br><a href="mailto:johnrayportuguez@gmail.com">johnrayportuguez@gmail.com</a>', array( 'size' => 'small' ) )
		. '<!-- wp:social-links --><ul class="wp-block-social-links"><!-- wp:social-link {"url":"https://gravatar.com/wonderlandsweetlyf224ef7038","service":"gravatar","rel":"me"} /--></ul><!-- /wp:social-links -->'
		. sf_bot( 'flick', '110px', array( 'say' => 'see you soon!|$ exit 0|thanks for visiting ✓' ) );
	$cols   = sf_cols(
		array(
			array( $brand, '36%' ),
			array( $links, '16%' ),
			array( $lists['service'] . $lists['area'], '22%' ),
			array( $cont, '26%' ),
		),
		array( 'name' => 'Footer columns' )
	);
	$bottom = sf_group(
		sf_p( '© {year} SiteFlicker · John Ray Portuguez · Mandaluyong, Metro Manila, Philippines', array( 'size' => 'small', 'color' => 'muted' ) )
		. sf_p( 'built with WordPress blocks', array( 'size' => 'small', 'color' => 'muted', 'class' => 'sf-icon-wordpress' ) ),
		array( 'layout' => 'flex', 'justify' => 'space-between', 'wrap' => true, 'name' => 'Footer bottom', 'mt' => '40' )
	);
	$dock   = sf_group( sf_synced( 'sf_contact_ref', 'siteflicker/contact-links' ), array( 'class' => 'sf-dock', 'layout' => 'default', 'name' => 'Floating contact dock' ) );
	return sf_group(
		$cols . $bottom . $dock,
		array(
			'tag'   => 'footer',
			'class' => 'sf-footer',
			'align' => 'full',
			'pad'   => array( '50', '40' ),
			'name'  => 'Footer',
		)
	);
}

/** Template bodies that need theme asset URLs (robots). */
function sf_tpl_404() {
	return sf_section(
		'Not found',
		sf_cols(
			array(
				array( sf_bot( 'glitch', '280px', array( 'align' => 'center' ) ), '40%', array( 'valign' => 'center' ) ),
				array(
					sf_p( 'error 404', array( 'class' => 'is-style-prompt' ) )
					. sf_h( sf_mark( '404', 'violet' ) . ' · lost in space', array( 'level' => 1 ) )
					. sf_p( 'Glitch took a wrong turn and this page doesn\'t exist (or it moved). Click Glitch to put him back together, then let\'s get you home.', array( 'size' => 'large' ) )
					. sf_buttons(
						array(
							array( 'cd ~/home', '/', array( 'class' => 'sf-icon-home' ) ),
							array( 'ls ./work', '/work/', array( 'style' => 'glass-pill' ) ),
							array( 'contact', '/contact/', array( 'style' => 'glass-pill' ) ),
						)
					),
					'60%',
					array( 'valign' => 'center' ),
				),
			),
			array( 'valign' => 'center' )
		),
		array( 'pad' => array( '70', '70' ) )
	);
}

function sf_tpl_blog_header() {
	return sf_page_header( 'tail -f ./blog', 'Notes and tips', 'Practical notes on WordPress, speed, security and growing your business online.', 'scout' );
}

function sf_tpl_query_header( $type, $prompt ) {
	$inner = sf_p( $prompt, array( 'class' => 'is-style-prompt' ) ) . sf_c( 'query-title', array( 'type' => $type, 'level' => 1 ), true ) . "\n"
		. sf_c( 'term-description', array( 'style' => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|20' ) ) ) ), true ) . "\n";
	return sf_section(
		'Archive header',
		sf_cols(
			array(
				array( $inner, '70%', array( 'valign' => 'center' ) ),
				array( sf_bot( 'scout', '190px', array( 'align' => 'center' ) ), '30%', array( 'valign' => 'center' ) ),
			),
			array( 'valign' => 'center' )
		),
		array( 'pad' => array( '50', '30' ) )
	);
}

function sf_tpl_author_box() {
	return sf_group(
		sf_cols(
			array(
				array( sf_bot( 'flick', '110px' ), '120px', array( 'valign' => 'center' ) ),
				array(
					sf_p( 'author', array( 'class' => 'is-style-prompt' ) )
					. sf_h( 'John Ray Portuguez', array( 'level' => 3, 'size' => 'large' ) )
					. sf_p( 'Senior Front-End and WordPress developer in Manila. 11+ years of building themes, plugins and fast sites at BuddyBoss, Nexcess and for clients worldwide.', array( 'size' => 'small' ) )
					. sf_buttons( array( array( 'work with me', '/contact/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-arrow' ) ) ) ),
					null,
					array( 'valign' => 'center' ),
				),
			),
			array( 'valign' => 'center' )
		),
		array( 'class' => 'is-style-glass-card', 'padx' => '40', 'layout' => 'default', 'name' => 'Author box' )
	);
}

function sf_tpl_project_robot() {
	// Shown as Cartie in the editor; on the site it becomes the bot matching the project type.
	return sf_bot( 'cartie', '150px', array( 'align' => 'center', 'class' => 'is-style-robot sf-project-bot', 'say' => 'shipped ✓|another happy client|live and fast ✓' ) );
}

function sf_testimonials_markup() {
	$q = '';
	for ( $i = 1; $i <= 3; $i++ ) {
		$q .= sf_group(
			sf_p( '“[Edit: paste a real quote from a client or colleague here.]”', array( 'size' => 'large' ) ) . sf_p( '[Edit: Name] · [Edit: Role, Company]', array( 'class' => 'is-style-tags' ) ),
			array( 'class' => 'is-style-glass-card', 'padx' => '40', 'layout' => 'default', 'name' => 'Testimonial ' . $i )
		);
	}
	return sf_section( 'Testimonials', sf_head( 'cat ./reviews', 'What people say' ) . sf_group( $q, array( 'layout' => 'grid', 'min' => '18rem', 'gap' => '30', 'name' => 'Quotes' ) ) );
}

add_action(
	'init',
	function () {
		$p = array(
			// Template pieces (hidden from the inserter).
			'header'         => array( 'Header', 'sf_header_markup', array(), false ),
			'footer'         => array( 'Footer', 'sf_footer_markup', array(), false ),
			'tpl-404'        => array( '404 content', 'sf_tpl_404', array(), false ),
			'tpl-blog-header' => array( 'Blog header', 'sf_tpl_blog_header', array(), false ),
			'tpl-archive-header' => array(
				'Archive header',
				function () {
					return sf_tpl_query_header( 'archive', 'ls ./archive' );
				},
				array(),
				false,
			),
			'tpl-search-header' => array(
				'Search header',
				function () {
					return sf_tpl_query_header( 'search', 'grep -r' );
				},
				array(),
				false,
			),
			'tpl-author'     => array( 'Author box', 'sf_tpl_author_box', array( 'sf-utilities' ), true ),
			'tpl-project-robot' => array( 'Project robot', 'sf_tpl_project_robot', array(), false ),
			'cta-ref'        => array( 'Call to action (synced)', 'sf_section_cta', array( 'sf-sections' ), true ),
			'contact-ref'    => array(
				'Contact links (synced)',
				function () {
					return sf_synced( 'sf_contact_ref', 'siteflicker/contact-links' );
				},
				array( 'sf-contact' ),
				true,
			),
			'contact-links'  => array( 'Contact links (original)', 'sf_contact_links_markup', array(), false ),
			'cta-band'       => array( 'CTA band (original)', 'sf_cta_band_markup', array(), false ),
			// Full pages.
			'page-home'      => array( 'Page: Home', 'sf_page_home', array( 'sf-pages' ), true ),
			'page-work'      => array( 'Page: Work', 'sf_page_work', array( 'sf-pages' ), true ),
			'page-services'  => array( 'Page: Services', 'sf_page_services', array( 'sf-pages' ), true ),
			'page-about'     => array( 'Page: About', 'sf_page_about', array( 'sf-pages' ), true ),
			'page-resume'    => array( 'Page: Resume', 'sf_page_resume', array( 'sf-pages', 'sf-resume' ), true ),
			'page-contact'   => array( 'Page: Contact', 'sf_page_contact', array( 'sf-pages', 'sf-contact' ), true ),
			// Sections.
			'hero'           => array( 'Hero with terminal and robot', 'sf_section_hero', array( 'sf-hero' ), true ),
			'page-header'    => array(
				'Page header with robot',
				function () {
					return sf_page_header( 'cd ./page', 'Page title', 'A short introduction to this page.', 'flick' );
				},
				array( 'sf-hero' ),
				true,
			),
			'stats'          => array( 'Stats (count up)', 'sf_section_stats', array( 'sf-sections' ), true ),
			'marquee'        => array( 'Company marquee', 'sf_section_marquee', array( 'sf-sections' ), true ),
			'services'       => array( 'Services grid', 'sf_section_services', array( 'sf-sections' ), true ),
			'process'        => array( 'Process steps', 'sf_section_process', array( 'sf-sections' ), true ),
			'faq'            => array( 'FAQ', 'sf_section_faq', array( 'sf-sections' ), true ),
			'testimonials'   => array( 'Testimonials (placeholders)', 'sf_testimonials_markup', array( 'sf-sections' ), true ),
			'featured-work'  => array( 'Featured client work', 'sf_section_featured_work', array( 'sf-work' ), true ),
			'ai-apps'        => array( 'AI apps', 'sf_section_ai_apps', array( 'sf-work' ), true ),
			'games'          => array( 'Games', 'sf_section_games', array( 'sf-work' ), true ),
			'timeline'       => array(
				'Experience timeline (scroll-linked)',
				function () {
					return sf_section( 'Timeline', sf_head( 'git log --career', 'Experience' ) . sf_roles() );
				},
				array( 'sf-resume' ),
				true,
			),
			'timeline-teaser' => array( 'Career teaser', 'sf_section_timeline_teaser', array( 'sf-resume' ), true ),
			'availability'   => array(
				'Availability badge',
				function () {
					return sf_p( 'Open to full-time and contract roles · Remote · GMT+8', array( 'class' => 'is-style-badge sf-open-to-work' ) );
				},
				array( 'sf-utilities' ),
				true,
			),
		);
		foreach ( array( 'flick', 'byte', 'cartie', 'pulse', 'spark', 'scout', 'archie', 'ping', 'glitch' ) as $bot ) {
			$p[ 'robot-' . $bot ] = array(
				'Robot: ' . ucfirst( $bot ),
				function () use ( $bot ) {
					return sf_bot( $bot, '200px' );
				},
				array( 'sf-robots' ),
				true,
			);
		}
		foreach ( $p as $slug => $def ) {
			register_block_pattern(
				'siteflicker/' . $slug,
				array(
					'title'      => $def[0],
					'content'    => call_user_func( $def[1] ),
					'categories' => $def[2],
					'inserter'   => $def[3],
				)
			);
		}
	},
	20
);
