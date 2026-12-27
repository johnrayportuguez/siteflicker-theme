<?php
/**
 * One-time starter content, created when the theme is activated.
 * Guarded by the "sf_seeded" option so it never overwrites your edits.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'sf_seed' );

/** Import a theme image into the Media Library (once). */
function sf_import_media( $rel, $title, $alt = '' ) {
	$map = get_option( 'sf_media_map', array() );
	if ( isset( $map[ $rel ] ) && get_post( $map[ $rel ] ) ) {
		return (int) $map[ $rel ];
	}
	$path = SF_DIR . '/assets/' . $rel;
	if ( ! is_readable( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$up = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $up['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_mime_type' => $type['type'],
			'post_status'    => 'inherit',
		),
		$up['file']
	);
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	if ( 0 === strpos( (string) $type['type'], 'image/' ) ) {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt ? $alt : $title );
	$map[ $rel ] = $id;
	update_option( 'sf_media_map', $map, false );
	return (int) $id;
}

/** Case study body for client projects. */
function sf_case_body( $challenge, $solution, $result ) {
	return sf_h( 'The challenge', array( 'class' => 'sf-icon-search' ) ) . sf_p( $challenge )
		. sf_h( 'What I built', array( 'class' => 'sf-icon-code' ) ) . sf_p( $solution )
		. sf_h( 'The result', array( 'class' => 'sf-icon-rocket' ) ) . sf_p( $result );
}

/** Body for apps. */
function sf_app_body( $what, $features ) {
	return sf_h( 'What it does', array( 'class' => 'sf-icon-terminal' ) ) . sf_p( $what )
		. sf_h( 'Highlights', array( 'class' => 'sf-icon-ai' ) ) . sf_list( $features )
		. sf_p( 'Built independently using an AI-assisted workflow (Claude, OpenAI Codex and Devin AI) for rapid prototyping, with hand-tuned front-end and QA.', array( 'class' => 'is-style-tags' ) );
}

/** Run the seed. */
function sf_seed() {
	if ( get_option( 'sf_seeded' ) ) {
		return;
	}
	update_option( 'sf_seeded', 'running', false );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}

	$admins = get_users(
		array(
			'role'   => 'administrator',
			'number' => 1,
			'fields' => 'ID',
		)
	);
	$author = $admins ? (int) $admins[0] : 1;

	// 1. Project types.
	$types = array(
		'healthcare'  => 'Healthcare',
		'e-commerce'  => 'E-commerce',
		'retail'      => 'Retail',
		'real-estate' => 'Real estate',
		'finance'     => 'Finance',
		'hospitality' => 'Hospitality',
		'ai-apps'     => 'AI apps',
	);
	foreach ( $types as $slug => $name ) {
		if ( ! term_exists( $slug, 'project_type' ) ) {
			wp_insert_term( $name, 'project_type', array( 'slug' => $slug ) );
		}
	}

	// 2. Projects.
	$projects = array(
		array( 'ManilaMed', 1, array( 'healthcare' ), 'img/shots/manilamed.webp', 'ManilaMed – Medical Center Manila', 'Healthcare', '', 'WordPress · PHP · JavaScript', 'https://www.manilamed.com.ph/', 'A healthcare website showcasing hospital services, medical specialists and patient resources, built to help patients find the right care quickly.',
			sf_case_body( 'A busy hospital needed patients to find services, specialists and resources quickly on any device without wading through outdated pages.', 'A responsive WordPress site with clear service and specialist sections, patient resources and an editor-friendly structure so the hospital team can publish updates themselves.', '[Edit: add a measurable result, e.g. faster load times, more inquiries or easier updates for staff.]' ) ),
		array( 'RAW Juice Bar', 2, array( 'e-commerce', 'retail' ), 'img/shots/rawjuicebar.webp', 'RAW Juice Bar', 'Health and wellness e-commerce', '', 'WordPress · WooCommerce', 'https://rawjuicebar.ph/', 'An e-commerce website for natural juices, smoothies and wellness products, with a fresh look and a quick mobile checkout.',
			sf_case_body( 'A growing wellness brand wanted to sell juices, smoothies and wellness products online with a look as fresh as the products.', 'A WooCommerce store with vibrant product pages, simple category browsing and a mobile-first checkout.', '[Edit: add a result, e.g. online orders per week or conversion improvements.]' ) ),
		array( 'Rosen-Alp', 3, array( 'retail', 'e-commerce' ), 'img/lightbox-perfume.webp', 'Rosen-Alp', 'Fragrance and lifestyle retail', '', 'WordPress · WooCommerce', 'http://rosen-alp.com/', 'A retail website featuring perfumes, essential oils and personalized gifts, designed to feel as premium as the products.',
			sf_case_body( 'A fragrance and lifestyle brand needed a premium online presence for perfumes, essential oils and personalized gifts.', 'An elegant retail site with rich product presentation, gift-focused navigation and responsive layouts.', '[Edit: add a result or client feedback.]' ) ),
		array( 'Nicola Cerini', 4, array( 'e-commerce', 'retail' ), 'img/shots/nicolacerini.webp', 'Nicola Cerini', 'Fashion and accessories e-commerce', '', 'WordPress · WooCommerce', 'https://nicolacerini.com/', 'An e-commerce website showcasing designer bags, accessories and homewares with a clean, editorial shopping experience.',
			sf_case_body( 'A designer brand needed an online store that matches the quality of its bags, accessories and homewares.', 'A clean, editorial WooCommerce experience with large imagery, refined typography and a smooth path to purchase.', '[Edit: add a result or client feedback.]' ) ),
		array( 'Synergen', 10, array( 'healthcare' ), 'img/lightbox-medicine.webp', 'Synergen', 'Pharmaceutical', '', 'WordPress', '', 'A corporate website for a pharmaceutical company, presenting its products and credibility clearly.',
			sf_case_body( 'A pharmaceutical company needed a trustworthy corporate site to present its products and company profile.', 'A clean, responsive WordPress site with product information and company sections.', '[Edit: add details or outcome.]' ) ),
		array( 'Alpina Heights', 11, array( 'real-estate' ), 'img/lightbox-real-state.webp', 'Alpina Heights', 'Real estate', '', 'WordPress', '', 'A real estate website presenting a residential development with amenities, galleries and inquiry paths.',
			sf_case_body( 'A residential development needed to showcase units and amenities and turn visitors into inquiries.', 'A visual WordPress site with galleries, amenities and clear inquiry calls to action.', '[Edit: add details or outcome.]' ) ),
		array( 'PhilLife', 12, array( 'finance' ), 'img/lightbox-insurance.webp', 'PhilLife', 'Insurance', '', 'WordPress', '', 'An insurance website explaining plans and building trust with prospective clients.',
			sf_case_body( 'An insurance brand needed to explain plans simply and build trust online.', 'A structured, responsive WordPress site with plan overviews and contact paths.', '[Edit: add details or outcome.]' ) ),
		array( 'Astrotel', 13, array( 'hospitality' ), 'img/lightbox-hotel.webp', 'Astrotel', 'Hotel and hospitality', '', 'WordPress', '', 'A hotel website with rooms, amenities and an easy path to booking inquiries.',
			sf_case_body( 'A hotel needed to show rooms and amenities attractively and drive booking inquiries.', 'An image-led WordPress site with room details, amenities and booking calls to action.', '[Edit: add details or outcome.]' ) ),
		array( 'Rare Earth Asia', 14, array( 'finance' ), 'img/lightbox-cryptocurrency.webp', 'Rare Earth Asia', 'Cryptocurrency', '', 'WordPress', '', 'A cryptocurrency project website explaining the offering with a modern, credible design.',
			sf_case_body( 'A crypto project needed a modern, credible website to explain its offering.', 'A modern WordPress site with clear information architecture and responsive design.', '[Edit: add details or outcome.]' ) ),
		array( 'JCash', 15, array( 'finance' ), 'img/lightbox-investment.webp', 'JCash', 'Business consulting and investment', '', 'WordPress', '', 'A business consulting and investment website presenting services and expertise.',
			sf_case_body( 'A consulting and investment firm needed a professional site that presents its services and expertise.', 'A professional WordPress site with service pages and lead-focused contact paths.', '[Edit: add details or outcome.]' ) ),
		// Apps.
		array( 'Allie\'s Dessert House', 20, array( 'ai-apps' ), 'img/shots/allies.webp', 'Allie\'s Dessert House', 'Restaurant website', 'SiteFlicker', 'HTML · CSS · JavaScript · AI-assisted', 'https://siteflicker.com/allies', 'A restaurant website for a dessert house, with a mouth-watering menu and quick contact.',
			sf_app_body( 'A restaurant website for a dessert house that shows the menu beautifully and makes it easy to order or get in touch.', array( 'Menu-first, mobile-friendly design', 'Fast static build', 'Pairs with Allie\'s POS' ) ) ),
		array( 'Allie\'s POS', 21, array( 'ai-apps' ), 'img/shots/allies-pos.webp', 'Allie\'s POS', 'Point-of-sale system', 'SiteFlicker', 'JavaScript · AI-assisted', 'https://siteflicker.com/allies-pos/', 'A browser-based point-of-sale system for a small food business: orders, totals and receipts.',
			sf_app_body( 'A point-of-sale system that runs in the browser so a small food business can take orders, total them and print receipts.', array( 'Order entry and totals', 'Works on tablets and laptops', 'No install needed' ) ) ),
		array( 'Image Optimizer', 22, array( 'ai-apps' ), 'img/shots/image-optimizer.webp', 'Image Optimizer', 'Image optimization tool', 'SiteFlicker', 'JavaScript · AI-assisted', 'https://www.siteflicker.com/image-optimizer', 'A web tool that compresses and resizes images for faster websites, right in the browser.',
			sf_app_body( 'A browser tool that compresses and resizes images so websites load faster.', array( 'In-browser processing', 'Resize and compress', 'Built for web performance' ) ) ),
		array( 'Snap Local', 23, array( 'ai-apps' ), 'img/shots/snap-local.webp', 'Snap Local', 'Screen capture and recording tool', 'SiteFlicker', 'JavaScript · AI-assisted', 'https://siteflicker.com/snap-local', 'A screen capture and recording tool that keeps everything local and private.',
			sf_app_body( 'A screen capture and recording tool that runs locally, so your recordings stay on your machine.', array( 'Capture and record', 'Local-first and private', 'Simple, fast UI' ) ) ),
		array( 'Luma', 24, array( 'ai-apps' ), 'img/shots/luma.webp', 'Luma', 'Screen brightness and eye comfort tool', 'SiteFlicker', 'JavaScript · AI-assisted', 'https://siteflicker.com/luma/', 'A screen brightness and eye comfort tool for long working sessions.',
			sf_app_body( 'A screen brightness and eye-comfort tool for long working sessions at the screen.', array( 'Dim and warm the screen', 'Eye-comfort presets', 'Lightweight' ) ) ),
		array( 'DeepWater', 25, array( 'ai-apps' ), 'img/shots/deepwater.webp', 'DeepWater', 'Web-based strategy game', 'SiteFlicker', 'JavaScript · AI-assisted', 'https://siteflicker.com/deepwater/', 'A web-based naval strategy game: one ocean, two commanders.',
			sf_app_body( 'A web-based strategy game. One ocean, two commanders, played right in the browser.', array( 'Turn-based strategy', 'Runs in any modern browser', 'Built with an AI-assisted workflow' ) ) ),
	);
	foreach ( $projects as $p ) {
		if ( get_page_by_path( sanitize_title( $p[0] ), OBJECT, 'project' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'project',
				'post_status'  => 'publish',
				'post_title'   => $p[0],
				'post_excerpt' => $p[9],
				'post_content' => $p[10],
				'menu_order'   => $p[1],
				'post_author'  => $author,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		wp_set_object_terms( $id, $p[2], 'project_type' );
		$img = sf_import_media( $p[3], $p[4] . ' website screenshot', $p[4] . ' website' );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
		update_post_meta( $id, 'sf_client', $p[6] ? $p[6] : $p[4] );
		update_post_meta( $id, 'sf_industry', $p[5] );
		update_post_meta( $id, 'sf_stack', $p[7] );
		update_post_meta( $id, 'sf_live_url', $p[8] );
	}

	// 3. Resume PDF.
	$cv = sf_import_media( 'docs/John-Ray-Portuguez-CV.pdf', 'John Ray Portuguez – CV 2026' );
	if ( $cv ) {
		update_option( 'sf_resume_id', $cv );
	}

	// 4. Synced patterns.
	if ( ! get_option( 'sf_contact_ref' ) ) {
		$cid = wp_insert_post(
			array(
				'post_type'    => 'wp_block',
				'post_status'  => 'publish',
				'post_title'   => 'Contact links',
				'post_content' => sf_contact_links_markup(),
				'post_author'  => $author,
			)
		);
		if ( $cid && ! is_wp_error( $cid ) ) {
			update_option( 'sf_contact_ref', $cid );
		}
	}
	if ( ! get_option( 'sf_cta_ref' ) ) {
		$bid = wp_insert_post(
			array(
				'post_type'    => 'wp_block',
				'post_status'  => 'publish',
				'post_title'   => 'CTA band',
				'post_content' => sf_cta_band_markup(),
				'post_author'  => $author,
			)
		);
		if ( $bid && ! is_wp_error( $bid ) ) {
			update_option( 'sf_cta_ref', $bid );
		}
	}

	// 5. Blog posts.
	$posts = array(
		array(
			'Why responsive design wins customers',
			'img/banner-devices.webp',
			'Most of your visitors are on a phone. Here\'s how responsive design turns that traffic into customers, and what to check on your own site today.',
			sf_p( 'More than half of web traffic now comes from phones, and in the Philippines it\'s even higher. If your website is hard to use on a small screen, visitors don\'t complain. They leave.' )
			. sf_h( 'What responsive really means' ) . sf_p( 'A responsive site adapts its layout, images and navigation to every screen size. It\'s more than shrinking things: content gets reorganized so the most important actions stay obvious and easy to tap.' )
			. sf_h( 'Why it matters for your business' ) . sf_list( array( '<strong>Google ranks mobile-friendly sites higher.</strong> Mobile-first indexing means your phone experience is your SEO.', '<strong>Faster pages convert better.</strong> Every extra second of loading costs visitors.', '<strong>Trust.</strong> A broken mobile layout makes a business look out of date, even when it isn\'t.' ) )
			. sf_h( 'A 5-minute check you can do now' ) . sf_list( array( 'Open your site on your phone. Can you find your phone number and main button within 3 seconds?', 'Tap every menu item. Is anything too small or too close together?', 'Run it through PageSpeed Insights and look at the mobile score.' ), array( 'ordered' => true ) )
			. sf_p( 'If any of these feel painful, that\'s exactly what I fix. <a href="/contact/">Tell me about your site</a> and I\'ll send you a quick review.' ),
		),
		array(
			'Grow your brand with social media (and a website that backs it up)',
			'img/social-media-engagement.webp',
			'Social media brings attention; your website turns it into trust and sales. How to make the two work together.',
			sf_p( 'Social media is where people discover you. Your website is where they decide to buy, book or hire. Brands that grow treat the two as one system.' )
			. sf_h( 'Make every post lead somewhere' ) . sf_p( 'Each campaign should point to a focused landing page instead of your homepage: a product, an offer, a booking form. Fewer choices mean more action.' )
			. sf_h( 'Look the same everywhere' ) . sf_p( 'Use the same colors, tone and visuals on your profiles and your site. Consistency makes you recognizable and trustworthy.' )
			. sf_h( 'Measure what matters' ) . sf_list( array( 'Add UTM tags to your social links.', 'Track conversions in Google Analytics 4, not just likes.', 'Double down on the posts that send real visitors.' ) )
			. sf_h( 'Share-ready pages' ) . sf_p( 'Set Open Graph images and descriptions so your links look great when shared. This site does it automatically for every page.' ),
		),
		array(
			'How SSL keeps your website (and your customers) secure',
			'img/ssl-website.webp',
			'That little padlock matters more than you think. What SSL does, why browsers warn without it, and how to switch your site to HTTPS safely.',
			sf_p( 'SSL (more precisely TLS) encrypts the connection between your visitor\'s browser and your website. It\'s the difference between <code>http://</code> and <code>https://</code>, and the padlock in the address bar.' )
			. sf_h( 'Why it\'s non-negotiable' ) . sf_list( array( '<strong>Privacy:</strong> forms, logins and payments are protected from snooping.', '<strong>Trust:</strong> browsers mark non-HTTPS sites as "Not secure".', '<strong>SEO:</strong> HTTPS is a ranking signal and is required for modern browser features.' ) )
			. sf_h( 'Switching a WordPress site to HTTPS' ) . sf_list( array( 'Install a certificate. Most hosts offer free Let\'s Encrypt certificates.', 'Update your WordPress Address and Site Address to https.', 'Redirect all http traffic to https.', 'Fix mixed content (images or scripts still loading over http).' ), array( 'ordered' => true ) )
			. sf_p( 'A typical server-level redirect on Apache looks like this:' )
			. sf_c( 'code' ) . "\n<pre class=\"wp-block-code\"><code>RewriteEngine On\nRewriteCond %{HTTPS} off\nRewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]</code></pre>\n" . sf_e( 'code' ) . "\n"
			. sf_p( 'Need help with certificates, redirects or mixed-content warnings? <a href="/contact/">Ping me</a>.' ),
		),
	);
	$i = 0;
	foreach ( $posts as $p ) {
		if ( get_page_by_path( sanitize_title( $p[0] ), OBJECT, 'post' ) ) {
			continue;
		}
		$pid = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $p[0],
				'post_excerpt'  => $p[2],
				'post_content'  => $p[3],
				'post_author'   => $author,
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - ( 3 - $i ) * DAY_IN_SECONDS * 9 ),
			)
		);
		++$i;
		if ( $pid && ! is_wp_error( $pid ) ) {
			$img = sf_import_media( $p[1], $p[0] );
			if ( $img ) {
				set_post_thumbnail( $pid, $img );
			}
		}
	}

	// 6. Pages.
	$pages = array(
		'home'     => array( 'Home', 'sf_page_home', 'SiteFlicker is John Ray Portuguez, a web developer in Metro Manila building fast WordPress websites and WooCommerce stores for businesses in the Philippines and worldwide.' ),
		'work'     => array( 'Work', 'sf_page_work', 'See websites built by SiteFlicker: WordPress sites and online stores for healthcare, retail, real estate and finance businesses in the Philippines and abroad.' ),
		'services' => array( 'Services', 'sf_page_services', 'SiteFlicker web design and development in the Philippines: custom WordPress sites, WooCommerce stores, Figma to code, speed and SEO for your business.' ),
		'about'    => array( 'About', 'sf_page_about', 'Meet John Ray Portuguez, the web developer behind SiteFlicker in Mandaluyong, Metro Manila, with 11+ years building WordPress websites for businesses.' ),
		'resume'   => array( 'Resume', 'sf_page_resume', 'Resume of John Ray Portuguez of SiteFlicker, a senior front-end and WordPress developer in Metro Manila. See experience, skills and education, or get the PDF.' ),
		'blog'     => array( 'Blog', null, '' ),
		'contact'  => array( 'Contact', 'sf_page_contact', 'Hire SiteFlicker for your website. Contact web developer John Ray Portuguez in Metro Manila by email, phone, WhatsApp or Messenger about your project.' ),
	);
	$ids   = array();
	foreach ( $pages as $slug => $pg ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $pg[0],
				'post_name'    => $slug,
				'post_content' => $pg[1] ? call_user_func( $pg[1] ) : '',
				'post_excerpt' => $pg[2],
				'post_author'  => $author,
			)
		);
	}

	// 7. Reading settings, permalinks, identity, tidy defaults.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $ids['home'] );
	update_option( 'page_for_posts', (int) $ids['blog'] );
	update_option( 'blogname', 'SiteFlicker' );
	update_option( 'blogdescription', 'Senior Front-End & WordPress Developer · John Ray Portuguez' );
	update_option( 'posts_per_page', 9 );
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		if ( $p ) {
			wp_trash_post( $p->ID );
		}
	}
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $privacy ) {
		update_post_meta( $privacy, '_wp_page_template', 'page-with-title' );
	}
	flush_rewrite_rules();
	update_option( 'sf_seeded', SF_VERSION );
}
