<?php
/**
 * Authors directory: the short archive hero.
 *
 * The same hero the Articles and News archives use. Split out of
 * authors-layout.php so it can also be placed as its own Elementor section.
 * Edited in Appearance > Customize > Authors > Archive hero.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
/*
 * Suffixed the same way, and for the same reason, as the id in
 * template-parts/articles/hero-section.php: inc/customizer/sections/
 * articles.php and .../blogs.php both register a selective-refresh
 * partial for "#hero-title", loading before .../authors.php does, so a
 * bare id="hero-title" here would hand this page's pencil to whichever of
 * those two panels' partials the Customizer resolves first rather than to
 * Authors' own.
 */
?>
<section class="hero" aria-labelledby="hero-title-authors">
	<div class="hero-media">
		<img
			src="<?php echo esc_url( iflynepal_authors_hero_image_url() ); ?>"
			alt=""
			fetchpriority="high"
			decoding="sync"
		>
	</div>

	<div class="container hero-inner">
		<div class="hero-copy">
			<h1 id="hero-title-authors"><?php echo iflynepal_authors_hero_title_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- iflynepal_hero_title_words() escapes via iflynepal_kses_text(). ?></h1>

			<?php $iflynepal_lead = iflynepal_authors_hero_lead(); ?>
			<?php if ( '' !== $iflynepal_lead || is_customize_preview() ) : ?>
				<p class="lead" id="hero-lead-authors"><?php echo esc_html( $iflynepal_lead ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
