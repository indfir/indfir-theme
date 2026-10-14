<?php
/**
 * Page Template for static pages.
 *
 * @package Indfir_2026
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="if-content" class="if-page">
	<div class="if-wrap" style="padding-top: 56px; padding-bottom: 80px;">
		<?php indfir_breadcrumbs(); ?>
		<article class="if-article">
			<header class="if-article__header" style="max-width: 800px; margin-bottom: 40px;">
				<span class="if-mono if-article__kicker"><?php esc_html_e( 'HALAMAN', 'indfir-2026' ); ?></span>
				<h1 class="if-article__title" style="font-size: 56px; margin: 12px 0 0;"><?php the_title(); ?></h1>
			</header>

			<div class="if-article-content" style="max-width: 800px;">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</article>
	</div>
</main>

<?php
get_footer();
