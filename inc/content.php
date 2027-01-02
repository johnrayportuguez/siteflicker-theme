<?php
/**
 * Section and page content (from John Ray's CV). Used by block patterns (inserter)
 * and by the one-time seeder that creates the pages. Output is plain core blocks.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Reusable bits
 * ---------------------------------------------------------------------- */

/** Section wrapper with consistent rhythm. */
function sf_section( $name, $inner, $o = array() ) {
	return sf_group(
		$inner,
		array_merge(
			array(
				'tag'   => 'section',
				'align' => 'full',
				'pad'   => array( '60', '60' ),
				'name'  => $name,
			),
			$o
		)
	);
}

/** Section heading block: prompt label + h2 + optional lead. */
function sf_head( $prompt, $title, $lead = '' ) {
	$out  = sf_p( $prompt, array( 'class' => 'is-style-prompt' ) );
	$out .= sf_h( $title );
	if ( $lead ) {
		$out .= sf_p( $lead, array( 'size' => 'large', 'color' => 'muted' ) );
	}
	return $out;
}

/** A glass card with an icon heading, text and tags. */
function sf_card( $icon, $title, $text, $tags = '', $name = '' ) {
	$inner  = sf_h( $title, array( 'level' => 3, 'class' => 'sf-icon-' . $icon, 'size' => 'large' ) );
	$inner .= sf_p( $text );
	if ( $tags ) {
		$inner .= sf_p( $tags, array( 'class' => 'is-style-tags' ) );
	}
	return sf_group(
		$inner,
		array(
			'class'  => 'is-style-glass-card',
			'padx'   => '40',
			'gap'    => '20',
			'layout' => 'default',
			'name'   => $name ? $name : 'Card: ' . wp_strip_all_tags( $title ),
		)
	);
}

/** Stat tile. */
function sf_stat( $num, $label, $color = 'green' ) {
	return sf_group(
		sf_h( $num, array( 'level' => 3, 'class' => 'is-style-count-up has-' . $color . '-color has-text-color', 'size' => 'xx-large' ) ) . sf_p( $label, array( 'size' => 'small', 'color' => 'muted' ) ),
		array(
			'class'  => 'is-style-glass-card',
			'padx'   => '30',
			'gap'    => '10',
			'layout' => 'default',
			'name'   => 'Stat: ' . $label,
		)
	);
}

/* -------------------------------------------------------------------------
 * Synced patterns (seeded once as wp_block posts; edit once, update everywhere)
 * ---------------------------------------------------------------------- */

/** Contact links (buttons). */
function sf_contact_links_markup() {
	return sf_buttons(
		array(
			array( 'Email', 'mailto:johnrayportuguez@gmail.com', array( 'style' => 'glass-pill', 'class' => 'sf-icon-mail' ) ),
			array( 'Call', 'tel:+639611276811', array( 'style' => 'glass-pill', 'class' => 'sf-icon-phone' ) ),
			array( 'WhatsApp', 'https://wa.me/639611276811', array( 'style' => 'glass-pill', 'class' => 'sf-icon-whatsapp', 'target' => 1 ) ),
			array( 'Messenger', 'https://m.me/jayar.dev', array( 'style' => 'glass-pill', 'class' => 'sf-icon-messenger', 'target' => 1 ) ),
			array( 'LinkedIn', 'https://www.linkedin.com/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-linkedin', 'target' => 1 ) ),
			array( 'GitHub', 'https://github.com/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-github', 'target' => 1 ) ),
		),
		array(
			'name'  => 'Contact links',
			'class' => 'sf-contact-links',
		)
	);
}

/** CTA band. */
function sf_cta_band_markup() {
	$client = sf_group(
		sf_p( 'for clients', array( 'class' => 'is-style-prompt' ) )
		. sf_h( 'Have a project in mind?', array( 'level' => 3, 'size' => 'x-large' ) )
		. sf_p( 'A new website, a WooCommerce store, a stubborn bug or an app idea. Tell me what you need and I\'ll reply within a few hours.' )
		. sf_buttons( array( array( './start-project', '/contact/', array( 'class' => 'sf-icon-rocket' ) ) ) ),
		array( 'class' => 'is-style-glass-card', 'padx' => '40', 'layout' => 'default', 'name' => 'For clients' )
	);
	$hire   = sf_group(
		sf_p( 'for recruiters', array( 'class' => 'is-style-prompt' ) )
		. sf_h( 'Hiring a WordPress developer?', array( 'level' => 3, 'size' => 'x-large' ) )
		. sf_p( 'I\'m open to full-time and contract front-end and WordPress roles, remote or Manila-based. My experience, skills and PDF resume are all in one place.' )
		. sf_buttons( array( array( 'cat resume.pdf', '/resume/', array( 'style' => 'gradient-border', 'class' => 'sf-icon-briefcase' ) ) ) ),
		array( 'class' => 'is-style-gradient-border', 'padx' => '40', 'layout' => 'default', 'name' => 'For recruiters' )
	);
	return sf_group(
		sf_cols(
			array(
				array( sf_bot( 'ping', '170px' ), '18%', array( 'valign' => 'center', 'class' => 'sf-hide-mobile' ) ),
				array( $client, null ),
				array( $hire, null ),
			),
			array( 'valign' => 'center', 'name' => 'CTA columns' )
		),
		array( 'name' => 'CTA band', 'class' => 'sf-cta-band' )
	);
}

/* -------------------------------------------------------------------------
 * Query loops
 * ---------------------------------------------------------------------- */

/**
 * Project query loop.
 * $o: per, terms (slugs), min (min column width), kind (client|app), name, id
 */
