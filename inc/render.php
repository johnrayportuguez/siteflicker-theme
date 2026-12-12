<?php
/**
 * Front-end render filters: robots, browser frames, tokens and the open-to-work switch.
 * Content always stays in normal blocks; these filters only enhance the output.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

/**
 * Robot images: inline the theme SVG so its parts can animate, wrap it in a button
 * and pass the caption lines (one per line or separated by "|") as speech bubbles.
 */
add_filter(
	'render_block_core/image',
	function ( $html, $block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( false !== strpos( $class, 'is-style-browser-frame' ) ) {
			return sf_add_frame_bar( $html, '' );
		}
		if ( false !== strpos( $html, '/assets/brand/logo.svg' ) ) {
			return sf_inline_logo( $html );
		}
		if ( false === strpos( $class, 'is-style-robot' ) ) {
			return $html;
		}
		if ( ! preg_match( '#/assets/bots/([a-z]+)\.svg#', $html, $m ) ) {
			return $html;
		}
		if ( false !== strpos( $class, 'sf-project-bot' ) && is_singular( 'project' ) ) {
			$m[1] = sf_project_bot_name( get_queried_object_id() );
		}
		$file = SF_DIR . '/assets/bots/' . $m[1] . '.svg';
		if ( ! is_readable( $file ) ) {
			return $html;
		}
		$svg = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$svg = preg_replace( '#<\?xml.*?\?>#', '', $svg );
		// John Ray's avatar replaces the robot when assets/avatar/<name>.webp exists.
		$avatar = sf_avatar_markup( $m[1] );
		if ( $avatar ) {
			$svg = $avatar;
		}

		$alt = '';
		if ( preg_match( '#<img[^>]*alt="([^"]*)"#', $html, $a ) ) {
			$alt = $a[1];
		}
		$lines = array();
		if ( preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#s', $html, $c ) ) {
			$text  = preg_replace( '#<br\s*/?>#i', '|', $c[1] );
			$lines = array_values( array_filter( array_map( 'trim', explode( '|', wp_strip_all_tags( $text ) ) ) ) );
		}
		$label  = $avatar ? sf_avatar_label( $m[1] ) : ( $alt ? $alt : ucfirst( $m[1] ) );
		$button = sprintf(
			'<button type="button" class="sf-bot sf-bot--%1$s%6$s" aria-label="%2$s" data-say="%3$s"%5$s><span class="sf-bubble" aria-live="polite"></span>%4$s</button>',
			esc_attr( $m[1] ),
			esc_attr( $label . ' – ' . __( 'click to interact', 'siteflicker' ) ),
			esc_attr( wp_json_encode( $lines ) ),
			$svg,
			preg_match( '#<img[^>]*style="[^"]*width:\s*([0-9.]+(?:px|rem|em|%))#', $html, $w ) ? ' style="width:' . esc_attr( $w[1] ) . '"' : '',
			$avatar ? ' sf-bot--avatar' : ''
		);
		$html = preg_replace( '#<img[^>]*>#', $button, $html, 1 );
		return $html;
	},
	10,
	2
);

/**
 * Featured images with the Browser frame style get a browser bar showing the project's host.
 */
add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block, $instance ) {
		$class = $block['attrs']['className'] ?? '';
		if ( false === strpos( $class, 'is-style-browser-frame' ) || '' === trim( $html ) ) {
			return $html;
		}
		$post_id = $instance->context['postId'] ?? get_the_ID();
		$url     = $post_id ? get_post_meta( $post_id, 'sf_live_url', true ) : '';
		$host    = $url ? preg_replace( '#^www\.#', '', (string) wp_parse_url( $url, PHP_URL_HOST ) ) : 'siteflicker.com';
		return sf_add_frame_bar( $html, $host );
	},
	10,
	3
);

/**
 * Insert the fake browser bar as the first child of the figure.
 *
 * @param string $html Block HTML.
 * @param string $host Host label.
 * @return string
 */
function sf_add_frame_bar( $html, $host ) {
	$bar = '<span class="sf-frame-bar" aria-hidden="true"><i></i><i></i><i></i><span>' . esc_html( $host ) . '</span></span>';
	return preg_replace( '#(<figure[^>]*>)#', '$1' . $bar, $html, 1 );
}

/**
 * Tokens usable in any paragraph: {year}, {read_time}. {time} is filled live by JS.
 */
