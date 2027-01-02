<?php
/**
 * Service and location landing pages: one registry (slugs, titles, schema data)
 * plus the starting block content for each page.
 * After a page exists, its text is edited in the block editor, not here.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

/**
 * Landing pages by slug. Used for titles, schema, links and llms.txt.
 * type: service|area. seo: search title. name: short label. path: URL. about: service type or area names.
 */
function sf_landing_pages() {
	return array(
		'wordpress-website-development' => array(
			'type'  => 'service',
			'path'  => '/services/wordpress-website-development/',
			'name'  => 'WordPress websites',
			'icon'  => 'wordpress',
			'desc'  => 'Custom sites your team can edit',
			'seo'   => 'WordPress Developer & Web Design in the Philippines',
			'about' => 'WordPress website design and development',
		),
		'woocommerce-developer'         => array(
			'type'  => 'service',
			'path'  => '/services/woocommerce-developer/',
			'name'  => 'WooCommerce stores',
			'icon'  => 'cart',
			'desc'  => 'Online shops with GCash, Maya and cards',
			'seo'   => 'WooCommerce Developer in the Philippines: Online Stores',
			'about' => 'WooCommerce online store development',
		),
		'website-speed-seo'             => array(
			'type'  => 'service',
			'path'  => '/services/website-speed-seo/',
			'name'  => 'Speed and SEO',
			'icon'  => 'speed',
			'desc'  => 'Faster pages that Google can read',
			'seo'   => 'Website Speed Optimization Services Philippines',
			'about' => 'Website speed optimization and technical SEO',
		),
		'website-maintenance-repair'    => array(
			'type'  => 'service',
			'path'  => '/services/website-maintenance-repair/',
			'name'  => 'Care and rescue',
			'icon'  => 'shield',
			'desc'  => 'Fixes, updates and hacked-site clean-up',
			'seo'   => 'WordPress Maintenance & Website Repair Philippines',
			'about' => 'Website maintenance and repair',
		),
		'freelance-web-developer-philippines' => array(
			'type'  => 'service',
			'path'  => '/services/freelance-web-developer-philippines/',
			'name'  => 'Freelance developer',
			'icon'  => 'code',
			'desc'  => 'One senior developer, start to finish',
			'seo'   => 'Freelance Web Developer in the Philippines',
			'about' => 'Freelance web development',
		),
		'web-developer-mandaluyong'     => array(
			'type'  => 'area',
			'path'  => '/web-developer-mandaluyong/',
			'name'  => 'Mandaluyong',
			'icon'  => 'pin',
			'desc'  => 'Home base, online or in person',
			'seo'   => 'Web Developer in Mandaluyong: Websites for Local Business',
			'about' => array( 'Mandaluyong' ),
		),
		'web-developer-makati'          => array(
			'type'  => 'area',
			'path'  => '/web-developer-makati/',
			'name'  => 'Makati',
			'icon'  => 'pin',
			'desc'  => 'Firms, clinics and restaurants',
			'seo'   => 'Web Design & Development for Makati Businesses',
			'about' => array( 'Makati' ),
		),
		'web-developer-bgc-taguig'      => array(
			'type'  => 'area',
			'path'  => '/web-developer-bgc-taguig/',
			'name'  => 'BGC and Taguig',
			'icon'  => 'pin',
			'desc'  => 'Startups, brands and product teams',
			'seo'   => 'Web Developer for BGC & Taguig Companies',
			'about' => array( 'Taguig', 'Bonifacio Global City' ),
		),
		'web-developer-ortigas-pasig'   => array(
			'type'  => 'area',
			'path'  => '/web-developer-ortigas-pasig/',
			'name'  => 'Ortigas and Pasig',
			'icon'  => 'pin',
			'desc'  => 'B2B, catalogues and Kapitolyo food',
			'seo'   => 'Web Design in Ortigas & Pasig for Growing Businesses',
			'about' => array( 'Pasig', 'Ortigas Center' ),
		),
	);
}

/* -------------------------------------------------------------------------
 * Building blocks
 * ---------------------------------------------------------------------- */

/** Inline link. */
function sf_a( $url, $text ) {
	return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
}

/** Reading-width text section. $body is ready block markup. */
function sf_lp_text( $prompt, $title, $body ) {
	return sf_section( $title, sf_head( $prompt, $title ) . $body, array( 'content' => '860px', 'pad' => array( '40', '40' ) ) );
}

/** Several paragraphs. */
function sf_lp_paras( $paras ) {
	return implode( '', array_map( 'sf_p', $paras ) );
}

/** Card grid section. $cards: [icon, title, text]. */
function sf_lp_cards( $prompt, $title, $lead, $cards, $cols = 3 ) {
	$grid = '';
	foreach ( $cards as $c ) {
		$grid .= sf_card( $c[0], $c[1], $c[2] );
	}
	return sf_section( $title, sf_head( $prompt, $title, $lead ) . sf_group( $grid, array( 'layout' => 'grid', 'min' => '17rem', 'cols' => $cols, 'gap' => '30', 'name' => 'Cards' ) ), array( 'pad' => array( '40', '40' ) ) );
}

/** Project cards picked by type. */
function sf_lp_projects( $title, $lead, $terms, $id, $per = 3 ) {
	return sf_section(
		$title,
		sf_head( 'ls ./work', $title, $lead )
		. sf_query_projects( array( 'per' => $per, 'terms' => $terms, 'id' => $id, 'name' => 'Related projects' ) )
		. sf_buttons( array( array( 'see all work', '/work/', array( 'style' => 'glass-pill', 'class' => 'sf-icon-arrow' ) ) ), array( 'justify' => 'center' ) ),
		array( 'pad' => array( '40', '40' ) )
	);
}

