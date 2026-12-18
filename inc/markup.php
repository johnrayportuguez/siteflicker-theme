<?php
/**
 * Small helpers that emit canonical core-block markup for patterns and seeded content,
 * so everything lands in the editor as clean, valid, editable blocks.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

/** Block comment opener. */
function sf_c( $name, $attrs = array(), $self = false ) {
	$a = $attrs ? ' ' . serialize_block_attributes( $attrs ) : '';
	return '<!-- wp:' . $name . $a . ( $self ? ' /-->' : ' -->' );
}

/** Block comment closer. */
function sf_e( $name ) {
	return '<!-- /wp:' . $name . ' -->';
}

/** Class string from list. */
function sf_cls( $list ) {
	return trim( implode( ' ', array_filter( (array) $list ) ) );
}

/**
 * Group / section.
 * $o: tag, class, align, pad (preset slug or [top,bottom]), layout (constrained|flex|grid|default),
 *     justify, wrap, vertical, orientation, min (grid min col width), name (List View label), gap, content (contentSize)
 */
function sf_group( $inner, $o = array() ) {
	$attrs = array();
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	$tag = $o['tag'] ?? 'div';
	if ( 'div' !== $tag ) {
		$attrs['tagName'] = $tag;
	}
	if ( ! empty( $o['align'] ) ) {
		$attrs['align'] = $o['align'];
	}
	if ( ! empty( $o['class'] ) ) {
		$attrs['className'] = $o['class'];
	}
	$style = array();
	$css   = array();
	if ( isset( $o['pad'] ) ) {
		$p = (array) $o['pad'];
		$t = $p[0];
		$b = $p[1] ?? $p[0];
		$style['spacing']['padding'] = array();
		if ( $t ) {
			$style['spacing']['padding']['top'] = 'var:preset|spacing|' . $t;
			$css[]                              = 'padding-top:var(--wp--preset--spacing--' . $t . ')';
		}
		if ( $b ) {
			$style['spacing']['padding']['bottom'] = 'var:preset|spacing|' . $b;
			$css[]                                 = 'padding-bottom:var(--wp--preset--spacing--' . $b . ')';
		}
		if ( ! empty( $o['padx'] ) ) {
			$style['spacing']['padding']['left']  = 'var:preset|spacing|' . $o['padx'];
			$style['spacing']['padding']['right'] = 'var:preset|spacing|' . $o['padx'];
			$css[]                                = 'padding-right:var(--wp--preset--spacing--' . $o['padx'] . ')';
			$css[]                                = 'padding-left:var(--wp--preset--spacing--' . $o['padx'] . ')';
		}
	} elseif ( ! empty( $o['padx'] ) ) {
		$x                           = $o['padx'];
		$style['spacing']['padding'] = array(
			'top'    => 'var:preset|spacing|' . $x,
			'bottom' => 'var:preset|spacing|' . $x,
			'left'   => 'var:preset|spacing|' . $x,
			'right'  => 'var:preset|spacing|' . $x,
		);
		$css[]                       = 'padding-top:var(--wp--preset--spacing--' . $x . ')';
		$css[]                       = 'padding-right:var(--wp--preset--spacing--' . $x . ')';
		$css[]                       = 'padding-bottom:var(--wp--preset--spacing--' . $x . ')';
		$css[]                       = 'padding-left:var(--wp--preset--spacing--' . $x . ')';
	}
	if ( isset( $o['gap'] ) ) {
		$style['spacing']['blockGap'] = 'var:preset|spacing|' . $o['gap'];
	}
	if ( isset( $o['mt'] ) ) {
		$style['spacing']['margin'] = array( 'top' => 'var:preset|spacing|' . $o['mt'] );
		array_unshift( $css, 'margin-top:var(--wp--preset--spacing--' . $o['mt'] . ')' );
	}
	if ( $style ) {
		$attrs['style'] = $style;
	}
	$layout = $o['layout'] ?? 'constrained';
	if ( 'flex' === $layout ) {
		$l = array( 'type' => 'flex' );
		if ( ! empty( $o['orientation'] ) ) {
			$l['orientation'] = $o['orientation'];
		}
		if ( ! empty( $o['justify'] ) ) {
			$l['justifyContent'] = $o['justify'];
		}
		if ( ! empty( $o['vertical'] ) ) {
			$l['verticalAlignment'] = $o['vertical'];
		}
		if ( isset( $o['wrap'] ) ) {
			$l['flexWrap'] = $o['wrap'] ? 'wrap' : 'nowrap';
		}
		$attrs['layout'] = $l;
	} elseif ( 'grid' === $layout ) {
		$attrs['layout'] = array(
			'type'               => 'grid',
			'minimumColumnWidth' => $o['min'] ?? '16rem',
		);
		if ( ! empty( $o['cols'] ) ) {
			$attrs['layout']['columnCount'] = (int) $o['cols'];
		}
	} elseif ( 'constrained' === $layout ) {
		$attrs['layout'] = array( 'type' => 'constrained' );
		if ( ! empty( $o['content'] ) ) {
			$attrs['layout']['contentSize'] = $o['content'];
		}
	} else {
		$attrs['layout'] = array( 'type' => 'default' );
	}
	$classes = sf_cls( array( 'wp-block-group', ! empty( $o['align'] ) ? 'align' . $o['align'] : '', $o['class'] ?? '' ) );
	$st      = $css ? ' style="' . implode( ';', $css ) . '"' : '';
	return sf_c( 'group', $attrs ) . "\n<{$tag} class=\"{$classes}\"{$st}>" . $inner . "</{$tag}>\n" . sf_e( 'group' ) . "\n";
}