function sf_query_projects( $o = array() ) {
	$kind  = $o['kind'] ?? 'client';
	$query = array(
		'perPage'  => $o['per'] ?? 6,
		'pages'    => 0,
		'offset'   => 0,
		'postType' => 'project',
		'order'    => 'asc',
		'orderBy'  => 'menu_order',
		'author'   => '',
		'search'   => '',
		'exclude'  => array(),
		'sticky'   => '',
		'inherit'  => false,
	);
	if ( ! empty( $o['terms'] ) ) {
		$ids = sf_term_ids( $o['terms'] );
		if ( $ids ) {
			$query['taxQuery'] = array( 'project_type' => $ids );
		}
	}
	$card = sf_c(
		'post-featured-image',
		array(
			'isLink'      => true,
			'aspectRatio' => '16/10',
			'className'   => 'is-style-browser-frame',
		),
		true
	) . "\n";
	$card .= sf_p( '', array( 'class' => 'is-style-tags', 'bind' => 'sf_industry' ) );
	$card .= sf_c( 'post-title', array( 'level' => 3, 'isLink' => true, 'fontSize' => 'large' ), true ) . "\n";
	$card .= sf_c( 'post-excerpt', array( 'excerptLength' => 'app' === $kind ? 18 : 24, 'fontSize' => 'small' ), true ) . "\n";
	if ( 'app' === $kind ) {
		$card .= sf_buttons( array( array( 'launch →', '', array( 'style' => 'glass-pill', 'bind' => 'sf_live_url', 'target' => 1 ) ) ) );
	}
	$tpl = sf_c(
		'post-template',
		array(
			'layout' => array(
				'type'               => 'grid',
				'minimumColumnWidth' => $o['min'] ?? '19rem',
				'columnCount'        => $o['cols'] ?? 3,
			),
		)
	) . "\n" . sf_group(
		$card,
		array(
			'class'  => 'is-style-glass-card',
			'padx'   => '20',
			'gap'    => '10',
			'layout' => 'default',
			'name'   => 'app' === $kind ? 'App card' : 'Project card',
		)
	) . sf_e( 'post-template' ) . "\n";
	$attrs = array(
		'queryId' => $o['id'] ?? wp_rand( 10, 999 ),
		'query'   => $query,
	);
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	return sf_c( 'query', $attrs ) . "\n<div class=\"wp-block-query\">" . $tpl . "</div>\n" . sf_e( 'query' ) . "\n";
}

/* -------------------------------------------------------------------------
 * Sections
 * ---------------------------------------------------------------------- */

/** Home hero with dual CTA, interactive terminal and Flick. */
function sf_section_hero() {
	$left  = sf_p( 'open to work · remote · Manila GMT+8', array( 'class' => 'is-style-badge sf-open-to-work' ) );
	$left .= sf_h( sf_mark( 'Web Developer' ) . ' &amp; Designer in the Philippines', array( 'level' => 1 ) );
	$left .= sf_p( 'I\'m John Ray, a web developer and designer in Mandaluyong, Metro Manila. For 11+ years I\'ve built custom WordPress themes, plugins and fast, accessible websites for businesses in the Philippines and worldwide. Hire me to build your site, or to join your team full-time or on contract.', array( 'size' => 'large' ) );
	$left .= sf_buttons(
		array(
			array( './start-project', '/contact/', array( 'class' => 'sf-icon-rocket' ) ),
			array( 'cat resume.pdf', '/resume/', array( 'style' => 'gradient-border', 'class' => 'sf-icon-briefcase' ) ),
		),
		array( 'name' => 'Hero buttons' )
	);
	$term  = sf_p( 'whoami --role "freelance + full-time"', array( 'class' => 'is-style-typewriter has-green-color has-text-color', 'size' => 'small' ) );
	$term .= sf_list(
		array(
			'help — try: skills, projects, experience, ai, hire, contact',
			'skills — HTML5 · CSS3 · JavaScript · PHP · MySQL · WordPress · WooCommerce · Figma · AI-assisted dev',
			'projects — Nicola Cerini, ManilaMed, RAW Juice Bar, Rosen-Alp + 2 Android apps → <a href="/work/">/work</a>',
			'experience — 11+ yrs · Nexcess · BuddyBoss · Vision TV PH · Sunday Studio · Sourcefit · Comm&amp;Sense → <a href="/resume/">/resume</a>',
			'ai — I build with Claude, OpenAI Codex and Devin AI: prompt engineering + rapid prototyping',
			'hire — Available now for full-time and freelance work → <a href="/contact/">/contact</a>',
			'contact — johnrayportuguez@gmail.com · +63 961 127 6811',
			'whoami — John Ray Portuguez, Senior Front-End Developer, Manila PH',
		),
		array( 'class' => 'is-style-commands', 'name' => 'Terminal commands (one per line: command — answer)' )
	);
	$left .= sf_group( $term, array( 'class' => 'is-style-terminal', 'padx' => '30', 'gap' => '10', 'layout' => 'default', 'name' => 'Interactive terminal', 'mt' => '40' ) );
	$right = sf_bot( 'flick', '360px', array( 'align' => 'center' ) );
	return sf_section(
		'Hero',
		sf_cols(
			array(
				array( $left, '60%', array( 'valign' => 'center' ) ),
				array( $right, '40%', array( 'valign' => 'center' ) ),
			),
			array( 'valign' => 'center', 'gap' => '50' )
		),
		array( 'pad' => array( '50', '50' ), 'class' => 'sf-hero' )
	);
}

/** Stats band. */
function sf_section_stats() {
	return sf_section(
		'Stats',
		sf_group(
			sf_stat( '11+', 'years building for the web' ) . sf_stat( '7', 'companies and teams', 'cyan' ) . sf_stat( '10+', 'client websites shipped', 'violet' ) . sf_stat( (string) count( sf_games() ), 'browser games to play' ),
			array( 'layout' => 'grid', 'min' => '12rem', 'cols' => 4, 'gap' => '20', 'name' => 'Stat tiles' )
		),
		array( 'pad' => array( '20', '20' ) )
	);
}

/** Company marquee. */
function sf_section_marquee() {
	return sf_section(
		'Company marquee',
		sf_p( 'teams I\'ve shipped with', array( 'class' => 'is-style-prompt', 'align' => 'center' ) )
		. sf_p( 'Nexcess · BuddyBoss · Vision TV Philippines · Sunday Studio · Sourcefit Philippines · Comm&amp;Sense · SiteFlicker', array( 'class' => 'is-style-marquee', 'size' => 'large' ) ),
		array( 'pad' => array( '30', '30' ) )
	);
}