/** FAQ section. The FAQPage schema is read from these Details blocks. */
function sf_lp_faq( $title, $qa ) {
	$out = '';
	foreach ( $qa as $x ) {
		$out .= sf_details( $x[0], $x[1] );
	}
	return sf_section( 'FAQ', sf_head( 'faq', $title ) . sf_group( $out, array( 'class' => 'is-style-glass-card', 'padx' => '40', 'gap' => '20', 'layout' => 'default', 'name' => 'FAQ list' ) ), array( 'content' => '860px', 'pad' => array( '40', '40' ) ) );
}

/** Row of link pills. $links: [label, url]. */
function sf_lp_links( $prompt, $title, $links ) {
	$b = array();
	foreach ( $links as $l ) {
		$b[] = array( $l[0], $l[1], array( 'style' => 'glass-pill' ) );
	}
	return sf_section( $title, sf_head( $prompt, $title ) . sf_buttons( $b, array( 'name' => 'Related links' ) ), array( 'pad' => array( '40', '20' ) ) );
}

/** "Areas I serve" row for the Services page. */
function sf_section_areas() {
	$links = array();
	foreach ( sf_landing_pages() as $p ) {
		if ( 'area' === $p['type'] ) {
			$links[] = array( $p['name'], $p['path'] );
		}
	}
	return sf_lp_links( 'areas --metro-manila', 'Areas I serve in Metro Manila', $links );
}

/* -------------------------------------------------------------------------
 * Service pages
 * ---------------------------------------------------------------------- */

function sf_page_lp_wordpress() {
	return sf_page_header(
		sf_a( '/services/', 'services' ) . ' / wordpress',
		'WordPress developer in the Philippines',
		"I design and build custom WordPress websites for Philippine businesses: quick on mobile data, easy for your staff to edit, and made around how your customers actually choose who to call.",
		'byte'
	)
	. sf_lp_text(
		'cat who-its-for.md',
		'Is this the right service for you?',
		sf_lp_paras(
			array(
				"Most owners who contact me are in one of three situations. They rely on a Facebook page and want something they own. They have a website that looks dated or only one person knows how to update. Or they have a design ready and need someone to build it properly.",
				"WordPress suits all three. It's free to use, it isn't tied to one company, and another developer can take over if you ever need that. You keep the domain, the hosting account and the content.",
			)
		)
	)
	. sf_lp_cards(
		'build --include',
		"What's included",
		"Every WordPress project covers the parts that are easy to forget until after launch.",
		array(
			array( 'design', 'Design that fits your brand', "A layout made for your content and customers. If you already have a Figma or Adobe XD file, I build from that instead." ),
			array( 'wordpress', 'A theme built for you', "Native WordPress blocks with no page builder underneath. Pages load less code and there are fewer plugins to break." ),
			array( 'tool', 'Editing your team can handle', "Change text, photos, opening hours and services in the normal WordPress editor. The layout holds together while you do it." ),
			array( 'speed', 'Mobile first', "Pages are built and tested on small screens before desktop, with compressed images and light code." ),
			array( 'search', 'Search basics done right', "Clear page titles, descriptions, headings, a sitemap and business details that Google can read from day one." ),
			array( 'shield', 'A safe launch', "HTTPS, backups, spam protection and redirects from your old addresses, so existing links and rankings aren't thrown away." ),
		)
	)
	. sf_lp_text(
		'design --wordpress',
		'WordPress design and development in one place',
		sf_lp_paras(
			array(
				"Some WordPress design studios hand you a picture of a website, then pass it to someone else to build. I do both, so the design is made with real content, real phones and the WordPress editor in mind from the start.",
				"We begin with what your customers need to do: call, visit, book or ask for a quote. That decides the order of each page. Colours, type and photos come next, taken from your brand if you have one. If you don't, we agree on a simple style that you can reuse on signs and social posts.",
				"You can also bring your own designer. I'll build from their file and tell you early if something won't work well on a phone.",
			)
		)
	)
	. sf_lp_text(
		'git log --steps',
		'How a WordPress project runs',
		sf_list(
			array(
				"<strong>Talk.</strong> You tell me about the business, the customers you want more of and any deadline. A call or chat is enough to start.",
				"<strong>Plan.</strong> I send a page list and a written scope with a timeline, so you know exactly what you're agreeing to.",
				"<strong>Design and build.</strong> You see real pages on a private link, on your own phone, and comment as they take shape.",
				"<strong>Check.</strong> I test forms, links, speed and different screen sizes, and fix what turns up.",
				"<strong>Launch and hand over.</strong> The site goes live and I show your team how to edit it.",
			),
			array( 'ordered' => true )
		)
		. sf_p( "A typical business site takes 2–4 weeks. What usually slows things down is content, so it helps to collect your photos, service list and contact details early. My " . sf_a( '/wordpress-website-design-for-small-businesses-in-the-philippines/', 'guide to small business websites' ) . " lists what to prepare." )
	)
	. sf_lp_projects( 'WordPress sites I have worked on', "Healthcare and property sites, each with the challenge and how it was solved.", array( 'healthcare', 'real-estate' ), 201 )
	. sf_lp_faq(
		'WordPress questions',
		array(
			array( 'Can I update the website myself?', "Yes. Text, images, posts and most page sections are edited in the standard WordPress editor, with no code. I walk your team through it at handover." ),
			array( 'Can you redesign my current WordPress site?', "Yes. I keep the content and addresses that already bring in visitors, rebuild the design around them, and redirect any address that changes." ),
			array( 'Do you use Elementor or other page builders?', "New sites are built with native WordPress blocks because they load faster and depend on fewer plugins. I can also maintain an existing Elementor site or move it to blocks." ),
			array( 'Who owns the website when it is finished?', "You do. The domain and hosting should be registered in your name, and you get full administrator access." ),
			array( 'Do you provide hosting?', "I help you choose a host that fits your traffic and set everything up there. The account stays yours." ),
		)
	)
	. sf_lp_links(
		'see --also',
		'Related services',
		array(
			array( 'Online stores with WooCommerce', '/services/woocommerce-developer/' ),
			array( 'Speed and SEO', '/services/website-speed-seo/' ),
			array( 'Care and repair', '/services/website-maintenance-repair/' ),
		)
	)
	. sf_section_cta();
}