/** Paragraph. $o: class, size (preset), align, name */
function sf_p( $html, $o = array() ) {
	$attrs = array();
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	if ( ! empty( $o['bind'] ) ) {
		$attrs['metadata']['bindings'] = array(
			'content' => array(
				'source' => 'core/post-meta',
				'args'   => array( 'key' => $o['bind'] ),
			),
		);
	}
	if ( ! empty( $o['align'] ) ) {
		$attrs['align'] = $o['align'];
	}
	if ( ! empty( $o['class'] ) ) {
		$attrs['className'] = $o['class'];
	}
	if ( ! empty( $o['size'] ) ) {
		$attrs['fontSize'] = $o['size'];
	}
	if ( ! empty( $o['color'] ) ) {
		$attrs['textColor'] = $o['color'];
	}
	$cls = sf_cls(
		array(
			! empty( $o['align'] ) ? 'has-text-align-' . $o['align'] : '',
			$o['class'] ?? '',
			! empty( $o['color'] ) ? 'has-' . $o['color'] . '-color has-text-color' : '',
			! empty( $o['size'] ) ? 'has-' . $o['size'] . '-font-size' : '',
		)
	);
	return sf_c( 'paragraph', $attrs ) . "\n<p" . ( $cls ? ' class="' . $cls . '"' : '' ) . '>' . $html . "</p>\n" . sf_e( 'paragraph' ) . "\n";
}

/** Heading. $o: level, class, size, align, name */
function sf_h( $html, $o = array() ) {
	$lvl   = $o['level'] ?? 2;
	$attrs = array();
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	if ( ! empty( $o['align'] ) ) {
		$attrs['textAlign'] = $o['align'];
	}
	if ( 2 !== $lvl ) {
		$attrs['level'] = $lvl;
	}
	if ( ! empty( $o['class'] ) ) {
		$attrs['className'] = $o['class'];
	}
	if ( ! empty( $o['size'] ) ) {
		$attrs['fontSize'] = $o['size'];
	}
	$cls = sf_cls(
		array(
			'wp-block-heading',
			! empty( $o['align'] ) ? 'has-text-align-' . $o['align'] : '',
			$o['class'] ?? '',
			! empty( $o['size'] ) ? 'has-' . $o['size'] . '-font-size' : '',
		)
	);
	return sf_c( 'heading', $attrs ) . "\n<h{$lvl} class=\"{$cls}\">" . $html . "</h{$lvl}>\n" . sf_e( 'heading' ) . "\n";
}

