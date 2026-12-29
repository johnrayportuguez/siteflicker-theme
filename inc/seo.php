<?php
/**
 * Lightweight SEO: meta description, canonical, Open Graph/Twitter and JSON-LD.
 * Steps aside automatically if a dedicated SEO plugin is active.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

/** True when an SEO plugin already handles meta. */
function sf_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'SEOPress_Core' );
}

/** Business address, matching the Google Business Profile (no street line). */
function sf_postal_address() {
	return array(
		'@type'           => 'PostalAddress',
		'addressLocality' => 'Mandaluyong',
		'addressRegion'   => 'Metro Manila',
		'postalCode'      => '1550',
		'addressCountry'  => 'PH',
	);
}

/** Places the business serves: named cities first, then the region and country. */
function sf_area_served( $cities = array( 'Mandaluyong', 'Makati', 'Taguig', 'Pasig' ) ) {
	$out = array();
	foreach ( $cities as $c ) {
		$out[] = array( '@type' => in_array( $c, array( 'Bonifacio Global City', 'Ortigas Center' ), true ) ? 'Place' : 'City', 'name' => $c );
	}
	$out[] = array( '@type' => 'AdministrativeArea', 'name' => 'Metro Manila' );
	$out[] = array( '@type' => 'Country', 'name' => 'Philippines' );
	return $out;
}

/** Questions and answers from the visible Details blocks of a page. */
function sf_faq_items( $blocks ) {
	$out = array();
	foreach ( $blocks as $b ) {
		if ( 'core/details' === $b['blockName'] ) {
			if ( preg_match( '#<summary>(.*?)</summary>#s', $b['innerHTML'], $m ) ) {
				$answer = '';
				foreach ( $b['innerBlocks'] as $i ) {
					$answer .= ' ' . wp_strip_all_tags( $i['innerHTML'] );
				}
				$answer = trim( preg_replace( '/\s+/', ' ', $answer ) );
				if ( '' !== $answer ) {
					$out[] = array(
						'@type'          => 'Question',
						'name'           => html_entity_decode( wp_strip_all_tags( $m[1] ), ENT_QUOTES, 'UTF-8' ),
						'acceptedAnswer' => array( '@type' => 'Answer', 'text' => html_entity_decode( $answer, ENT_QUOTES, 'UTF-8' ) ),
					);
				}
			}
		} elseif ( $b['innerBlocks'] ) {
			$out = array_merge( $out, sf_faq_items( $b['innerBlocks'] ) );
		}
	}
	return $out;
}

/** Breadcrumbs, Service and FAQ data for the current page. */
function sf_page_schema() {
	if ( is_front_page() || ! ( is_singular() || is_home() ) ) {
		return array();
	}
	$id    = get_queried_object_id();
	$url   = get_permalink( $id );
	$trail = array( array( __( 'Home', 'siteflicker' ), home_url( '/' ) ) );
	if ( is_singular( 'post' ) ) {
		$trail[] = array( __( 'Blog', 'siteflicker' ), home_url( '/blog/' ) );
	} elseif ( is_singular( 'project' ) ) {
		$trail[] = array( __( 'Work', 'siteflicker' ), home_url( '/work/' ) );
	}
	foreach ( array_reverse( get_post_ancestors( $id ) ) as $a ) {
		$trail[] = array( get_the_title( $a ), get_permalink( $a ) );
	}
	$trail[] = array( get_the_title( $id ), $url );
	$items   = array();
	foreach ( $trail as $n => $t ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $n + 1, 'name' => html_entity_decode( wp_strip_all_tags( $t[0] ), ENT_QUOTES, 'UTF-8' ), 'item' => $t[1] );
	}
	$out = array( array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $items ) );

	if ( is_page() ) {
		$p = sf_landing_pages()[ get_post_field( 'post_name', $id ) ] ?? null;
		if ( $p ) {
			$area  = 'area' === $p['type'];
			$out[] = array(
				'@type'       => 'Service',
				'@id'         => $url . '#service',
				'name'        => wp_strip_all_tags( get_the_title( $id ) ),
				'serviceType' => $area ? 'Web design and development' : $p['about'],
				'description' => sf_meta_description(),
				'url'         => $url,
				'provider'    => array( '@id' => home_url( '/#service' ) ),
				'areaServed'  => $area ? sf_area_served( $p['about'] ) : sf_area_served(),
			);
		}
		$faq = sf_faq_items( parse_blocks( get_post_field( 'post_content', $id ) ) );
		if ( $faq ) {
			$out[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $faq );
		}
	}
	return $out;
}