function sf_page_lp_woocommerce() {
	return sf_page_header(
		sf_a( '/services/', 'services' ) . ' / woocommerce',
		'WooCommerce developer in the Philippines',
		"I build WooCommerce stores for Philippine sellers who want their own shop: local payment options, sensible shipping and a checkout people can finish on a phone.",
		'cartie'
	)
	. sf_lp_text(
		'diff marketplace own-store',
		'Why sellers add their own store',
		sf_lp_paras(
			array(
				"Marketplaces are good at finding first-time buyers. They're less helpful for the second order, because the customer belongs to the platform and your product sits beside ten lookalikes.",
				"Your own store changes that. You choose how products are presented, you keep the customer list, and you can send people from Facebook, Instagram or a QR code on your packaging straight to a product. Many sellers run both: the marketplace for reach, the store for repeat customers.",
			)
		)
	)
	. sf_lp_cards(
		'cart --features',
		'What your store needs to do well',
		"These are the parts where online shops usually lose a sale.",
		array(
			array( 'receipt', 'Payments Filipinos use', "Cards, GCash, Maya and bank payments through a Philippine payment provider, plus cash on delivery if it suits your business. You open the provider account and I connect it." ),
			array( 'store', 'Shipping that makes sense', "Rates by area, weight or order total, with separate rules for Metro Manila and the provinces, and pickup if you have a physical shop." ),
			array( 'cart', 'A short checkout', "Only the fields you need, with large buttons and clear totals. No surprise fees on the last screen." ),
			array( 'bag', 'Products that are easy to manage', "Sizes, colours, stock levels, sale schedules and bulk import when you have a long list." ),
			array( 'mail', 'Clear order emails', "Branded confirmations and status updates for buyers, and instant alerts for whoever packs the orders." ),
			array( 'chart', 'Numbers you can act on', "Analytics that show which products and posts bring orders, so you know where to spend your time." ),
		)
	)
	. sf_lp_text(
		'checkout --plan',
		'From product list to first order',
		sf_list(
			array(
				"<strong>Map the catalogue.</strong> We sort products into categories a customer would recognise, and decide which options each one needs.",
				"<strong>Design the key pages.</strong> Home, category, product and checkout come first, because that's the path to an order.",
				"<strong>Connect payments, shipping and email.</strong> Each is tested with real scenarios: a provincial order, a failed payment, an item that just sold out.",
				"<strong>Load products and train your team.</strong> I import the products and show your staff how to process orders and refunds.",
				"<strong>Launch and watch.</strong> I check the first orders with you and fix anything awkward quickly.",
			),
			array( 'ordered' => true )
		)
		. sf_p( "Most stores take 4–8 weeks, depending on how many products you have and what needs connecting. Good photos and accurate stock counts save more time than anything else." )
	)
	. sf_lp_projects( 'Stores I have worked on', "Juices, perfumes and designer bags: three very different products, all built on WooCommerce.", array( 'e-commerce', 'retail' ), 202 )
	. sf_lp_faq(
		'Online store questions',
		array(
			array( 'Can customers pay with GCash or Maya?', "Yes. WooCommerce connects to Philippine payment providers that support e-wallets, cards and bank payments. The provider charges its own transaction fees and needs to approve your business account." ),
			array( 'Is WooCommerce better than Shopify?', "It depends. WooCommerce gives you more control and no platform subscription, but someone has to look after hosting and updates. Shopify handles those for a monthly fee. I'll tell you honestly if Shopify fits you better." ),
			array( 'Can you move my products from another platform?', "Usually, yes. If your current platform can export products to a spreadsheet, I can import names, descriptions, prices and images, then check the results with you." ),
			array( 'Can you fix an existing WooCommerce store?', "Yes. Checkout errors, slow product pages and payment problems are common, and most can be repaired without rebuilding the store." ),
			array( 'Will the store handle a big sale day?', "With suitable hosting and caching set up beforehand, yes. Tell me about the campaign early so the site can be tested before the traffic arrives." ),
		)
	)
	. sf_lp_links(
		'see --also',
		'Related services',
		array(
			array( 'WordPress websites', '/services/wordpress-website-development/' ),
			array( 'Make a slow store faster', '/services/website-speed-seo/' ),
			array( 'Store maintenance and fixes', '/services/website-maintenance-repair/' ),
		)
	)
	. sf_section_cta();
}

