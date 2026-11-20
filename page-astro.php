<?php
/**
 * Template Name: Astro Full Width
 *
 * Bare full-bleed template for the Belajar Astronomi sub-site pages
 * (belajar-astronomi, teleskop, statistik). Their content brings its own
 * sticky header and an iframe sized to the viewport, so the theme's
 * masthead, breadcrumbs, title and footer are left out.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<style>
.if-utilbar,.if-masthead,.if-compact-header,.if-crumbs,.if-footer{display:none!important}
.if-astro{padding:0;margin:0}
.if-astro>p{margin:0}
.if-astro>p:empty{display:none}
.if-astro .astro-bleed iframe{display:block}
</style>
<main id="if-content" class="if-page if-astro">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
