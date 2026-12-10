<?php
/**
 * A single Compare entry.
 *
 * A Compare entry has no fixed design. Its whole page is built in Elementor, so
 * this template only supplies the site header and footer and prints the content
 * Elementor saved (or, for an entry never opened in Elementor, nothing).
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<main id="primary" class="site-main ifn-compare-single">
		<?php the_content(); ?>
	</main><!-- #primary -->

	<?php
endwhile;

get_footer();