function sf_page_lp_speed() {
	return sf_page_header(
		sf_a( '/services/', 'services' ) . ' / speed-and-seo',
		'Website speed optimization services in the Philippines',
		"Slow pages lose visitors before they read a word. I find what's holding your website back, fix it, and sort out the technical SEO so Google can understand every page.",
		'scout'
	)
	. sf_lp_text(
		'lighthouse --why',
		'Signs your website needs this',
		sf_list(
			array(
				"Pages take more than a few seconds to appear on mobile data.",
				"PageSpeed Insights shows red or orange scores on mobile.",
				"You search for your own service and area, and competitors appear but you don't.",
				"Search Console lists pages as not indexed and you don't know why.",
				"The layout jumps around while loading, so people tap the wrong thing.",
				"Every new feature was another plugin, and the site got heavier each year.",
			)
		)
		. sf_p( "One or two of these can often be fixed without touching the design. If all six sound familiar, I'll tell you whether repair or a rebuild is the better use of your budget." )
	)
	. sf_lp_cards(
		'optimize --list',
		'What I work on',
		"Speed and search share the same foundation, so I treat them as one job.",
		array(
			array( 'photo', 'Images and fonts', "Right-sized, modern formats that load only when needed. On many sites this is the biggest single win." ),
			array( 'code', 'Scripts and plugins', "Removing what nobody uses, delaying what can wait and replacing heavy plugins with lighter options." ),
			array( 'database', 'Server and caching', "Page caching, compression, database clean-up and advice on hosting when the server itself is the bottleneck." ),
			array( 'search', 'Titles, headings and structure', "One clear topic per page, written the way your customers search, with no duplicate or missing descriptions." ),
			array( 'chart', 'Indexing and Search Console', "Sitemaps, redirects, broken links and crawl problems, so the pages that matter can appear in results." ),
			array( 'pin', 'Local search details', "Business details that match between your website and Google Business Profile, and structured data that confirms them." ),
		)
	)
	. sf_lp_text(
		'audit --run',
		'How the work is done',
		sf_lp_paras(
			array(
				"I start by measuring: mobile and desktop scores, real loading behaviour and what Search Console reports. You get a short list in plain language, ordered by how much each fix is likely to help.",
				"Changes are made on a copy of the site or behind a backup, one group at a time, so it's clear what caused each improvement. Then I measure again and show you the before and after.",
			)
		)
		. sf_h( "What I won't promise", array( 'level' => 3 ) )
		. sf_p( "Nobody can guarantee the first position on Google, and you should be careful with anyone who does. What I can do is remove the technical reasons your site is held back and give your pages a fair chance. Rankings then depend on your competition, your content and your reviews, and they usually take weeks or months to move." )
	)
	. sf_lp_projects( 'Sites where speed matters', "Patients and shoppers have one thing in common: they won't wait for a slow page.", array( 'healthcare', 'e-commerce' ), 203 )
	. sf_lp_faq(
		'Speed and SEO questions',
		array(
			array( 'Why is my WordPress site so slow?', "The usual causes are oversized images, too many plugins, a heavy page builder theme and hosting without caching. A quick test normally shows which one matters most on your site." ),
			array( 'Do I need a perfect PageSpeed score?', "No. A fast, stable page matters more than a perfect number. I aim for healthy Core Web Vitals on mobile, because that reflects what visitors experience." ),
			array( 'How long before my rankings improve?', "Speed gains show immediately. Search changes take longer, often several weeks to a few months, because Google has to visit the pages again and compare them with others." ),
			array( 'Will optimization change how my site looks?', "It shouldn't. The aim is the same design with less weight. If a visual element is causing the problem, I show you the options first." ),
			array( 'Can you help with my Google Business Profile?', "I can check that your website and profile agree on name, area, phone and hours, and link them properly. Reviews have to come from your real customers." ),
		)
	)
	. sf_lp_links(
		'see --also',
		'Related services',
		array(
			array( 'Rebuild on WordPress', '/services/wordpress-website-development/' ),
			array( 'Ongoing care and fixes', '/services/website-maintenance-repair/' ),
			array( 'Read: why responsive design matters', '/why-responsive-design-wins-customers/' ),
		)
	)
	. sf_section_cta();
}