/** Services grid. $full adds the longer list. */
function sf_section_services( $full = false ) {
	$cards = array(
		array( 'wordpress', 'Custom WordPress', 'Bespoke block themes and plugins built to be fast, secure and easy for your team to edit. No page-builder bloat.', 'WordPress · PHP · Gutenberg', '/services/wordpress-website-development/' ),
		array( 'cart', 'WooCommerce stores', 'Online stores that load quickly and convert: product setup, payments, shipping and a checkout that works on every phone.', 'WooCommerce · E-commerce', '/services/woocommerce-developer/' ),
		array( 'design', 'Figma to code', 'Your Figma or Adobe XD designs turned into pixel-accurate, responsive and accessible pages.', 'Figma · HTML5 · CSS3' ),
		array( 'speed', 'Speed and SEO', 'Core Web Vitals tuning, clean markup, schema and analytics, so customers find you and stay.', 'SEO · Performance · GA4', '/services/website-speed-seo/' ),
		array( 'plug', 'APIs and integrations', 'Live chat, chatbots, CRMs, payment gateways and custom REST endpoints wired into your site.', 'APIs · JavaScript' ),
		array( 'shield', 'Care and maintenance', 'Updates, backups, security hardening, QA testing and fast fixes when something breaks.', 'Maintenance · QA · Git', '/services/website-maintenance-repair/' ),
	);
	if ( $full ) {
		$cards[] = array( 'ai', 'AI-assisted apps', 'Rapid prototypes and tools built with Claude, OpenAI Codex and Devin AI, such as an Android point-of-sale app and web games.', 'AI · Prompt engineering' );
		$cards[] = array( 'bug', 'Debugging and rescue', 'Complex bugs, plugin conflicts and broken deployments, traced and fixed with care.', 'Debugging · Troubleshooting', '/services/website-maintenance-repair/' );
	}
	$grid = '';
	foreach ( $cards as $c ) {
		$grid .= sf_card( $c[0], empty( $c[4] ) ? $c[1] : sf_a( $c[4], $c[1] ), $c[2], $c[3], 'Service: ' . $c[1] );
	}
	$head = sf_cols(
		array(
			array( sf_head( 'services --list', 'Everything your website needs', 'One developer for website design and development, from the first sketch to launch, then care after launch. Local businesses across the Philippines and international teams welcome.' ), '75%', array( 'valign' => 'center' ) ),
			array( sf_bot( 'byte', '170px', array( 'align' => 'center' ) ), '25%', array( 'valign' => 'center', 'class' => 'sf-hide-mobile' ) ),
		),
		array( 'valign' => 'center', 'name' => 'Services heading' )
	);
	$more = $full ? '' : sf_buttons( array( array( 'all services', '/services/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-arrow' ) ) ), array( 'justify' => 'center' ) );
	if ( $full ) { // The Services page already has its own page header.
		return sf_section( 'Services', sf_group( $grid, array( 'layout' => 'grid', 'min' => '16rem', 'cols' => 4, 'gap' => '30', 'name' => 'Service cards' ) ), array( 'pad' => array( '20', '60' ) ) );
	}
	return sf_section( 'Services', $head . sf_group( $grid, array( 'layout' => 'grid', 'min' => '17rem', 'cols' => 3, 'gap' => '30', 'name' => 'Service cards' ) ) . $more );
}

/** Home: what hiring a web developer here looks like, for businesses and for employers. */
function sf_section_hire() {
	$client = sf_group(
		sf_h( 'For businesses that need a website', array( 'level' => 3, 'class' => 'sf-icon-store', 'size' => 'x-large' ) )
		. sf_p( 'I design your website and build it, from the first sketch to launch. We agree on the pages and the timeline in writing, and you follow the work on a private preview link. The domain, hosting and administrator account stay in your name.' )
		. sf_list(
			array(
				sf_a( '/services/wordpress-website-development/', 'WordPress websites' ) . ' your team can edit without calling me',
				sf_a( '/services/woocommerce-developer/', 'Online stores' ) . ' with GCash, Maya, cards or cash on delivery',
				sf_a( '/services/website-speed-seo/', 'Speed and SEO fixes' ) . ' for sites that load slowly or don\'t show up on Google',
				sf_a( '/services/website-maintenance-repair/', 'Care and repairs' ) . ', including sites another developer left behind',
			)
		)
		. sf_buttons( array( array( 'start a project', '/contact/', array( 'class' => 'sf-icon-rocket' ) ) ) ),
		array( 'class' => 'is-style-glass-card', 'padx' => '40', 'layout' => 'default', 'name' => 'For businesses' )
	);
	$team   = sf_group(
		sf_h( 'For companies that need a developer', array( 'level' => 3, 'class' => 'sf-icon-briefcase', 'size' => 'x-large' ) )
		. sf_p( 'I\'ve spent 11+ years in front-end and WordPress work, including five years building plugins and features at BuddyBoss and senior plugin work at Nexcess. I\'m open to full-time and contract roles, remote or Manila-based.' )
		. sf_list(
			array(
				'HTML5, CSS3, JavaScript, PHP and MySQL',
				'Custom WordPress themes, plugins and API integrations',
				'Git, code review, tickets and written updates',
				'Overlap with US, UK, EU and Australian hours',
			)
		)
		. sf_buttons( array( array( 'view resume', '/resume/', array( 'style' => 'gradient-border', 'class' => 'sf-icon-arrow' ) ) ) ),
		array( 'class' => 'is-style-glass-card', 'padx' => '40', 'layout' => 'default', 'name' => 'For companies' )
	);
	return sf_section(
		'Hire a web developer',
		sf_head( 'hire --web-developer', 'Looking for a web developer in the Philippines?', 'Whether you need a website built or a developer on your team, you work with me directly. I\'m based in Metro Manila and work online with clients across the country and abroad.' )
		. sf_group( $client . $team, array( 'layout' => 'grid', 'min' => '20rem', 'cols' => 2, 'gap' => '30', 'name' => 'Businesses and companies' ) )
		. sf_p( 'Still comparing your options? Read ' . sf_a( '/how-to-choose-a-web-developer-in-the-philippines/', 'my guide to choosing a developer' ) . ', or see ' . sf_a( '/services/freelance-web-developer-philippines/', 'how freelance projects work' ) . '.' )
	);
}

/** Home FAQ: questions the Services page doesn't already answer. */
function sf_section_home_faq() {
	$qa = array(
		array( 'What does a web developer do for a business?', 'A web developer turns your goals into a working website: planning the pages, designing them, writing the code, testing on real phones and putting the site online. I also take care of speed, search engine basics and updates after launch.' ),
		array( 'Do I need a separate web designer?', 'No. I do both the design and the development. If you already have a designer or a finished Figma file, I build from that instead.' ),
		array( 'What should I prepare before I message you?', 'A few lines are enough: what your business does, what you need and when you need it. Add a link to your current website if you have one, and two or three sites you like. Your logo, photos and service list can follow.' ),
		array( 'Can I hire you if my company is outside the Philippines?', 'Yes. I work remotely by email, chat and video call, with written updates and a preview link, so you can check progress whatever your time zone.' ),
		array( 'Can I update the website myself after launch?', 'Yes. I build with the standard WordPress editor, so you can change text, photos and links without touching code.' ),
	);
	$out = '';
	foreach ( $qa as $x ) {
		$out .= sf_details( $x[0], $x[1] );
	}
	return sf_section( 'Home FAQ', sf_head( 'faq --hiring', 'Before you hire a web developer' ) . sf_group( $out, array( 'class' => 'is-style-glass-card', 'padx' => '40', 'gap' => '20', 'layout' => 'default', 'name' => 'FAQ list' ) ), array( 'content' => '860px' ) );
}