/** /llms.txt: a plain-text guide to the site for AI assistants. */
add_action(
	'template_redirect',
	function () {
		if ( '/llms.txt' !== wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) ) {
			return;
		}
		$line = function ( $name, $path, $text = '' ) {
			return '- [' . $name . '](' . home_url( $path ) . ')' . ( $text ? ': ' . $text : '' ) . "\n";
		};
		$out  = "# SiteFlicker\n\n> Web design and WordPress development by John Ray Portuguez, based in Mandaluyong, Metro Manila, Philippines. Works online with businesses in the Philippines and worldwide, and can meet in Metro Manila by arrangement.\n";
		$sets = array( 'service' => 'Services', 'area' => 'Areas served' );
		foreach ( $sets as $type => $label ) {
			$out .= "\n## " . $label . "\n\n";
			foreach ( sf_landing_pages() as $p ) {
				if ( $type === $p['type'] && get_page_by_path( trim( $p['path'], '/' ) ) ) {
					$out .= $line( $p['name'], $p['path'], $p['seo'] );
				}
			}
		}
		$out .= "\n## About and contact\n\n" . $line( 'All services', '/services/' ) . $line( 'Portfolio', '/work/' ) . "- [Games](https://siteflicker.com/games/): browser games built by John Ray\n" . $line( 'About John Ray', '/about/' ) . $line( 'Contact', '/contact/' );
		$out .= "\n## Articles\n\n";
		foreach ( get_posts( array( 'numberposts' => 20 ) ) as $post ) {
			$out .= '- [' . html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $post ) . ")\n";
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo $out; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	-1
);

/** Profiles that belong to the same person and business. */
function sf_same_as() {
	return array( 'https://www.linkedin.com/in/john-ray-portuguez/', 'https://github.com/johnrayportuguez' );
}

/** Search-friendly title for the current view, or '' to keep the default. */
function sf_seo_title() {
	if ( is_home() ) {
		return __( 'Blog: WordPress, Website Security and Speed Tips', 'siteflicker' );
	}
	if ( is_page() ) {
		$titles = array(
			'services' => __( 'Web Design & Development Services in the Philippines', 'siteflicker' ),
			'work'     => __( 'Website Design & Development Portfolio', 'siteflicker' ),
			'about'    => __( 'About John Ray Portuguez, Web Developer in Metro Manila', 'siteflicker' ),
			'contact'  => __( 'Hire a Web Developer in the Philippines', 'siteflicker' ),
			'resume'   => __( 'Resume: John Ray Portuguez, Senior Front-End Developer', 'siteflicker' ),
		);
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		return $titles[ $slug ] ?? ( sf_landing_pages()[ $slug ]['seo'] ?? '' );
	}
	if ( is_singular( 'project' ) ) {
		$id       = get_queried_object_id();
		$industry = trim( (string) get_post_meta( $id, 'sf_industry', true ) );
		if ( '' === $industry ) {
			return '';
		}
		$title = wp_strip_all_tags( get_the_title( $id ) );
		if ( has_term( 'ai-apps', 'project_type', $id ) ) {
			/* translators: 1: app name, 2: what it is. */
			return sprintf( __( '%1$s: %2$s', 'siteflicker' ), $title, $industry );
		}
		/* translators: 1: client name, 2: industry. */
		return sprintf( __( '%1$s: %2$s WordPress Website', 'siteflicker' ), $title, $industry );
	}
	if ( is_tax( 'project_type' ) ) {
		$term = get_queried_object();
		if ( 'ai-apps' === $term->slug ) {
			return __( 'AI-Assisted Web Apps Portfolio', 'siteflicker' );
		}
		/* translators: %s: industry, e.g. Healthcare. */
		return sprintf( __( '%s Website Projects', 'siteflicker' ), $term->name );
	}
	return '';
}

/**
 * Old URLs from the previous site (2019–2026) that Google still knows,
 * sent permanently to their new pages.
 */