function sf_page_lp_care() {
	return sf_page_header(
		sf_a( '/services/', 'services' ) . ' / care-and-rescue',
		'WordPress maintenance and website repair in the Philippines',
		"Website down, hacked or behaving strangely? Send me the address and what you're seeing. I fix broken WordPress sites, then keep them updated so it's far less likely to happen again.",
		'glitch'
	)
	. sf_lp_cards(
		'status --errors',
		'Problems I fix',
		"If yours isn't listed, describe it anyway. Screenshots help.",
		array(
			array( 'bug', 'Error messages and blank pages', "Critical errors, white screens, database connection problems and pages that stopped working after an update." ),
			array( 'shield', 'Hacked or infected sites', "Strange redirects, spam pages in Google or browser warnings. I clean the site, close the way in and help you request a review." ),
			array( 'plug', 'Plugin and theme conflicts', "Two tools that won't work together, or an abandoned plugin that needs replacing." ),
			array( 'mail', 'Forms and email', "Enquiries that never arrive, or order emails that land in spam." ),
			array( 'cart', 'Checkout failures', "Payments that don't complete, wrong shipping fees and orders stuck on pending." ),
			array( 'tool', 'A developer who disappeared', "I take over sites left half-finished, document how they work and continue from there." ),
		)
	)
	. sf_lp_text(
		'rescue --first-steps',
		'If your site is broken right now',
		sf_list(
			array(
				"<strong>Don't delete anything yet.</strong> Files and logs show what went wrong.",
				"<strong>Write down what changed.</strong> An update, a new plugin or a hosting notice is often the cause.",
				"<strong>Ask your host for the latest backup.</strong> Many keep several days of copies, and older ones get overwritten.",
				"<strong>Message me the website address and a screenshot.</strong> Never send passwords in a chat. I'll explain how to give access safely.",
			),
			array( 'ordered' => true )
		)
		. sf_p( "I usually reply within a few hours and will tell you what I think is wrong before any work starts. Monday to Saturday, 8 AM to 10 PM Manila time, is the quickest time to reach me." )
	)
	. sf_lp_text(
		'cron --monthly',
		'What regular care covers',
		sf_lp_paras(
			array(
				"Most emergencies start as a small job nobody did. Regular care means WordPress, plugins and themes are updated after a backup, not instead of one, and someone looks at the site afterwards to confirm it still works.",
				"If something fails, the fix starts from a recent backup, not from zero. Here's what regular care includes:",
			)
		)
		. sf_list(
			array(
				"<strong>Updates.</strong> WordPress, plugins and themes, with a backup taken first.",
				"<strong>Backups.</strong> Kept away from the website itself, so one problem can't take both.",
				"<strong>Security checks.</strong> Unknown users, changed files and plugins nobody maintains any more.",
				"<strong>Uptime watching.</strong> So you hear about an outage from me and not from a customer.",
				"<strong>Renewal reminders.</strong> For your domain and security certificate.",
				"<strong>Small edits.</strong> New hours, photos, staff or services.",
			)
		)
		. sf_p( "Certificates cause more surprise outages than people expect. My article on " . sf_a( '/how-ssl-keeps-your-website-and-your-customers-secure/', 'how SSL works' ) . " explains the warnings and what they mean." )
	)
	. sf_lp_faq(
		'Maintenance and repair questions',
		array(
			array( 'My website says "critical error". Can it be saved?', "Nearly always. That message usually means one plugin or theme file failed, and your content is still in the database. The cause can be found in the error log." ),
			array( 'How do I know if my site was hacked?', "Common signs are pages you didn't write, redirects to other sites, unknown administrator accounts or a warning in Chrome. If you see any of these, change your passwords from a clean device and get in touch." ),
			array( 'Can you maintain a site you did not build?', "Yes. I start with a check of plugins, backups and known problems, so we both know the condition of the site before regular care begins." ),
			array( 'Do you only work with WordPress?', "WordPress and WooCommerce are my main work. I can also repair HTML, CSS, JavaScript and PHP sites. If a problem is outside what I do well, I'll say so." ),
			array( 'What access will you need?', "Usually a temporary administrator login and sometimes your hosting panel. Create a separate account for me and remove it when the work is done." ),
		)
	)
	. sf_lp_links(
		'see --also',
		'Related services',
		array(
			array( 'Speed up a slow site', '/services/website-speed-seo/' ),
			array( 'Start fresh on WordPress', '/services/wordpress-website-development/' ),
			array( 'Fix or rebuild a store', '/services/woocommerce-developer/' ),
		)
	)
	. sf_section_cta();
}

function sf_page_lp_freelance() {
	return sf_page_header(
		sf_a( '/services/', 'services' ) . ' / freelance',
		'Freelance web developer in the Philippines',
		"One senior developer from the first message to launch and after. I design, build and look after WordPress websites for businesses in the Philippines, and join teams abroad that need an extra pair of hands.",
		'flick'
	)
	. sf_lp_text(
		'whoami --freelance',
		'What you get when you work with me',
		sf_lp_paras(
			array(
				"I'm John Ray Portuguez, a web developer in Mandaluyong, Metro Manila. I've built websites for more than 11 years, including work with BuddyBoss, Nexcess and 7 teams in total. SiteFlicker is my own practice, so the person who answers your message is the person who writes the code.",
				"That keeps things simple. Nothing gets lost between a salesperson, a project manager and a developer, and when you ask why something works the way it does, I can tell you.",
				"Freelance projects are one part of my work as a " . sf_a( '/', 'web developer in the Philippines' ) . ". I also take full-time and contract roles.",
			)
		)
	)
	. sf_lp_cards(
		'diff freelancer agency employee',
		'Freelancer, agency or full-time hire?',
		"Each one suits a different situation. Here's an honest comparison, including when I'm not the right choice.",
		array(
			array( 'briefcase', 'A freelancer', "Best for a business website, an online store, a redesign or steady upkeep. You deal with one person, and the scope can stay small." ),
			array( 'building', 'An agency', "Better when you need many specialists at once, such as branding, video, advertising and development on the same deadline." ),
			array( 'store', 'A full-time employee', "Makes sense when there's development work every day and someone in your company who can manage it." ),
		)
	)
	. sf_lp_cards(
		'ls ./work-types',
		'What people hire me for',
		'',
		array(
			array( 'wordpress', sf_a( '/services/wordpress-website-development/', 'New WordPress websites' ), "Designed and built around your customers, then handed over so your team can edit it." ),
			array( 'cart', sf_a( '/services/woocommerce-developer/', 'Online stores' ), "WooCommerce shops with local payment and shipping options." ),
			array( 'speed', sf_a( '/services/website-speed-seo/', 'Speed and SEO work' ), "Finding what slows a site down and fixing it, with before and after results." ),
			array( 'shield', sf_a( '/services/website-maintenance-repair/', 'Care and repairs' ), "Updates, backups and fixes, including for sites another developer left behind." ),
			array( 'design', 'Figma to WordPress', "Your designer's file turned into responsive, accessible pages." ),
			array( 'code', 'Contract development', "Senior front-end or WordPress help for agencies and product teams, remote and using your tools." ),
		)
	)
	. sf_lp_text(
		'cat how-i-work.md',
		'How working together goes',
		sf_list(
			array(
				"<strong>Send me a short message.</strong> Say what your business does, what you need and when. A link to your current site helps if you have one.",
				"<strong>Agree on the scope in writing.</strong> You get a page list, a timeline and what's included before anything starts.",
				"<strong>Follow the build on a private link.</strong> You see real pages early and can comment from your phone.",
				"<strong>Launch with everything in your name.</strong> The domain, hosting and administrator account belong to you.",
				"<strong>Keep going, or don't.</strong> I can look after the site afterwards, or hand it to your team with notes.",
			),
			array( 'ordered' => true )
		)
		. sf_p( "I usually reply within a few hours, Monday to Saturday, 8 AM to 10 PM Manila time. Work happens online, and in Metro Manila we can arrange to meet when a project needs it." )
		. sf_p( "Still comparing developers? My guide on " . sf_a( '/how-to-choose-a-web-developer-in-the-philippines/', 'how to choose a web developer in the Philippines' ) . " has questions to ask anyone, including me." )
	)
	. sf_lp_projects( 'Projects to look at first', "Client websites in healthcare, retail and property. Each one explains the challenge and what I built.", array( 'healthcare', 'e-commerce', 'real-estate' ), 205 )
	. sf_lp_faq(
		'Questions about hiring a freelancer',
		array(
			array( 'What happens if you are unavailable?', "Your website doesn't depend on me to stay online. You own every account, the site is built with standard WordPress blocks, and another WordPress developer can take over." ),
			array( 'Do you work with clients outside Metro Manila?', "Yes. I work online with businesses across the Philippines and abroad. Calls, chat and a preview link cover almost everything." ),
			array( 'Can you work with clients overseas?', "Yes. I've worked with international teams and can overlap with US, UK, EU and Australian hours." ),
			array( 'Do you handle both design and development?', "Yes. I can design the site and build it. If you already have a designer or a finished Figma file, I build from that." ),
			array( 'How do I check your work before hiring you?', "Open the projects on my work page, then visit the live sites on your own phone. My resume lists the teams I've worked with." ),
		)
	)
	. sf_lp_links(
		'see --also',
		'Related pages',
		array(
			array( 'See my work', '/work/' ),
			array( 'About John Ray', '/about/' ),
			array( 'All services', '/services/' ),
		)
	)
	. sf_section_cta();
}