/** Featured client work. */
function sf_section_featured_work() {
	$head = sf_cols(
		array(
			array( sf_head( 'ls ./work --featured', 'Selected client work', 'Fashion, healthcare, wellness and fragrance sites. Hover a card to scroll the full page.' ), '75%', array( 'valign' => 'center' ) ),
			array( sf_bot( 'cartie', '170px', array( 'align' => 'center' ) ), '25%', array( 'valign' => 'center', 'class' => 'sf-hide-mobile' ) ),
		),
		array( 'valign' => 'center', 'name' => 'Work heading' )
	);
	return sf_section(
		'Featured work',
		$head
		. sf_query_projects( array( 'per' => 4, 'terms' => array( 'healthcare', 'e-commerce', 'retail', 'real-estate', 'finance' ), 'min' => '24rem', 'cols' => 2, 'name' => 'Featured projects', 'id' => 11 ) )
		. sf_buttons( array( array( 'ls ./work --all', '/work/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-arrow' ) ) ), array( 'justify' => 'center' ) )
	);
}

/**
 * One app card: picture, label, name, text, points and buttons.
 *
 * @param array $a name, slug, picture, alt, label, text, points, button.
 */
function sf_app_card( $a ) {
	$project = '/work/' . $a['slug'] . '/';
	return sf_group(
		sf_img( sf_asset( 'img/' . $a['picture'] ), array( 'class' => 'sf-app-shot', 'alt' => $a['alt'], 'name' => 'Picture: ' . $a['name'] ) )
		. sf_p( $a['label'], array( 'class' => 'is-style-tags' ) )
		. sf_h( sf_a( $project, $a['name'] ), array( 'level' => 3, 'size' => 'x-large' ) )
		. sf_p( $a['text'] )
		. sf_list( $a['points'] )
		. sf_buttons(
			array(
				array( $a['button'][0], $a['button'][1], array( 'class' => 'sf-icon-external', 'target' => 1 ) ),
				array( 'read the project', $project, array( 'style' => 'glass-pill', 'class' => 'sf-icon-arrow' ) ),
			),
			array( 'name' => 'App buttons' )
		),
		array( 'class' => 'is-style-glass-card', 'padx' => '30', 'layout' => 'default', 'name' => 'App: ' . $a['name'] )
	);
}

/** Android apps, shown side by side. */
function sf_section_ai_apps() {
	$cards = sf_app_card(
		array(
			'name'    => 'Allie\'s POS',
			'slug'    => 'allies-pos',
			'picture' => 'allies-pos-app.webp',
			'alt'     => 'Allie\'s POS on Android: the menu, sales and attendance screens',
			'label'   => 'Android · works offline',
			'text'    => 'A point-of-sale app for a dessert restaurant. Staff take the order, record the payment and print the receipt from one handheld device.',
			'points'  => array( 'Separate slips for each kitchen station', 'Ingredient stock with low-stock alerts', 'Daily sales, expenses and net sales' ),
			'button'  => array( 'see the app', 'https://www.siteflicker.com/allies-pos/' ),
		)
	);
	$cards .= sf_app_card(
		array(
			'name'    => 'Puffisle',
			'slug'    => 'puffisle',
			'picture' => 'puffisle-app.webp',
			'alt'     => 'Puffisle on Android: a pet battle, a dragon on its island and a kraken on the beach',
			'label'   => 'Android · on Google Play',
			'text'    => 'A 3D pet game. Choose a mythical creature, look after it on its own island and watch it grow from a baby into an elder.',
			'points'  => array( 'Ten creatures and five life stages', 'Eight mini-games, plus friendly battles', 'Plays offline, with no ads or purchases' ),
			'button'  => array( 'get it on Google Play', 'https://play.google.com/store/apps/details?id=com.pocketling.game' ),
		)
	);
	$head = sf_cols(
		array(
			array( sf_head( 'ls ./apps', 'Android apps I built', 'I build apps on my own using AI-assisted workflows with Claude, OpenAI Codex and Devin AI.' ), '75%', array( 'valign' => 'center' ) ),
			array( sf_bot( 'spark', '170px', array( 'align' => 'center' ) ), '25%', array( 'valign' => 'center', 'class' => 'sf-hide-mobile' ) ),
		),
		array( 'valign' => 'center', 'name' => 'Apps heading' )
	);
	return sf_section( 'AI apps', $head . sf_group( $cards, array( 'class' => 'sf-apps', 'layout' => 'grid', 'min' => '20rem', 'cols' => 2, 'gap' => '30', 'name' => 'App cards' ) ) );
}

/** Games. This order is the starting order and decides ties; sf_games_ranked() puts the most played first: address on siteflicker.com, picture, name, one line, players. */
function sf_games() {
	return array(
		array( 'games/taya', 'taya', 'Taya!', 'Bet on the colors, pull the string and grab your rivals\' pesos. Play money only.', '2–10 players or bots' ),
		array( 'sladder', 'sladder', 'Sladder', 'Snakes and ladders gone silly. Stop the spinning die and don\'t get swallowed.', '2–10 players or bots' ),
		array( 'games/una', 'una', 'UNA', 'Match colours, throw action cards and be the first to empty your hand.', '2–10 players or bots' ),
		array( 'games/tower-bomb', 'tower-bomb', 'Tower Bomb', 'Build toy towers, then take turns bombing everybody else\'s.', '2–4 players or bots' ),
		array( 'games/tank-hills', 'tank-hills', 'Tank Hills', 'Aim and fire over hills that break apart. Last tank standing wins.', '2–4 players or bots' ),
		array( 'games/chess', 'chess', 'Dama &amp; Mate', 'Chess and Filipino dama on a 3D board, with lessons and puzzles.', '1–2 players' ),
		array( 'games/jelly-brawl', 'jelly-brawl', 'Jelly Brawl', 'Pick a jelly hero, team up and break the enemy base.', '2–10 players or bots' ),
		array( 'games/crumble-clash', 'crumble-clash', 'Crumble Clash', 'Charge, dash and knock your friends off a crumbling floor.', '2–10 players or bots' ),
		array( 'games/deepwater', 'deepwater', 'Deepwater', 'Hide your fleet and sink everybody else\'s, one shot at a time.', '2–4 players or bots' ),
	);
}