function sf_legacy_redirects() {
	return array(
		'siteflicker'                 => '/',
		'deepwater'                   => '/games/deepwater/',
		'work/deepwater'              => '/games/deepwater/',
		'web-developer-services'      => '/services/',
		'web-developer-works'         => '/work/',
		'web-developer-blog'          => '/blog/',
		'web-developer-contact'       => '/contact/',
		'category/blog'               => '/blog/',
		// The 2021 copy of the site that lived in /old/ (works once that folder is deleted).
		'old'                         => '/',
		'old/blog'                    => '/blog/',
		'old/category/blog'           => '/blog/',
		'old/ssl-integration-makes-website-secure'                => '/how-ssl-keeps-your-website-and-your-customers-secure/',
		'old/maximize-brand-social-media'                         => '/grow-your-brand-with-social-media-and-a-website-that-backs-it-up/',
		'old/responsive-design-support-going-change-game-website' => '/why-responsive-design-wins-customers/',
		// Projects, a category and app folders removed in 1.5.0 (folders redirect once deleted on the server).
		'work/image-optimizer'        => '/work/',
		'work/snap-local'             => '/work/',
		'work/luma'                   => '/work/',
		'work/allies-dessert-house'   => '/work/',
		'work/astrotel'               => '/work/',
		'work/rare-earth-asia'        => '/work/',
		'work-type/hospitality'       => '/work/',
		'image-optimizer'             => '/work/',
		'snap-local'                  => '/work/',
		'luma'                        => '/work/',
		'allies'                      => '/work/',
		'how-ssl-integration-makes-your-website-more-secure' => '/how-ssl-keeps-your-website-and-your-customers-secure/',
		'maximize-your-brand-through-the-social-media'       => '/grow-your-brand-with-social-media-and-a-website-that-backs-it-up/',
		'how-is-responsive-design-support-is-going-to-change-the-game-in-your-website' => '/why-responsive-design-wins-customers/',
	);
}
add_action(
	'template_redirect',
	function () {
		// An emptied project type still answers 200, so it is checked as well as real 404s.
		if ( ! is_404() && ! ( is_tax( 'project_type' ) && ! have_posts() ) ) {
			return;
		}
		$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
		$map  = sf_legacy_redirects();
		if ( isset( $map[ $path ] ) ) {
			wp_safe_redirect( home_url( $map[ $path ] ), 301, 'SiteFlicker' );
			exit;
		}
	},
	0
);

/** Description for the current view. */
function sf_meta_description() {
	$default = __( 'SiteFlicker is John Ray Portuguez, a web developer in Metro Manila building fast WordPress websites and WooCommerce stores for businesses in the Philippines and worldwide.', 'siteflicker' );
	if ( is_singular() ) {
		$p    = get_queried_object();
		$text = has_excerpt( $p ) ? $p->post_excerpt : wp_strip_all_tags( strip_shortcodes( $p->post_content ) );
		$text = trim( preg_replace( '/\s+/', ' ', str_replace( array( '{time}', '{year}', '{read_time}' ), '', $text ) ) );
		if ( is_front_page() || '' === $text ) {
			return $default;
		}
		return wp_trim_words( $text, 28, '…' );
	}
	if ( is_home() ) {
		return __( 'The SiteFlicker blog: plain-language tips on WordPress, website speed, security and growing your business online, from web developer John Ray Portuguez.', 'siteflicker' );
	}
	if ( is_tax( 'project_type' ) || is_category() || is_tag() ) {
		$term = get_queried_object();
		$own  = trim( wp_strip_all_tags( term_description( $term ) ) );
		if ( '' !== $own ) {
			return wp_trim_words( $own, 28, '…' );
		}
		if ( is_tax( 'project_type' ) ) {
			/* translators: %s: project type, e.g. Healthcare. */
			return sprintf( __( '%s projects by John Ray Portuguez: custom WordPress websites and apps, with the challenge, solution and result for each.', 'siteflicker' ), $term->name );
		}
		/* translators: %s: category or tag name. */
		return sprintf( __( 'Articles about %s from the SiteFlicker blog by John Ray Portuguez.', 'siteflicker' ), $term->name );
	}
	if ( is_post_type_archive( 'project' ) ) {
		return __( 'Selected work by John Ray Portuguez: healthcare, e-commerce and retail websites plus an Android point-of-sale app.', 'siteflicker' );
	}
	return $default;
}