/** Inline glowing accent word for headings. */
function sf_mark( $text, $color = 'green' ) {
	return '<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-' . $color . '-color">' . $text . '</mark>';
}

/**
 * Buttons. $items: [ [label, url, opts], ... ] opts: style (glass-pill|gradient-border), class, target, bind
 * $o: class, justify, name
 */
function sf_buttons( $items, $o = array() ) {
	$inner = '';
	foreach ( $items as $it ) {
		$label = $it[0];
		$url   = $it[1];
		$bo    = $it[2] ?? array();
		$attrs = array();
		$cls   = array();
		if ( ! empty( $bo['bind'] ) ) {
			$attrs['metadata'] = array(
				'bindings' => array(
					'url' => array(
						'source' => 'core/post-meta',
						'args'   => array( 'key' => $bo['bind'] ),
					),
				),
			);
		}
		if ( ! empty( $bo['style'] ) ) {
			$cls[] = 'is-style-' . $bo['style'];
		}
		if ( ! empty( $bo['class'] ) ) {
			$cls[] = $bo['class'];
		}
		if ( $cls ) {
			$attrs['className'] = implode( ' ', $cls );
		}
		$t = '';
		if ( ! empty( $bo['target'] ) ) {
			$attrs['linkTarget'] = '_blank';
			$attrs['rel']        = 'noreferrer noopener';
			$t                   = ' target="_blank" rel="noreferrer noopener"';
		}
		$href   = null === $url ? '' : ' href="' . esc_url( $url ) . '"';
		$inner .= sf_c( 'button', $attrs ) . "\n" . '<div class="' . sf_cls( array_merge( array( 'wp-block-button' ), $cls ) ) . '"><a class="wp-block-button__link wp-element-button"' . $href . $t . '>' . $label . "</a></div>\n" . sf_e( 'button' ) . "\n";
	}
	$attrs = array();
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	if ( ! empty( $o['class'] ) ) {
		$attrs['className'] = $o['class'];
	}
	if ( ! empty( $o['justify'] ) || ! empty( $o['vertical'] ) ) {
		$attrs['layout'] = array( 'type' => 'flex' );
		if ( ! empty( $o['justify'] ) ) {
			$attrs['layout']['justifyContent'] = $o['justify'];
		}
		if ( ! empty( $o['vertical'] ) ) {
			$attrs['layout']['orientation'] = 'vertical';
		}
	}
	$cls = sf_cls( array( 'wp-block-buttons', $o['class'] ?? '' ) );
	return sf_c( 'buttons', $attrs ) . "\n<div class=\"{$cls}\">" . $inner . "</div>\n" . sf_e( 'buttons' ) . "\n";
}

/** List. $o: class, ordered, name */
function sf_list( $items, $o = array() ) {
	$attrs = array();
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	$tag = empty( $o['ordered'] ) ? 'ul' : 'ol';
	if ( 'ol' === $tag ) {
		$attrs['ordered'] = true;
	}
	if ( ! empty( $o['class'] ) ) {
		$attrs['className'] = $o['class'];
	}
	$inner = '';
	foreach ( $items as $li ) {
		$inner .= sf_c( 'list-item' ) . "\n<li>" . $li . "</li>\n" . sf_e( 'list-item' ) . "\n";
	}
	$cls = sf_cls( array( 'wp-block-list', $o['class'] ?? '' ) );
	return sf_c( 'list', $attrs ) . "\n<{$tag} class=\"{$cls}\">" . $inner . "</{$tag}>\n" . sf_e( 'list' ) . "\n";
}

