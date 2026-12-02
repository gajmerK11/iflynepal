<?php
/**
 * The Authors directory.
 *
 * CloudColleague's template-parts/authors/authors-layout.php, redrawn against
 * author-archive-design.html: the same short archive hero the Articles and
 * News archives use, then a grid of every author who has a published Blog,
 * Article or News story. The two live in hero-section.php and
 * list-section.php, so each can also be placed as its own Elementor section.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main ifn-retreats-page ifn-articles-page ifn-authors-page">
	<?php
	if ( function_exists( 'iflynepal_elementor_renders_page' ) && iflynepal_elementor_renders_page() ) {
		// Opened in Elementor: the hero and the grid are section widgets in its layout.
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		get_template_part( 'template-parts/authors/hero-section' );
		get_template_part( 'template-parts/authors/list-section' );
	}
	?>
</main><!-- #primary -->

<?php
get_footer();