/* -------------------------------------------------------------------------
 * Location pages. Only Mandaluyong is the home base; never claim an office elsewhere.
 * ---------------------------------------------------------------------- */

function sf_page_lp_mandaluyong() {
	return sf_page_header(
		'pwd → mandaluyong',
		'Web developer in Mandaluyong',
		"SiteFlicker is based here. If you run a shop, clinic or small company in Mandaluyong, you can work with a web developer from your own city, online or face to face by arrangement.",
		'flick'
	)
	. sf_lp_text(
		'history | grep local',
		'A city of small businesses',
		sf_lp_paras(
			array(
				"Much of Mandaluyong's trade happens on its busy streets: Boni Avenue, Shaw Boulevard, Kalentong, San Francisco and Libertad. Shops, food stalls, repair services, dental clinics and schools sit a few doors apart, and many still depend on foot traffic and a Facebook page.",
				"At the other end of the city, around EDSA, Shaw and Pioneer, are the malls, offices and condominium towers. People there search on their phones for lunch, a laundry service or a clinic they can walk to. A clear website helps the first group of businesses get found by the second.",
			)
		)
	)
	. sf_lp_cards(
		'map --needs',
		'What I build for neighbourhood businesses',
		'',
		array(
			array( 'food', 'Food and drinks', "A menu that opens instantly on a phone, opening hours, a map and one button to call or message. No PDF to pinch and zoom." ),
			array( 'health', 'Clinics and wellness', "Services, doctors' schedules and directions, with a simple way to ask about an appointment." ),
			array( 'tool', 'Home and repair services', "What you fix, which barangays you cover and real photos of finished jobs, so people trust you before they call." ),
		)
	)
	. sf_lp_text(
		'meet --local',
		'Working with someone nearby',
		sf_lp_paras(
			array(
				"Most projects run by chat, email and video call, which keeps them moving without anyone sitting in EDSA traffic. Being in the same city still helps. When a project needs it, we can arrange to meet, look at your place and decide together what customers should see first.",
				"You deal with me from the first message to launch. I've spent more than 11 years building websites with 7 teams, and I do the design, the code and the follow-up myself. My home page has more about my work as a " . sf_a( '/', 'web developer and designer in the Philippines' ) . ".",
			)
		)
		. sf_p( "If you're starting from nothing, begin with a " . sf_a( '/services/wordpress-website-development/', 'WordPress website' ) . ". If you have a site that stopped working, go straight to " . sf_a( '/services/website-maintenance-repair/', 'website repair' ) . "." )
	)
	. sf_lp_projects( 'Projects to look at first', "Shops selling juices, perfumes and bags, each with a site that makes the products easy to browse.", array( 'retail' ), 211 )
	. sf_lp_faq(
		'Questions from Mandaluyong businesses',
		array(
			array( 'Do you have an office I can visit?', "I work from Mandaluyong without a walk-in office. We can talk online first and arrange to meet in person if the project calls for it." ),
			array( 'I only have a Facebook page. Do I need a website?', "A page is a good start, but it's hard to find through Google and you don't control it. A small website gives people your services, hours and location in one place, and your Facebook posts can link to it." ),
			array( 'Can you help my business appear on Google Maps?', "Maps listings come from a Google Business Profile, which you create and verify yourself. I can make sure your website supports it with matching details and a proper link." ),
			array( 'My business is very small. Is that a problem?', "No. A few well-made pages are often all a neighbourhood business needs. Tell me what you have and I'll suggest the smallest version that does the job." ),
		)
	)
	. sf_lp_links(
		'cd ../nearby',
		'Nearby areas and services',
		array(
			array( 'Ortigas and Pasig', '/web-developer-ortigas-pasig/' ),
			array( 'Makati', '/web-developer-makati/' ),
			array( 'All services', '/services/' ),
		)
	)
	. sf_section_cta();
}