/** Games section. The games live outside WordPress, so links are absolute. */
function sf_section_games() {
	$base  = 'https://siteflicker.com/games/';
	$cards = '';
	foreach ( sf_games() as $g ) {
		$url    = 'https://siteflicker.com/' . $g[0] . '/';
		$cards .= sf_group(
			sf_img( sf_asset( 'img/games/' . $g[1] . '.webp' ), array( 'class' => 'sf-game-shot', 'alt' => $g[2] . ' game', 'name' => 'Picture: ' . $g[2] ) )
			. sf_h( '<a href="' . $url . '" target="_blank" rel="noreferrer noopener">' . $g[2] . '</a>', array( 'level' => 3, 'size' => 'large' ) )
			. sf_p( $g[3], array( 'size' => 'small' ) )
			. sf_p( $g[4], array( 'class' => 'is-style-tags' ) )
			. sf_buttons( array( array( 'play →', $url, array( 'style' => 'glass-pill', 'class' => 'sf-play', 'target' => 1 ) ) ) ),
			array( 'class' => 'is-style-glass-card', 'padx' => '20', 'gap' => '10', 'layout' => 'default', 'name' => 'Game: ' . $g[2] )
		);
	}
	$head = sf_cols(
		array(
			array( sf_head( 'ls ./games', 'Games you can play right now', 'I build browser games too. Play alone or with friends, on a computer or a phone. Nothing to install.' ), '75%', array( 'valign' => 'center' ) ),
			array( sf_bot( 'flick', '170px', array( 'align' => 'center', 'say' => 'press start|player 2 joined|gg ✓' ) ), '25%', array( 'valign' => 'center', 'class' => 'sf-hide-mobile' ) ),
		),
		array( 'valign' => 'center', 'name' => 'Games heading' )
	);
	return sf_section(
		'Games',
		$head
		. sf_group( $cards, array( 'class' => 'sf-games', 'layout' => 'grid', 'min' => '15rem', 'cols' => 4, 'gap' => '30', 'name' => 'Game cards' ) )
		. sf_buttons( array( array( 'all games', $base, array( 'style' => 'glass-pill', 'class' => 'sf-icon-arrow', 'target' => 1 ) ) ), array( 'justify' => 'center' ) )
	);
}

/** One timeline role. */
function sf_role( $years, $company, $role, $text, $tags ) {
	return sf_group(
		sf_p( $years ) . sf_h( $company . ' <span class="has-muted-color">· ' . $role . '</span>', array( 'level' => 3, 'size' => 'large' ) ) . sf_p( $text ) . sf_p( $tags, array( 'class' => 'is-style-tags' ) ),
		array( 'class' => 'is-style-glass-card', 'padx' => '30', 'gap' => '10', 'layout' => 'default', 'name' => 'Role: ' . $company . ' ' . $years )
	);
}

/** Experience roles from the CV. */
function sf_roles( $short = false ) {
	$r = array(
		array( 'Sep 2025 – Jun 2026', 'Nexcess', 'Senior WordPress Web Developer', 'Developed and customized WordPress plugins with HTML5, CSS3, JavaScript and PHP. Resolved complex bugs and handled QA testing, Git version control and deployments.', 'WordPress · PHP · JavaScript · Git · QA' ),
		array( 'Jun 2020 – Jun 2025', 'BuddyBoss', 'Mid-Level WordPress Developer', 'Built and maintained WordPress plugins and product features with a focus on functionality and UX. Optimized performance, debugged complex issues and worked with support to improve reliability. Contributed to QA, feature work and software releases.', 'WordPress · Plugins · PHP · JavaScript · Releases' ),
		array( 'Feb 2019 – Aug 2019', 'Vision TV Philippines', 'Web Specialist', 'Developed and maintained websites and web applications. Integrated APIs, live chat systems and chatbots.', 'APIs · Chatbots · Web apps' ),
		array( 'Aug 2018 – Feb 2019', 'Sunday Studio', 'Web Developer', 'Built responsive websites and customized WordPress plugins, working with other developers to deliver projects on schedule.', 'WordPress · Responsive · Plugins' ),
		array( 'Sep 2017 – Mar 2018', 'Sourcefit Philippines', 'WordPress Developer', 'Developed custom WordPress themes and templates. Handled website maintenance, QA testing and performance optimization.', 'WordPress · Themes · Performance' ),
		array( 'Sep 2015 – Sep 2017', 'Comm&amp;Sense', 'Web Developer', 'Built and deployed the company\'s WordPress website. Implemented SEO improvements and tracked campaigns with Google Analytics.', 'WordPress · SEO · Google Analytics' ),
		array( 'Mar 2015 – Present', 'SiteFlicker', 'Freelance Web Designer and Developer', 'Delivered custom WordPress websites, themes and templates with HTML5, CSS3, PHP and Bootstrap. Turned Figma designs into responsive interfaces, handled maintenance, and built independent apps with AI-assisted workflows (Claude, OpenAI Codex, Devin AI).', 'WordPress · Figma · Bootstrap · AI-assisted · WooCommerce' ),
	);
	if ( $short ) {
		$r = array_slice( $r, 0, 3 );
	}
	$out = '';
	foreach ( $r as $x ) {
		$out .= sf_role( $x[0], $x[1], $x[2], $short ? wp_trim_words( $x[3], 16, '…' ) : $x[3], $x[4] );
	}
	return sf_group( $out, array( 'class' => 'is-style-timeline', 'gap' => '30', 'layout' => 'default', 'name' => 'Experience timeline' ) );
}

/** Home timeline teaser. */
function sf_section_timeline_teaser() {
	$left  = sf_bot( 'archie', '190px' );
	$left .= sf_head( 'git log --career', '11+ years. 7 teams. One craft.', 'From agency projects to product teams at BuddyBoss and Nexcess, I\'ve shipped WordPress at scale, and I still freelance for clients I love.' );
	$left .= sf_buttons( array( array( 'full timeline', '/resume/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-arrow' ) ) ) );
	return sf_section(
		'Career teaser',
		sf_cols(
			array(
				array( $left, '40%' ),
				array( sf_roles( true ), '60%' ),
			),
			array( 'gap' => '50' )
		)
	);
}

