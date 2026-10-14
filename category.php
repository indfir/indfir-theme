<?php
/**
 * Category Archive Template for Indfir 2026.
 * Modular, shared across all 7 rubriks.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_cat  = get_queried_object();
$cat_slug     = $current_cat ? $current_cat->slug : 'berita';
$rubrik_cfg   = indfir_get_rubrik_config();
$cat_config   = isset( $rubrik_cfg[ $cat_slug ] ) ? $rubrik_cfg[ $cat_slug ] : array(
	'number'      => '01',
	'name'        => $current_cat->name,
	'description' => $current_cat->description,
	'subtopics'   => array(),
	'dark_hero'   => false,
);

// Global tracker to avoid duplicating posts on page 1
global $indfir_shown_ids;
$indfir_shown_ids = array();

// Check if user is on page 2+
$paged = max( 1, get_query_var( 'paged' ) );
$is_first_page = ( 1 === $paged && empty( $_GET['topik'] ) );
?>

<main id="if-content" class="if-category-page <?php echo esc_attr( 'if-cat--' . $cat_slug ); ?>">

	<?php if ( 'ekonomi' === $cat_slug ) : ?>
		<?php get_template_part( 'template-parts/market-strip' ); ?>
		<?php get_template_part( 'template-parts/market-charts' ); ?>
	<?php endif; ?>

	<!-- A. Category Hero -->
	<?php get_template_part( 'template-parts/category/hero', null, array( 'cat' => $current_cat, 'config' => $cat_config ) ); ?>

	<?php if ( $is_first_page ) : ?>
		<!-- B. Category Lead -->
		<?php get_template_part( 'template-parts/category/lead', null, array( 'cat' => $current_cat, 'config' => $cat_config ) ); ?>

		<!-- C. Category Specific Module (module-{slug}.php) -->
		<?php get_template_part( 'template-parts/category/module', $cat_slug, array( 'cat' => $current_cat, 'config' => $cat_config ) ); ?>
	<?php endif; ?>

	<!-- D. Category Archive List -->
	<?php get_template_part( 'template-parts/category/archive-list', null, array( 'cat' => $current_cat, 'config' => $cat_config, 'paged' => $paged ) ); ?>

	<!-- E. Pagination -->
	<?php get_template_part( 'template-parts/category/pagination', null, array( 'cat' => $current_cat ) ); ?>

</main>

<?php
get_footer();
