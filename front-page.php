<?php
/**
 * Front page.
 *
 * The homepage is built from fixed template parts.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	if ( function_exists( 'iflynepal_elementor_renders_page' ) && iflynepal_elementor_renders_page() ) {
		// Opened in Elementor: the fixed sections are section widgets in its layout.
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		get_template_part( 'template-parts/home/hero-section' );
		get_template_part( 'template-parts/home/trusted-partner-section' );
		get_template_part( 'template-parts/home/explore-section' );
		get_template_part( 'template-parts/home/upcoming-journeys-section' );
		get_template_part( 'template-parts/home/reasons-section' );
		get_template_part( 'template-parts/home/trust-section' );
		get_template_part( 'template-parts/home/people-section' );
		get_template_part( 'template-parts/sections/testimonials' );
		get_template_part( 'template-parts/home/guides-section' );
		get_template_part( 'template-parts/home/cta-section' );
	}
	?>
</main><!-- #primary -->

<?php
get_footer();