function sf_page_lp_makati() {
	return sf_page_header(
		'ssh makati-cbd',
		'Web design and development for Makati businesses',
		"In Makati, clients often check your website before they agree to a meeting. I build WordPress sites that make professional firms, clinics and restaurants look as good online as they do in person.",
		'archie'
	)
	. sf_lp_text(
		'whois --audience',
		'Who your website has to convince',
		sf_lp_paras(
			array(
				"Makati's business district grew around banks, multinational companies and the firms that serve them. If you're an accountant, law office, broker, recruiter or consultant there, your visitor is comparing you with several others in open browser tabs. They want to know what you do, who they'd deal with and whether you've handled a case like theirs.",
				"A few streets away the audience changes. Legazpi and Salcedo villages mix offices with homes, cafés and weekend markets, and Poblacion fills up after dark. Those visitors decide in seconds, on a phone, usually while already outside.",
			)
		)
	)
	. sf_lp_cards(
		'design --for',
		'Different businesses, different websites',
		'',
		array(
			array( 'briefcase', 'Professional firms', "Practice areas explained without jargon, profiles of the people clients will meet, and articles that answer the questions you hear every week." ),
			array( 'bank', 'Finance and insurance', "Careful wording, clear product pages and a structure your compliance team can review page by page before anything is published." ),
			array( 'health', 'Private clinics', "Specialists, services and insurance information that patients can find during a short break at work." ),
			array( 'food', 'Restaurants and bars', "Tonight's hours, the menu, a map pin and a reservation link within the first screen." ),
		),
		4
	)
	. sf_lp_text(
		'standup --async',
		'Made for busy schedules',
		sf_lp_paras(
			array(
				"Corporate projects stall when feedback gets lost. I keep one written scope, share a private preview link and collect comments in rounds, so a partner can review everything in ten minutes between meetings.",
				"I can work with your existing brand guide, your marketing agency or a " . sf_a( '/services/wordpress-website-development/', 'Figma design that needs building in WordPress' ) . ". I'm based in Mandaluyong, across the Pasig River, and meetings in Makati can be arranged when they're useful. For an overview of everything I do, see " . sf_a( '/', 'my web design and development work' ) . ".",
				"Already have a company site that's slow or hard to find? A " . sf_a( '/services/website-speed-seo/', 'speed and SEO check' ) . " often costs far less effort than a redesign.",
			)
		)
	)
	. sf_lp_projects( 'Healthcare and insurance work', "Websites for organisations whose visitors need to trust them first.", array( 'finance', 'healthcare' ), 212 )
	. sf_lp_faq(
		'Questions from Makati companies',
		array(
			array( 'Can you work with our in-house marketing team?', "Yes. I often handle the build while your team owns the content and brand. Everyone can edit in WordPress with permissions that match their role." ),
			array( 'Can we meet in Makati?', "Yes, by arrangement. Most of the work happens online, and a face-to-face meeting can be planned for a kickoff or an important review." ),
			array( 'Can you build in stages?', "Yes. Many firms launch the core pages first, then add articles, careers or a client resource section once the main site is live." ),
			array( 'Do you take on agency overflow?', "Yes. I do white-label WordPress builds for agencies that need an extra senior developer." ),
		)
	)
	. sf_lp_links(
		'cd ../nearby',
		'Nearby areas and services',
		array(
			array( 'BGC and Taguig', '/web-developer-bgc-taguig/' ),
			array( 'Mandaluyong', '/web-developer-mandaluyong/' ),
			array( 'All services', '/services/' ),
		)
	)
	. sf_section_cta();
}