/** Process. */
function sf_section_process() {
	$steps = array(
		array( '01', 'discover', 'We talk goals, audience and must-haves. You get a clear scope and timeline.' ),
		array( '02', 'design', 'Wireframes or your Figma file, refined until it feels right on every screen.' ),
		array( '03', 'build', 'Clean WordPress blocks, fast front-end and QA on real devices. You can preview as I go.' ),
		array( '04', 'launch and care', 'Go live with SEO, analytics and backups set up. I stick around for updates and fixes.' ),
	);
	$g = '';
	foreach ( $steps as $s ) {
		$g .= sf_group(
			sf_p( $s[0], array( 'class' => 'is-style-prompt' ) ) . sf_h( $s[1], array( 'level' => 3, 'size' => 'large' ) ) . sf_p( $s[2], array( 'size' => 'small' ) ),
			array( 'class' => 'is-style-glass-card', 'padx' => '30', 'gap' => '10', 'layout' => 'default', 'name' => 'Step: ' . $s[1] )
		);
	}
	return sf_section( 'Process', sf_head( 'process --steps', 'How we\'ll work together' ) . sf_group( $g, array( 'layout' => 'grid', 'min' => '14rem', 'cols' => 4, 'gap' => '20', 'name' => 'Steps' ) ) );
}

/** FAQ. */
function sf_section_faq() {
	$qa = array(
		array( 'Do you work with international clients?', 'Yes. I work with clients in the Philippines and worldwide, async-friendly and with overlap for US, AU, UK and EU time zones. Communication is by email, chat or video call.' ),
		array( 'Do you work with page builders?', 'I build with native WordPress blocks (Gutenberg) for speed and easy editing. I can also maintain or migrate existing Elementor and other builder sites.' ),
		array( 'How long does a website take?', 'A typical business site takes 2–4 weeks, and e-commerce takes 4–8 weeks depending on products and integrations. You\'ll get a clear timeline before we start.' ),
		array( 'Can you fix or speed up my existing site?', 'Yes. Send me the URL and I\'ll review performance, plugins and errors, then suggest the fastest path to a stable, quick site.' ),
		array( 'Are you available for full-time roles?', 'Yes. I\'m open to full-time and contract front-end and WordPress roles. See my <a href="/resume/">resume</a>.' ),
	);
	$out = '';
	foreach ( $qa as $x ) {
		$out .= sf_details( $x[0], $x[1] );
	}
	return sf_section( 'FAQ', sf_head( 'faq', 'Questions, answered' ) . sf_group( $out, array( 'class' => 'is-style-glass-card', 'padx' => '40', 'gap' => '20', 'layout' => 'default', 'name' => 'FAQ list' ) ), array( 'content' => '860px' ) );
}

/** CTA band section (synced). */
function sf_section_cta() {
	return sf_section( 'Call to action', sf_synced( 'sf_cta_ref', 'siteflicker/cta-band' ) );
}

/** Page header (inner pages). */
function sf_page_header( $prompt, $title, $lead, $bot ) {
	return sf_section(
		'Page header',
		sf_cols(
			array(
				array( sf_p( $prompt, array( 'class' => 'is-style-prompt' ) ) . sf_h( $title, array( 'level' => 1 ) ) . sf_p( $lead, array( 'size' => 'large' ) ), '70%', array( 'valign' => 'center' ) ),
				array( sf_bot( $bot, '230px', array( 'align' => 'center' ) ), '30%', array( 'valign' => 'center' ) ),
			),
			array( 'valign' => 'center' )
		),
		array( 'pad' => array( '50', '30' ) )
	);
}

/* -------------------------------------------------------------------------
 * Pages
 * ---------------------------------------------------------------------- */

function sf_page_home() {
	return sf_section_hero() . sf_section_stats() . sf_section_marquee() . sf_section_services() . sf_section_hire() . sf_section_featured_work() . sf_section_ai_apps() . sf_section_games() . sf_section_timeline_teaser() . sf_section_process() . sf_section_home_faq() . sf_section_cta();
}

function sf_page_services() {
	$who = sf_group(
		sf_card( 'pin', 'Local businesses (PH)', 'Clinics, retailers, restaurants and startups that need a site that looks premium and is easy to update. Billing in PHP is welcome.', 'Philippines · SMEs' )
		. sf_card( 'world', 'International clients', 'Small businesses and founders in the US, AU, UK and beyond who want a reliable remote WordPress developer with overlapping hours.', 'Remote · Async-friendly' )
		. sf_card( 'building', 'Agencies and teams', 'White-label WordPress builds, plugin work and QA support for agencies and product teams that need an extra senior pair of hands.', 'White-label · Product teams' ),
		array( 'layout' => 'grid', 'min' => '17rem', 'cols' => 3, 'gap' => '30', 'name' => 'Who I work with' )
	);
	$robots = sf_group(
		sf_bot( 'scout', '150px' ) . sf_bot( 'pulse', '150px' ) . sf_bot( 'cartie', '150px' ),
		array( 'layout' => 'flex', 'justify' => 'center', 'wrap' => true, 'gap' => '40', 'name' => 'Robot crew' )
	);
	return sf_page_header( 'services --list --verbose', 'Web design and development services in the Philippines', 'Website design and development for businesses in Metro Manila, across the Philippines and worldwide, built on WordPress by a senior web developer. No packages and no price lists: tell me what you need and I\'ll shape the right solution around your goals and budget.', 'byte' )
		. sf_section_services( true )
		. sf_section( 'Who I work with', sf_head( 'who --clients', 'Who I work with' ) . $who . $robots )
		. sf_section_areas()
		. sf_section_process()
		. sf_section_faq()
		. sf_section_cta();
}

function sf_page_work() {
	$chips = sf_buttons(
		array(
			array( 'All', null ),
			array( 'Healthcare', null ),
			array( 'E-commerce', null ),
			array( 'Retail', null ),
			array( 'Real estate', null ),
			array( 'Finance', null ),
			array( 'AI apps', null ),
		),
		array( 'class' => 'is-style-filter-chips', 'name' => 'Filter chips (labels must match project types)' )
	);
	return sf_page_header( 'ls ./work --all', 'Website design and development portfolio', 'WordPress websites I\'ve designed and developed for clients in healthcare, e-commerce, retail, real estate and finance, in the Philippines and abroad, plus my own Android apps. Pick an industry to see only that work, and hover a card to scroll the page.', 'cartie' )
		. sf_section( 'All projects', $chips . sf_spacer( '1rem' ) . sf_query_projects( array( 'per' => 30, 'min' => '20rem', 'name' => 'All projects', 'id' => 21 ) ), array( 'pad' => array( '20', '60' ) ) )
		. sf_section_cta();
}