add_filter(
	'render_block',
	function ( $html, $block ) {
		if ( ! in_array( $block['blockName'], array( 'core/paragraph', 'core/heading', 'core/list-item' ), true ) ) {
			return $html;
		}
		if ( false !== strpos( $html, '{year}' ) ) {
			$html = str_replace( '{year}', gmdate( 'Y' ), $html );
		}
		if ( false !== strpos( $html, '{read_time}' ) ) {
			$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ) );
			/* translators: %d: minutes */
			$html = str_replace( '{read_time}', sprintf( __( '%d min read', 'siteflicker' ), max( 1, (int) ceil( $words / 220 ) ) ), $html );
		}
		return $html;
	},
	10,
	2
);

/**
 * Anything with the class "sf-open-to-work" hides when the switch in SiteFlicker Settings is off.
 */
add_filter(
	'render_block',
	function ( $html, $block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( $class && false !== strpos( $class, 'sf-open-to-work' ) && ! get_option( 'sf_open_to_work', 1 ) ) {
			return '';
		}
		return $html;
	},
	10,
	2
);

/**
 * Buttons bound to a project's Live URL disappear when the URL is empty.
 */
add_filter(
	'render_block_core/button',
	function ( $html, $block, $instance ) {
		$key = $block['attrs']['metadata']['bindings']['url']['args']['key'] ?? '';
		if ( 'sf_live_url' !== $key ) {
			return $html;
		}
		$post_id = $instance->context['postId'] ?? get_the_ID();
		return get_post_meta( (int) $post_id, 'sf_live_url', true ) ? $html : '';
	},
	10,
	3
);

/**
 * Paragraphs bound to empty project meta are hidden (no empty "Client:" rows).
 */
add_filter(
	'render_block_core/paragraph',
	function ( $html, $block, $instance ) {
		$key = $block['attrs']['metadata']['bindings']['content']['args']['key'] ?? '';
		if ( ! $key || 0 !== strpos( $key, 'sf_' ) ) {
			return $html;
		}
		$post_id = $instance->context['postId'] ?? get_the_ID();
		return '' !== trim( (string) get_post_meta( (int) $post_id, $key, true ) ) ? $html : '';
	},
	10,
	3
);

/** Which robot matches a project's type. */
function sf_project_bot_name( $id ) {
	$map = array( 'healthcare' => 'pulse', 'ai-apps' => 'spark', 'e-commerce' => 'cartie', 'retail' => 'cartie' );
	foreach ( wp_get_post_terms( $id, 'project_type', array( 'fields' => 'slugs' ) ) as $slug ) {
		if ( isset( $map[ $slug ] ) ) {
			return $map[ $slug ];
		}
	}
	return 'byte';
}

/** "More work" on a project page never lists the project you are already reading. */
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		if ( is_singular( 'project' ) && 'project' === ( $query['post_type'] ?? '' ) && 41 === (int) ( $block->context['queryId'] ?? 0 ) ) {
			$query['post__not_in'] = array( get_queried_object_id() );
		}
		return $query;
	},
	10,
	2
);

/**
 * Theme logo: inline the SVG (only when the image is still the theme's own logo.svg) so the
 * wordmark follows light/dark mode. A logo you upload yourself is left untouched.
 */
function sf_inline_logo( $html ) {
	if ( ! preg_match( '#/assets/brand/logo\.svg#', $html ) ) {
		return $html;
	}
	$svg = file_get_contents( SF_DIR . '/assets/brand/logo.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! $svg ) {
		return $html;
	}
	$alt = preg_match( '#<img[^>]*alt="([^"]*)"#', $html, $a ) ? $a[1] : 'SiteFlicker';
	$svg = str_replace( '<svg ', '<svg class="sf-logo-svg" ', $svg );
	$svg = str_replace( 'fill="#E6F1EC"', 'class="sf-logo-word"', $svg );
	$svg = str_replace( '<tspan fill="#3DDC97">', '<tspan class="sf-logo-accent">', $svg );
	$svg = preg_replace( '#\s(width|height)="\d+"#', '', $svg, 2 );
	$svg = preg_replace( '#aria-label="[^"]*"#', 'aria-label="' . esc_attr( $alt ) . '"', $svg, 1 );
	return preg_replace( '#<img[^>]*>#', $svg, $html, 1 );
}

/**
 * Featured images: tell the browser how wide each one really is, so it downloads a matching
 * size from the srcset instead of the full 1200px original. Widths measured from the layout.
 */