/** Image from theme assets or any URL. $o: width, class, caption, alt, link, name */
function sf_img( $src, $o = array() ) {
	$attrs = array();
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	if ( ! empty( $o['id'] ) ) {
		$attrs['id'] = (int) $o['id'];
	}
	if ( ! empty( $o['width'] ) ) {
		$attrs['width'] = $o['width'];
	}
	if ( ! empty( $o['link'] ) ) {
		$attrs['linkDestination'] = 'custom';
	}
	if ( ! empty( $o['align'] ) ) {
		$attrs['align'] = $o['align'];
	}
	if ( ! empty( $o['class'] ) ) {
		$attrs['className'] = $o['class'];
	}
	$cls   = sf_cls( array( 'wp-block-image', ! empty( $o['align'] ) ? 'align' . $o['align'] : '', ! empty( $o['width'] ) ? 'is-resized' : '', $o['class'] ?? '' ) );
	$style = ! empty( $o['width'] ) ? ' style="width:' . $o['width'] . '"' : '';
	$icls  = ! empty( $o['id'] ) ? ' class="wp-image-' . (int) $o['id'] . '"' : '';
	$img   = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $o['alt'] ?? '' ) . '"' . $icls . $style . '/>';
	if ( ! empty( $o['link'] ) ) {
		$img = '<a href="' . esc_url( $o['link'] ) . '">' . $img . '</a>';
	}
	$cap = isset( $o['caption'] ) ? '<figcaption class="wp-element-caption">' . $o['caption'] . '</figcaption>' : '';
	return sf_c( 'image', $attrs ) . "\n<figure class=\"{$cls}\">" . $img . $cap . "</figure>\n" . sf_e( 'image' ) . "\n";
}

/** Robot image block (theme SVG). */
function sf_bot( $name, $width = '200px', $extra = array() ) {
	$data = array(
		'flick'  => array( 'Flick, the SiteFlicker terminal robot', '$ hello, world|$ hire --me ✓|$ whoami → John Ray' ),
		'byte'   => array( 'Byte, the WordPress coding robot', 'compiling…|✓ build passed|theme.json loaded' ),
		'cartie' => array( 'Cartie, the e-commerce cart robot', '+1 website added|checkout ready ✓|WooCommerce ✓' ),
		'pulse'  => array( 'Pulse, the healthcare capsule robot', 'vitals: 100% uptime|♥ site is healthy|all systems normal' ),
		'spark'  => array( 'Spark, the AI orb robot', 'thinking…|✦ idea generated|built with AI ✓' ),
		'scout'  => array( 'Scout, the SEO magnifier robot', 'scanning SERPs…|rank #1 found|PageSpeed 98 ✓' ),
		'archie' => array( 'Archie, the career archivist robot', '11+ years on file|resume.pdf ready|Nexcess · BuddyBoss' ),
		'ping'   => array( 'Ping, the messenger drone robot', 'message sent ✉|reply in a few hours|ping 12ms ✓' ),
		'glitch' => array( 'Glitch, the broken 404 robot', 'reassembling…|fixed! cd ~/home|404 → 200 ✓' ),
	);
	$d = $data[ $name ];
	return sf_img(
		SF_URI . '/assets/bots/' . $name . '.svg',
		array_merge(
			array(
				'width'   => $width,
				'class'   => 'is-style-robot',
				'alt'     => $d[0],
				'caption' => $extra['say'] ?? $d[1],
				'name'    => 'Robot: ' . ucfirst( $name ),
			),
			$extra
		)
	);
}