function sf_page_about() {
	$story  = sf_p( 'whoami', array( 'class' => 'is-style-prompt' ) );
	$story .= sf_h( 'Hi, I\'m John Ray', array( 'level' => 1 ) );
	$story .= sf_p( 'I\'m a senior front-end and WordPress web developer based in Mandaluyong, Metro Manila, Philippines, with more than 11 years in WordPress. I started building sites for local businesses in 2015 and went on to agency work at Comm&amp;Sense, Sourcefit and Sunday Studio. Then came product engineering: five years building plugins and features at BuddyBoss, and senior plugin work at Nexcess.', array( 'size' => 'large' ) );
	$story .= sf_p( 'Through it all I\'ve kept SiteFlicker going, turning designs into fast, editable WordPress sites for clients. Lately I\'ve been building independent apps with AI-assisted workflows using Claude, OpenAI Codex and Devin AI, from an Android point-of-sale app for a restaurant to browser games. You can hire me as a ' . sf_a( '/', 'web developer in the Philippines' ) . ' for a single project or as part of your team.' );
	$story .= sf_list( array( 'Manila, PH · GMT+8', 'Remote-ready', '11+ years', 'BS Computer Science, EARIST', 'Freelance and full-time' ), array( 'class' => 'is-style-chips', 'name' => 'Quick facts' ) );
	$how    = sf_group(
		sf_card( 'terminal', 'Clean, editable builds', 'Native blocks, sensible structure and no lock-in. Your team can edit text, images and links without calling me.' )
		. sf_card( 'speed', 'Performance first', 'Lightweight themes, optimized images and minimal JavaScript, measured against Core Web Vitals.' )
		. sf_card( 'messenger', 'Clear communication', 'Regular updates, honest timelines and quick replies, whether you\'re in Manila or across the world.' ),
		array( 'layout' => 'grid', 'min' => '16rem', 'cols' => 3, 'gap' => '30', 'name' => 'How I work' )
	);
	$stack  = sf_list(
		array( 'HTML5', 'CSS3', 'JavaScript', 'jQuery', 'Bootstrap', 'React (basic)', 'Vue.js (basic)', 'PHP', 'MySQL', 'WordPress', 'WooCommerce', 'REST APIs', 'Git', 'Figma', 'Adobe XD', 'Photoshop', 'Google Analytics', 'Claude', 'OpenAI Codex', 'Devin AI' ),
		array( 'class' => 'is-style-chips', 'name' => 'Tech stack' )
	);
	return sf_section(
		'About intro',
		sf_cols(
			array(
				array( sf_bot( 'flick', '300px', array( 'align' => 'center' ) ), '35%', array( 'valign' => 'center' ) ),
				array( $story, '65%', array( 'valign' => 'center' ) ),
			),
			array( 'valign' => 'center', 'gap' => '50' )
		),
		array( 'pad' => array( '50', '40' ) )
	)
		. sf_section( 'How I work', sf_head( 'cat ./values', 'How I work' ) . $how )
		. sf_section(
			'Stack',
			sf_cols(
				array(
					array( sf_head( 'stack --list', 'Tools I use every day', 'From hand-written PHP to AI-assisted prototyping.' ) . $stack, '70%', array( 'valign' => 'center' ) ),
					array( sf_bot( 'spark', '220px', array( 'align' => 'center' ) ), '30%', array( 'valign' => 'center' ) ),
				),
				array( 'valign' => 'center' )
			)
		)
		. sf_section_timeline_teaser()
		. sf_section_cta();
}

