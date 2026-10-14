<?php
/**
 * Breadcrumbs for Indfir 2026.
 *
 * Single source of truth: the link chain is built by Yoast SEO and consumed by
 * both the visible trail and the BreadcrumbList JSON-LD, so the two can never
 * drift apart. The theme only restyles Yoast's output, and on single posts adds
 * the post's rubrik — Yoast's default trail goes straight from "Home" to the
 * headline and drops the category, which also left the category out of the
 * schema.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

/**
 * Human label for a category term, preferring the rubrik config name.
 *
 * `astronomi`, `film` and `trading-kripto` exist as live categories but are not
 * in the rubrik config, so they fall back to the term name.
 *
 * @param WP_Term $term Category term.
 * @return string
 */
function indfir_rubrik_crumb_label( $term ) {
	$config = function_exists( 'indfir_get_rubrik_config' ) ? indfir_get_rubrik_config() : array();

	if ( isset( $config[ $term->slug ]['name'] ) ) {
		return $config[ $term->slug ]['name'];
	}

	return wp_specialchars_decode( $term->name, ENT_QUOTES );
}

/**
 * Shape the Yoast breadcrumb link chain.
 *
 * Yoast feeds this same array to the visible trail and to the BreadcrumbList
 * schema, so anything changed here stays consistent in both places.
 *
 * @param array $links Breadcrumb links.
 * @return array
 */
function indfir_breadcrumb_links( $links ) {
	if ( ! is_array( $links ) || array() === $links ) {
		return $links;
	}

	// Yoast ships the English "Home" label; this site is Indonesian.
	if ( isset( $links[0]['text'] ) && 'Home' === $links[0]['text'] ) {
		$links[0]['text'] = 'Beranda';
	}

	// Yoast's own labels for these two contexts are English too.
	$last = count( $links ) - 1;
	if ( $last > 0 ) {
		if ( is_search() ) {
			$links[ $last ]['text'] = sprintf(
				'Hasil pencarian untuk “%s”',
				wp_strip_all_tags( get_search_query() )
			);
		} elseif ( is_404() ) {
			$links[ $last ]['text'] = 'Halaman tidak ditemukan';
		}
	}

	if ( ! is_singular( 'post' ) || count( $links ) < 2 ) {
		return $links;
	}

	$post_id = (int) get_queried_object_id();
	$term    = null;

	if ( class_exists( 'WPSEO_Primary_Term' ) ) {
		$primary = new WPSEO_Primary_Term( 'category', $post_id );
		$term_id = $primary->get_primary_term();

		if ( $term_id ) {
			$maybe = get_term( $term_id, 'category' );
			if ( $maybe && ! is_wp_error( $maybe ) ) {
				$term = $maybe;
			}
		}
	}

	if ( ! $term ) {
		$terms = get_the_category( $post_id );
		if ( ! empty( $terms ) && ! is_wp_error( $terms[0] ) ) {
			$term = $terms[0];
		}
	}

	if ( ! $term ) {
		return $links;
	}

	// Yoast already placed this category in the chain — do not duplicate it.
	foreach ( $links as $link ) {
		if ( isset( $link['term_id'] ) && (int) $link['term_id'] === (int) $term->term_id ) {
			return $links;
		}
	}

	$url = get_category_link( $term->term_id );
	if ( is_wp_error( $url ) || ! $url ) {
		return $links;
	}

	$crumb = array(
		'url'  => $url,
		'text' => indfir_rubrik_crumb_label( $term ),
	);

	// Insert the rubrik immediately before the post itself (the last item).
	array_splice( $links, count( $links ) - 1, 0, array( $crumb ) );

	return $links;
}
add_filter( 'wpseo_breadcrumb_links', 'indfir_breadcrumb_links' );

/**
 * Match the theme's slash separator.
 *
 * Returned as markup so the slash can be dimmed independently of the crumb
 * text; Yoast outputs this filter's value unescaped (verified on the live page).
 *
 * @return string
 */
function indfir_breadcrumb_separator() {
	return '<span class="if-crumb-sep">/</span>';
}
add_filter( 'wpseo_breadcrumb_separator', 'indfir_breadcrumb_separator' );

/**
 * Render the breadcrumb trail.
 *
 * Markup comes from Yoast so the visible trail and the JSON-LD BreadcrumbList
 * are generated from one link array; the theme only wraps it for styling and
 * accessibility. No second JSON-LD block is emitted on purpose — Yoast already
 * outputs BreadcrumbList in its @graph and a duplicate would conflict.
 *
 * @param array $args Optional. 'class' => extra class names for the <nav>.
 * @return void
 */
function indfir_breadcrumbs( $args = array() ) {
	if ( ! get_theme_mod( 'indfir_show_crumbs', true ) ) {
		return;
	}

	// The front page is the root of the trail; nothing to show.
	if ( is_front_page() || ! function_exists( 'yoast_breadcrumb' ) ) {
		return;
	}

	$trail = yoast_breadcrumb( '', '', false );

	if ( ! is_string( $trail ) || '' === trim( wp_strip_all_tags( $trail ) ) ) {
		return;
	}

	$classes = 'if-crumbs';
	if ( ! empty( $args['class'] ) ) {
		$classes .= ' ' . $args['class'];
	}
	?>
	<nav class="<?php echo esc_attr( $classes ); ?>" aria-label="<?php esc_attr_e( 'Breadcrumb', 'indfir-2026' ); ?>">
		<?php echo $trail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Yoast escapes its own markup. ?>
	</nav>
	<?php
}