/** Columns. $cols: [ [inner, width%|null, opts], ... ] $o: valign, class, name */
function sf_cols( $cols, $o = array() ) {
	$inner = '';
	foreach ( $cols as $c ) {
		$attrs = array();
		$st    = '';
		$cls   = array( 'wp-block-column' );
		if ( ! empty( $c[1] ) ) {
			$attrs['width'] = $c[1];
			$st             = ' style="flex-basis:' . $c[1] . '"';
		}
		if ( ! empty( $c[2]['valign'] ) ) {
			$attrs['verticalAlignment'] = $c[2]['valign'];
			$cls[]                      = 'is-vertically-aligned-' . $c[2]['valign'];
		}
		if ( ! empty( $c[2]['class'] ) ) {
			$attrs['className'] = $c[2]['class'];
			$cls[]              = $c[2]['class'];
		}
		$inner .= sf_c( 'column', $attrs ) . "\n<div class=\"" . sf_cls( $cls ) . "\"{$st}>" . $c[0] . "</div>\n" . sf_e( 'column' ) . "\n";
	}
	$attrs = array();
	$cls   = array( 'wp-block-columns' );
	if ( ! empty( $o['name'] ) ) {
		$attrs['metadata'] = array( 'name' => $o['name'] );
	}
	if ( ! empty( $o['valign'] ) ) {
		$attrs['verticalAlignment'] = $o['valign'];
		$cls[]                      = 'are-vertically-aligned-' . $o['valign'];
	}
	if ( ! empty( $o['class'] ) ) {
		$attrs['className'] = $o['class'];
		$cls[]              = $o['class'];
	}
	if ( isset( $o['gap'] ) ) {
		$attrs['style'] = array( 'spacing' => array( 'blockGap' => array( 'top' => 'var:preset|spacing|' . $o['gap'], 'left' => 'var:preset|spacing|' . $o['gap'] ) ) );
	}
	return sf_c( 'columns', $attrs ) . "\n<div class=\"" . sf_cls( $cls ) . "\">" . $inner . "</div>\n" . sf_e( 'columns' ) . "\n";
}

/** Details (FAQ). */
function sf_details( $q, $a ) {
	return sf_c( 'details' ) . "\n<details class=\"wp-block-details\"><summary>" . $q . "</summary>" . sf_p( $a ) . "</details>\n" . sf_e( 'details' ) . "\n";
}

/** Spacer. */
function sf_spacer( $h = '1rem' ) {
	return sf_c( 'spacer', array( 'height' => $h ) ) . "\n<div style=\"height:{$h}\" aria-hidden=\"true\" class=\"wp-block-spacer\"></div>\n" . sf_e( 'spacer' ) . "\n";
}

/** File block (resume PDF). */
function sf_file( $url, $name, $id = 0 ) {
	$attrs = array(
		'href'           => $url,
		'displayPreview' => false,
	);
	if ( $id ) {
		$attrs['id'] = $id;
	}
	$fid = 'wp-block-file--media-' . ( $id ? $id : 'sf-cv' );
	return sf_c( 'file', $attrs ) . "\n" . '<div class="wp-block-file"><a id="' . $fid . '" href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a><a href="' . esc_url( $url ) . '" class="wp-block-file__button wp-element-button" download aria-describedby="' . $fid . '">Download</a></div>' . "\n" . sf_e( 'file' ) . "\n";
}

/** Term IDs for project types by slug. */
function sf_term_ids( $slugs ) {
	$ids = array();
	foreach ( (array) $slugs as $s ) {
		$t = get_term_by( 'slug', $s, 'project_type' );
		if ( $t ) {
			$ids[] = (int) $t->term_id;
		}
	}
	return $ids;
}

/** Synced pattern reference, or the raw markup if not created yet. */
function sf_synced( $option, $pattern_slug ) {
	$id = (int) get_option( $option );
	if ( $id && get_post( $id ) ) {
		return sf_c( 'block', array( 'ref' => $id ), true ) . "\n";
	}
	$map = array(
		'siteflicker/contact-links' => 'sf_contact_links_markup',
		'siteflicker/cta-band'      => 'sf_cta_band_markup',
	);
	return isset( $map[ $pattern_slug ] ) ? call_user_func( $map[ $pattern_slug ] ) : '';
}

/** Theme asset URL. */
function sf_asset( $path ) {
	return SF_URI . '/assets/' . ltrim( $path, '/' );
}

/** Resume PDF URL: the CV shipped with the theme (versioned, so a new file is never served stale). */
function sf_resume_url() {
	$file = 'docs/John-Ray-Portuguez-CV.pdf';
	$path = SF_DIR . '/assets/' . $file;
	return sf_asset( $file ) . ( file_exists( $path ) ? '?v=' . filemtime( $path ) : '' );
}