function sf_page_resume() {
	$head  = sf_p( 'cat resume.md', array( 'class' => 'is-style-prompt' ) );
	$head .= sf_h( 'John Ray Portuguez', array( 'level' => 1 ) );
	$head .= sf_p( 'Senior Front-End Developer · WordPress and PHP Specialist · AI-Assisted Development', array( 'size' => 'large', 'color' => 'green' ) );
	$head .= sf_p( 'Senior WordPress developer with 11+ years in front-end development, custom WordPress themes, plugins and web applications. Proficient in HTML5, CSS3, JavaScript, PHP and responsive development, with experience turning designs into functional, user-friendly websites. Skilled in debugging, performance optimization, maintenance and technical troubleshooting, and experienced in development, testing, deployments and product releases. I also build independent software with AI-assisted tools including OpenAI Codex, Devin AI and Claude.', array( 'class' => 'sf-measure' ) );
	$head .= sf_buttons(
		array(
			array( 'resume.pdf', sf_resume_url(), array( 'class' => 'sf-icon-download', 'target' => 1 ) ),
			array( 'print view', '#print', array( 'style' => 'glass-pill', 'class' => 'sf-icon-print sf-print' ) ),
			array( 'LinkedIn', 'https://www.linkedin.com/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-linkedin', 'target' => 1 ) ),
			array( 'GitHub', 'https://github.com/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-github', 'target' => 1 ) ),
		),
		array( 'name' => 'Resume actions' )
	);
	$avail = sf_p( 'Open to full-time and contract front-end and WordPress roles · Remote or Manila-based · GMT+8', array( 'class' => 'is-style-badge sf-open-to-work' ) );

	$skills = array(
		array( 'code', 'Front-end', 'HTML5 · CSS3 · JavaScript · jQuery · Bootstrap · Responsive · React (basic) · Vue.js (basic)' ),
		array( 'wordpress', 'WordPress and back-end', 'WordPress · Custom themes · Plugins · Templates · WooCommerce · PHP · MySQL · API integrations' ),
		array( 'ai', 'AI and emerging tech', 'OpenAI Codex · Devin AI · Claude · AI-assisted coding · Prompt engineering · Workflow automation · Rapid prototyping' ),
		array( 'speed', 'Development and optimization', 'Debugging · Troubleshooting · QA testing · Version control · Deployments · Performance · SEO · Google Analytics' ),
		array( 'design', 'Design and UI/UX', 'Figma · Adobe XD · Photoshop · UI/UX implementation · Responsive design · Design-to-code' ),
	);
	$sk = '';
	foreach ( $skills as $s ) {
		$sk .= sf_group(
			sf_h( $s[1], array( 'level' => 4, 'class' => 'sf-icon-' . $s[0] ) ) . sf_p( $s[2], array( 'class' => 'is-style-tags' ) ),
			array( 'class' => 'is-style-glass-card', 'padx' => '20', 'gap' => '10', 'layout' => 'default', 'name' => 'Skills: ' . $s[1] )
		);
	}
	$edu = sf_group(
		sf_h( 'Education', array( 'level' => 3, 'class' => 'sf-icon-school', 'size' => 'large' ) )
		. sf_p( '<strong>BS Computer Science</strong><br>Eulogio "Amang" Rodriguez Institute of Science and Technology (EARIST), Manila · 2011 – 2015', array( 'size' => 'small' ) )
		. sf_p( '<strong>Diploma in Computer Programming</strong><br>Datamex Institute of Computer Technology, Pasig City · 2008 – 2010', array( 'size' => 'small' ) )
		. sf_p( '<strong>Computer Services</strong><br>Manpower Learning Center, Mandaluyong City · 2006', array( 'size' => 'small' ) ),
		array( 'class' => 'is-style-glass-card', 'padx' => '30', 'gap' => '20', 'layout' => 'default', 'name' => 'Education' )
	);
	$projects = sf_group(
		sf_h( 'Select website projects', array( 'level' => 3, 'class' => 'sf-icon-laptop', 'size' => 'large' ) )
		. sf_list(
			array(
				'<a href="https://nicolacerini.com/" target="_blank" rel="noreferrer noopener">Nicola Cerini</a> · fashion and accessories e-commerce',
				'<a href="https://www.manilamed.com.ph/" target="_blank" rel="noreferrer noopener">ManilaMed</a> · healthcare and hospital',
				'<a href="https://rawjuicebar.ph/" target="_blank" rel="noreferrer noopener">RAW Juice Bar</a> · health and wellness e-commerce',
				'<a href="http://rosen-alp.com/" target="_blank" rel="noreferrer noopener">Rosen-Alp</a> · fragrance and lifestyle retail',
				'<a href="https://ph.synergenpharma.com/home/" target="_blank" rel="noreferrer noopener">Synergen</a> · pharmaceutical',
				'<a href="https://www.alpinaheights.com/" target="_blank" rel="noreferrer noopener">Alpina Heights</a> · real estate',
				'<a href="https://jcashinc.com/" target="_blank" rel="noreferrer noopener">JCash</a> · business consulting and investment',
			)
		)
		. sf_h( 'Independent and AI-assisted projects', array( 'level' => 3, 'class' => 'sf-icon-ai', 'size' => 'large' ) )
		. sf_list(
			array(
				'<a href="https://www.siteflicker.com/allies-pos/" target="_blank" rel="noreferrer noopener">Allie\'s POS</a> · offline Android point-of-sale app',
				'<a href="https://play.google.com/store/apps/details?id=com.pocketling.game" target="_blank" rel="noreferrer noopener">Puffisle</a> · 3D pet game for Android, on Google Play',
				'<a href="https://siteflicker.com/games/" target="_blank" rel="noreferrer noopener">SiteFlicker Games</a> · browser games to play alone or with friends',
			)
		),
		array( 'class' => 'is-style-glass-card', 'padx' => '30', 'gap' => '20', 'layout' => 'default', 'name' => 'Projects list' )
	);
	$chips = sf_buttons(
		array( array( 'All', null ), array( 'WordPress', null ), array( 'PHP', null ), array( 'JavaScript', null ), array( 'Plugins', null ), array( 'SEO', null ), array( 'AI-assisted', null ) ),
		array( 'class' => 'is-style-filter-chips', 'name' => 'Skill filter (matches the Tags line in each role)' )
	);
	$main = sf_p( 'git log --career', array( 'class' => 'is-style-prompt' ) ) . sf_h( 'Experience' ) . $chips . sf_spacer( '2.5rem' ) . sf_roles();
	$side = sf_bot( 'archie', '220px', array( 'align' => 'center' ) ) . sf_p( 'skills', array( 'class' => 'is-style-prompt' ) ) . sf_group( $sk, array( 'layout' => 'default', 'gap' => '20', 'name' => 'Skills' ) ) . $edu;
	return sf_section( 'Resume header', sf_group( $head . $avail, array( 'layout' => 'default', 'name' => 'Intro' ) ), array( 'pad' => array( '50', '30' ) ) )
		. sf_section(
			'Resume body',
			sf_cols(
				array(
					array( $main, '64%' ),
					array( $side, '36%' ),
				),
				array( 'gap' => '50' )
			),
			array( 'pad' => array( '30', '50' ) )
		)
		. sf_section( 'Projects', $projects, array( 'pad' => array( '20', '50' ), 'content' => '980px' ) )
		. sf_section( 'Contact', sf_p( 'contact', array( 'class' => 'is-style-prompt', 'align' => 'center' ) ) . sf_h( 'Let\'s talk about the role', array( 'align' => 'center' ) ) . sf_synced( 'sf_contact_ref', 'siteflicker/contact-links' ), array( 'pad' => array( '40', '60' ) ) );
}

function sf_page_contact() {
	$client = sf_group(
		sf_h( 'Have a project?', array( 'level' => 3, 'class' => 'sf-icon-rocket', 'size' => 'x-large' ) )
		. sf_p( 'Website design and development, WooCommerce stores, redesigns, speed fixes or an app idea. Tell me about your goals, timeline and any links, and I\'ll come back with next steps.' )
		. sf_buttons( array( array( 'email me', 'mailto:johnrayportuguez@gmail.com?subject=Project%20inquiry', array( 'class' => 'sf-icon-mail' ) ) ) ),
		array( 'class' => 'is-style-glass-card', 'padx' => '40', 'layout' => 'default', 'name' => 'For clients' )
	);
	$hire   = sf_group(
		sf_h( 'Hiring?', array( 'level' => 3, 'class' => 'sf-icon-briefcase', 'size' => 'x-large' ) )
		. sf_p( 'I\'m open to full-time and contract front-end and WordPress roles, remote or Manila-based. Happy to do a technical interview or a paid test task.' )
		. sf_buttons( array( array( 'view resume', '/resume/', array( 'style' => 'gradient-border', 'class' => 'sf-icon-arrow' ) ) ) ),
		array( 'class' => 'is-style-gradient-border', 'padx' => '40', 'layout' => 'default', 'name' => 'For recruiters' )
	);
	return sf_page_header( 'ping john-ray', 'Let\'s talk about your project', 'It\'s {time} in Manila right now. I usually reply within a few hours.', 'ping' )
		. sf_section(
			'Two paths',
			sf_group( $client . $hire, array( 'layout' => 'grid', 'min' => '20rem', 'cols' => 2, 'gap' => '30', 'name' => 'Clients and recruiters' ) )
			. sf_spacer( '1.5rem' )
			. sf_p( 'reach me directly', array( 'class' => 'is-style-prompt' ) )
			. sf_synced( 'sf_contact_ref', 'siteflicker/contact-links' )
			. sf_p( 'Phone: +63 961 127 6811 · Email: johnrayportuguez@gmail.com · Based in Mandaluyong, Metro Manila, Philippines · Working with clients worldwide', array( 'size' => 'small', 'color' => 'muted', 'class' => 'sf-icon-pin' ) ),
			array( 'pad' => array( '20', '60' ) )
		)
		. sf_section_faq();
}