add_action(
	'wp_head',
	function () {
		if ( sf_seo_plugin_active() ) {
			return;
		}
		$desc  = sf_meta_description();
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
		$img   = SF_URI . '/assets/brand/og-image.png';
		if ( is_singular() && has_post_thumbnail() ) {
			$img = get_the_post_thumbnail_url( null, 'large' );
		}
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		if ( ! is_singular() ) {
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( trailingslashit( $url ) ) );
		}
		$og = array(
			'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $url,
			'og:image'       => $img,
			'og:locale'      => 'en_PH',
		);
		foreach ( $og as $k => $v ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $k ), esc_attr( $v ) );
		}
		printf( '<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="%s"><meta name="twitter:description" content="%s"><meta name="twitter:image" content="%s">' . "\n", esc_attr( $title ), esc_attr( $desc ), esc_url( $img ) );

		$person = array(
			'@type'    => 'Person',
			'@id'      => home_url( '/#person' ),
			'name'     => 'John Ray Portuguez',
			'jobTitle' => 'Senior Front-End Developer',
			'url'      => home_url( '/' ),
			'email'    => 'mailto:johnrayportuguez@gmail.com',
			'telephone' => '+639611276811',
			'address'  => sf_postal_address(),
			'sameAs'   => sf_same_as(),
			'alumniOf' => array( '@type' => 'CollegeOrUniversity', 'name' => 'Eulogio "Amang" Rodriguez Institute of Science and Technology (EARIST)' ),
			'knowsAbout' => array( 'WordPress', 'PHP', 'JavaScript', 'HTML5', 'CSS3', 'WooCommerce', 'MySQL', 'Figma', 'AI-assisted development', 'SEO', 'Web performance' ),
		);
		$graph  = array(
			$person,
			array(
				'@type'      => 'ProfessionalService',
				'@id'        => home_url( '/#service' ),
				'name'       => 'SiteFlicker',
				'url'        => home_url( '/' ),
				'image'      => SF_URI . '/assets/brand/og-image.png',
				'founder'    => array( '@id' => home_url( '/#person' ) ),
				'areaServed' => sf_area_served(),
				'telephone'  => '+639611276811',
				'address'    => sf_postal_address(),
				'email'      => 'johnrayportuguez@gmail.com',
				'openingHours' => 'Mo-Sa 08:00-22:00',
				'sameAs'     => sf_same_as(),
				'serviceType' => array( 'WordPress development', 'WooCommerce stores', 'Front-end development', 'SEO and performance', 'Website maintenance' ),
			),
			array(
				'@type'     => 'WebSite',
				'@id'       => home_url( '/#website' ),
				'url'       => home_url( '/' ),
				'name'      => get_bloginfo( 'name' ),
				'publisher' => array( '@id' => home_url( '/#person' ) ),
			),
		);
		if ( is_singular( 'post' ) ) {
			$graph[] = array(
				'@type'         => 'BlogPosting',
				'headline'      => get_the_title(),
				'datePublished' => get_the_date( 'c' ),
				'dateModified'  => get_the_modified_date( 'c' ),
				'author'        => array( '@id' => home_url( '/#person' ) ),
				'image'         => $img,
				'mainEntityOfPage' => get_permalink(),
			);
		} elseif ( is_singular( 'project' ) ) {
			$graph[] = array(
				'@type'   => 'CreativeWork',
				'name'    => get_the_title(),
				'url'     => get_post_meta( get_the_ID(), 'sf_live_url', true ) ? get_post_meta( get_the_ID(), 'sf_live_url', true ) : get_permalink(),
				'creator' => array( '@id' => home_url( '/#person' ) ),
				'image'   => $img,
				'about'   => get_post_meta( get_the_ID(), 'sf_industry', true ),
			);
		}
		$graph = array_merge( $graph, sf_page_schema() );
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	5
);

// Nicer document titles.
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_front_page() ) {
			$parts['title']   = 'Web & WordPress Developer in the Philippines';
			$parts['tagline'] = 'John Ray Portuguez';
			unset( $parts['site'] );
			return $parts;
		}
		$seo = sf_seo_title();
		if ( '' !== $seo ) {
			$parts['title'] = $seo;
		}
		return $parts;
	}
);
add_filter(
	'document_title_separator',
	function () {
		return '·';
	}
);