add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block, $instance = null ) {
		if ( false === strpos( $html, ' sizes="' ) ) {
			return $html;
		}
		$query_id = (int) ( $GLOBALS['sf_current_query'] ?? 0 );
		if ( $query_id ) {
			// Cards in a Query Loop. queryId 11 = the two-column "Featured work" grid on Home.
			$sizes = 11 === $query_id
				? '(max-width: 781px) calc(100vw - 4.5rem), (max-width: 1200px) 45vw, 550px'
				: '(max-width: 781px) calc(100vw - 4.5rem), (max-width: 1200px) 45vw, 350px';
		} elseif ( is_singular( 'project' ) ) {
			$sizes = '(max-width: 781px) calc(100vw - 2.5rem), (max-width: 1200px) 58vw, 730px';
		} else {
			$sizes = '(max-width: 1180px) calc(100vw - 2.5rem), 1080px';
		}
		return preg_replace( '/\ssizes="[^"]*"/', ' sizes="' . esc_attr( $sizes ) . '"', $html );
	},
	10,
	3
);

/** Remember which Query Loop is rendering (its inner blocks don't receive queryId). */
add_filter(
	'pre_render_block',
	function ( $pre, $block ) {
		if ( 'core/query' === ( $block['blockName'] ?? '' ) ) {
			$GLOBALS['sf_current_query'] = (int) ( $block['attrs']['queryId'] ?? -1 );
		}
		return $pre;
	},
	10,
	2
);
add_filter(
	'render_block_core/query',
	function ( $html ) {
		$GLOBALS['sf_current_query'] = 0;
		return $html;
	}
);

/*
 * Buttons inside a Query Loop share generic text ("launch →", "visit site").
 * Give each one an accessible name that includes its post title, so screen
 * readers (and Lighthouse) can tell them apart. Visible text is unchanged.
 */
add_filter(
	'render_block_core/button',
	function ( $html, $block, $instance = null ) {
		$post_id = ( $instance instanceof WP_Block ) ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
		if ( ! $post_id || false !== strpos( $html, 'aria-label=' ) || ! preg_match( '/<a\s[^>]*>(.*?)<\/a>/s', $html, $m ) ) {
			return $html;
		}
		$text  = trim( wp_strip_all_tags( $m[1] ), " \t\n\r\0\x0B→" );
		$title = wp_strip_all_tags( get_the_title( $post_id ) );
		if ( '' === $text || '' === $title ) {
			return $html;
		}
		$label = ucfirst( $text ) . ' ' . $title;
		if ( false !== strpos( $html, 'target="_blank"' ) ) {
			$label .= ' ' . __( '(opens in a new tab)', 'siteflicker' );
		}
		return preg_replace( '/<a\s/', '<a aria-label="' . esc_attr( $label ) . '" ', $html, 1 );
	},
	10,
	3
);

/**
 * Avatar image (John Ray's Meta avatar) for a robot slot, or '' when there is none.
 *
 * @param string $name Robot name (flick, byte, ...).
 * @return string
 */
function sf_avatar_markup( $name ) {
	$rel  = '/assets/avatar/' . $name . '.webp';
	$file = SF_DIR . $rel;
	if ( ! is_readable( $file ) ) {
		return '';
	}
	$size = getimagesize( $file );
	return sprintf(
		'<span class="sf-avatar"><img src="%1$s" alt="" width="%2$d" height="%3$d" decoding="async"%4$s></span>',
		esc_url( SF_URI . $rel . '?v=' . filemtime( $file ) ),
		$size ? $size[0] : 300,
		$size ? $size[1] : 300,
		'flick' === $name ? '' : ' loading="lazy"'
	);
}

/**
 * Accessible label for an avatar slot.
 *
 * @param string $name Robot name.
 * @return string
 */
function sf_avatar_label( $name ) {
	$labels = array(
		'flick'  => __( 'John Ray waving hello', 'siteflicker' ),
		'byte'   => __( 'John Ray giving two thumbs up', 'siteflicker' ),
		'cartie' => __( 'John Ray clapping', 'siteflicker' ),
		'scout'  => __( 'John Ray thinking', 'siteflicker' ),
		'archie' => __( 'John Ray pointing at you', 'siteflicker' ),
		'ping'   => __( 'John Ray waving hello', 'siteflicker' ),
		'pulse'  => __( 'John Ray hugging a heart', 'siteflicker' ),
		'spark'  => __( 'John Ray with glowing eyes', 'siteflicker' ),
		'glitch' => __( 'John Ray facepalming', 'siteflicker' ),
	);
	return ( $labels[ $name ] ?? __( 'John Ray', 'siteflicker' ) ) . ' – ' . __( 'avatar', 'siteflicker' );
}