function sf_page_lp_bgc() {
	return sf_page_header(
		'deploy --target bgc',
		'Web developer for BGC and Taguig companies',
		"Product teams, new brands and growing companies in Bonifacio Global City need websites that ship on time and hold up next to global names. I build them, or join your team to help.",
		'spark'
	)
	. sf_lp_text(
		'cat context.md',
		'The bar is higher here',
		sf_lp_paras(
			array(
				"BGC was planned as a modern business district, and it shows. Multinational offices, the stock exchange and international retail brands share the same few blocks. Your website is judged against theirs, even if your company has eight people.",
				"That doesn't mean you need a huge site. It means the basics must be excellent: sharp type, fast pages, no broken corners on mobile, and copy that says what you do in one sentence.",
				"Taguig is also much bigger than BGC. Suppliers, schools, clinics and family businesses across the rest of the city usually need something simpler: to be found, understood and contacted.",
			)
		)
	)
	. sf_lp_cards(
		'sprint --scope',
		'Where I can help',
		'',
		array(
			array( 'design', 'Figma to production', "Your designer's file turned into responsive, accessible pages that match the design closely, including the states nobody drew." ),
			array( 'speed', 'Launch pages', "A focused page for a product, event or campaign, built light enough to handle a burst of paid traffic." ),
			array( 'plug', 'Integrations', "CRM forms, live chat, payment services and custom APIs connected to WordPress without a stack of plugins." ),
			array( 'bag', 'Retail and lifestyle brands', "Online stores and lookbooks that support a physical shop, with stock and promos your staff can manage." ),
		),
		4
	)
	. sf_lp_text(
		'join --team',
		'A project, or an extra pair of hands',
		sf_lp_paras(
			array(
				"Some companies hand me the whole website. Others already have developers and need senior front-end or WordPress help for a few weeks. I'm comfortable with both: Git, code review, tickets and written updates are how I normally work.",
				"I also build apps with AI assistance, including an offline " . sf_a( '/work/allies-pos/', 'Android point-of-sale app' ) . " and browser games. It's a quick way to test an idea before committing a full budget to it.",
				"Everything runs online by default, and I can travel from Mandaluyong for a kickoff or workshop when it's arranged ahead. Teams in other cities and countries also hire me as their " . sf_a( '/', 'web developer in the Philippines' ) . ".",
			)
		)
	)
	. sf_lp_projects( 'Independent apps you can try', "Small tools and sites built with AI assistance, each with a live link.", array( 'ai-apps' ), 213 )
	. sf_lp_faq(
		'Questions from BGC and Taguig teams',
		array(
			array( 'Can you join our sprint as a contractor?', "Yes. I'm available for contract front-end and WordPress work, remote and during Philippine hours, with overlap for teams abroad." ),
			array( 'We have a tight launch date. What should we do?', "Tell me the date first. I'll say which parts can be ready by then and which should follow after launch, so you aren't surprised in the final week." ),
			array( 'Can our team take over the code later?', "Yes. Work is kept in Git with readable code and notes, so your own developers can continue without me." ),
			array( 'Do you work with businesses outside BGC?', "Yes, across all of Taguig. The process is the same, and the site is sized to what the business needs." ),
		)
	)
	. sf_lp_links(
		'cd ../nearby',
		'Nearby areas and services',
		array(
			array( 'Makati', '/web-developer-makati/' ),
			array( 'Ortigas and Pasig', '/web-developer-ortigas-pasig/' ),
			array( 'WooCommerce stores', '/services/woocommerce-developer/' ),
		)
	)
	. sf_section_cta();
}

function sf_page_lp_ortigas() {
	return sf_page_header(
		'traceroute ortigas',
		'Web design in Ortigas and Pasig',
		"From office towers in Ortigas Center to the restaurants of Kapitolyo and warehouses further east, Pasig businesses sell in very different ways. Your website should match yours.",
		'ping'
	)
	. sf_lp_text(
		'ls ./pasig',
		'One city, several kinds of business',
		sf_lp_paras(
			array(
				"Ortigas Center sits where Pasig, Mandaluyong and Quezon City meet, with offices, malls and hotels packed into a small area. Companies there often sell to other companies, so their websites need to explain a service well enough to earn an enquiry.",
				"Walk into Kapitolyo and it's a different story. The neighbourhood is known for its restaurants, and more offices and condominiums have been rising around them. With that many choices on one street, people look up the menu and photos before they pick a table.",
				"Pasig also has distributors, manufacturers and trading companies that rarely think about their website until a buyer asks for a catalogue.",
			)
		)
	)
	. sf_lp_cards(
		'match --site',
		'Websites that fit how you sell',
		'',
		array(
			array( 'building', 'B2B and service companies', "Service pages built around the problem you solve, the industries you serve and an easy route to the right person." ),
			array( 'store', 'Suppliers and distributors', "A searchable product catalogue without online payment, where buyers send an enquiry for the items and quantities they need." ),
			array( 'food', 'Kapitolyo restaurants and cafés', "Good photos, a menu you can edit yourself when prices change, and directions that mention where to park." ),
			array( 'home', 'Property and hospitality', "Galleries, amenities and location details, with an enquiry path for each unit or room type." ),
		),
		4
	)
	. sf_lp_text(
		'plan --next-door',
		'Right next door',
		sf_lp_paras(
			array(
				"I'm based in Mandaluyong, which shares Ortigas Center with Pasig, so meeting near your office is easy to arrange. Day to day, work happens online and you always have a preview link to check progress. My clients come from outside Pasig too: here's " . sf_a( '/', 'what I do as a web developer' ) . ".",
				"For catalogue sites, we start with your product list, even if it's a messy spreadsheet. I help clean up names and categories before design begins. If you decide to accept orders online later, the same site can grow into a " . sf_a( '/services/woocommerce-developer/', 'WooCommerce store' ) . " without starting again.",
				"Not sure which developer to pick? I wrote a guide on " . sf_a( '/how-to-choose-a-web-developer-in-the-philippines/', 'how to choose a web developer' ) . ", including questions to ask me or anyone else.",
			)
		)
	)
	. sf_lp_projects( 'Property, insurance and consulting work', "Sites built to explain an offer clearly and bring in enquiries.", array( 'real-estate', 'finance' ), 214 )
	. sf_lp_faq(
		'Questions from Ortigas and Pasig businesses',
		array(
			array( 'Can you make a product catalogue without prices?', "Yes. Products can show photos, specifications and a button to request details. You can switch on prices and checkout later if you want." ),
			array( 'Our product list changes often. Who updates it?', "Your staff can. Products are added one by one in WordPress or imported in bulk from a spreadsheet." ),
			array( 'Can the site send enquiries to different departments?', "Yes. Contact buttons or forms can route to sales, support or a specific branch, depending on what the visitor chooses." ),
			array( 'Do you cover the rest of Pasig?', "Yes, all of Pasig, plus nearby parts of Quezon City and San Juan. Everything can be handled online." ),
		)
	)
	. sf_lp_links(
		'cd ../nearby',
		'Nearby areas and services',
		array(
			array( 'Mandaluyong', '/web-developer-mandaluyong/' ),
			array( 'BGC and Taguig', '/web-developer-bgc-taguig/' ),
			array( 'All services', '/services/' ),
		)
	)
	. sf_section_cta();
}