/*
 * Keep the login name private: no author archives, no user sitemap,
 * no public user list in the REST API, no author link in oEmbed.
 * This is a one-person site, so the About page is the author page.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_author() ) {
			wp_safe_redirect( home_url( '/about/' ), 301 );
			exit;
		}
	},
	1
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);
add_filter(
	'oembed_response_data',
	function ( $data ) {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}
);

/* The default "Uncategorized" category only repeats the blog list: keep it out of search. */
add_filter(
	'wp_sitemaps_taxonomies_query_args',
	function ( $args, $taxonomy ) {
		if ( 'category' === $taxonomy ) {
			$args['exclude'] = array( (int) get_option( 'default_category' ) );
		}
		return $args;
	},
	10,
	2
);
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_category( (int) get_option( 'default_category' ) ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/*
 * Standalone apps that live in their own folders on the server (not WordPress pages).
 * They stay reachable from the portfolio's "visit live site" buttons, but are kept out
 * of search: Apache sends "X-Robots-Tag: noindex" for every file in them (via a marked
 * block in the root .htaccess), and AI crawlers are asked not to fetch them.
 */
function sf_hidden_apps() {
	return array( 'allies', 'allies-pos', 'image-optimizer', 'luma', 'snap-local', 'youtube-downloader' );
}

/** Write (or with $remove, clear) the theme's block in the root .htaccess. Returns true on success. */
function sf_htaccess_hidden_apps( $remove = false ) {
	if ( ! function_exists( 'insert_with_markers' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	$file = ABSPATH . '.htaccess';
	if ( ( file_exists( $file ) && ! is_writable( $file ) ) || ( ! file_exists( $file ) && ! is_writable( ABSPATH ) ) ) {
		return false;
	}
	$lines = array();
	if ( ! $remove ) {
		$re    = implode( '|', array_map( 'preg_quote', sf_hidden_apps() ) );
		$lines = array(
			'<IfModule mod_setenvif.c>',
			'SetEnvIf Request_URI "^/(' . $re . ')(/|$)" SF_HIDE',
			'</IfModule>',
			'<IfModule mod_headers.c>',
			'Header always set X-Robots-Tag "noindex, nofollow, noarchive" env=SF_HIDE',
			'Header always set X-Robots-Tag "noindex, nofollow, noarchive" env=REDIRECT_SF_HIDE',
			'</IfModule>',
			// Deepwater moved into the games folder.
			'<IfModule mod_alias.c>',
			'RedirectMatch 301 "^/deepwater(/.*)?$" "/games/deepwater/"',
			'</IfModule>',
		);
	}
	return (bool) insert_with_markers( $file, 'SiteFlicker hidden apps', $lines );
}

add_action(
	'admin_init',
	function () {
		if ( get_option( 'sf_htaccess_ver' ) === SF_VERSION || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( sf_htaccess_hidden_apps() ) {
			update_option( 'sf_htaccess_ver', SF_VERSION, false );
		}
	}
);
add_action(
	'switch_theme',
	function () {
		sf_htaccess_hidden_apps( true );
		delete_option( 'sf_htaccess_ver' );
	}
);

/* robots.txt: AI crawlers skip the hidden apps (search bots still fetch them to see the noindex). */
add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( ! $public ) {
			return $output;
		}
		$group = '';
		foreach ( array( 'GPTBot', 'ClaudeBot', 'CCBot', 'Google-Extended', 'PerplexityBot', 'Applebot-Extended', 'Bytespider' ) as $bot ) {
			$group .= "User-agent: $bot\n";
		}
		$group .= "Disallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n";
		foreach ( sf_hidden_apps() as $app ) {
			$group .= "Disallow: /$app/\n";
		}
		return rtrim( $output ) . "\n\n" . $group;
	},
	20,
	2
);

/*
 * Keep app card text out of Google's result descriptions.
 * The cards stay visible to visitors, and the pages stay in the index.
 */
add_filter(
	'render_block_core/post-template',
	function ( $html ) {
		if ( false === strpos( $html, 'project_type-ai-apps' ) ) {
			return $html;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( array( 'tag_name' => 'LI', 'class_name' => 'project_type-ai-apps' ) ) ) {
			// Google only reads data-nosnippet on div, span and section, so mark the card inside the <li>.
			if ( $tags->next_tag( 'DIV' ) ) {
				$tags->set_attribute( 'data-nosnippet', true );
			}
		}
		return $tags->get_updated_html();
	}
);

/* The game cards and the app feature on the home page stay out of Google's result descriptions too. */
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( ! preg_match( '/\bsf-(games|app-feature)\b/', $block['attrs']['className'] ?? '' ) ) {
			return $html;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag( 'DIV' ) ) {
			$tags->set_attribute( 'data-nosnippet', true );
		}
		return $tags->get_updated_html();
	},
	10,
	2
);
