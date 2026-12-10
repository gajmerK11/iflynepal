<?php
/**
 * Theme bootstrap for iFly Nepal.
 *
 * Loads the theme's feature files. All logic lives in inc/.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'IFLYNEPAL_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'IFLYNEPAL_DIR', get_template_directory() );
define( 'IFLYNEPAL_URI', get_template_directory_uri() );

require_once IFLYNEPAL_DIR . '/inc/helpers.php';
require_once IFLYNEPAL_DIR . '/inc/setup.php';
require_once IFLYNEPAL_DIR . '/inc/enqueue.php';
require_once IFLYNEPAL_DIR . '/inc/template-tags.php';
require_once IFLYNEPAL_DIR . '/inc/terms.php';
require_once IFLYNEPAL_DIR . '/inc/cookie.php';
require_once IFLYNEPAL_DIR . '/inc/privacy.php';
require_once IFLYNEPAL_DIR . '/inc/sustainability.php';
require_once IFLYNEPAL_DIR . '/inc/legal-content.php';
require_once IFLYNEPAL_DIR . '/inc/cpts/article-cpt.php';
require_once IFLYNEPAL_DIR . '/inc/sections.php';
require_once IFLYNEPAL_DIR . '/inc/articles.php';
require_once IFLYNEPAL_DIR . '/inc/article-single.php';
require_once IFLYNEPAL_DIR . '/inc/blogs.php';
require_once IFLYNEPAL_DIR . '/inc/cpts/news-cpt.php';
require_once IFLYNEPAL_DIR . '/inc/news.php';
require_once IFLYNEPAL_DIR . '/inc/news-single.php';
require_once IFLYNEPAL_DIR . '/inc/authors.php';
require_once IFLYNEPAL_DIR . '/inc/user-profile.php';
require_once IFLYNEPAL_DIR . '/inc/template-functions.php';
require_once IFLYNEPAL_DIR . '/inc/walkers/class-ifly-nepal-nav-walker.php';
require_once IFLYNEPAL_DIR . '/inc/walkers/class-ifly-nepal-footer-nav-walker.php';
require_once IFLYNEPAL_DIR . '/inc/cpts/testimonial-cpt.php';
require_once IFLYNEPAL_DIR . '/inc/cpts/compare-cpt.php';
require_once IFLYNEPAL_DIR . '/inc/testimonial-links.php';
require_once IFLYNEPAL_DIR . '/inc/meta-boxes/class-ifly-nepal-testimonial-meta-box.php';
require_once IFLYNEPAL_DIR . '/inc/settings/class-ifly-nepal-testimonial-links-settings.php';
require_once IFLYNEPAL_DIR . '/inc/customizer/customizer.php';
require_once IFLYNEPAL_DIR . '/inc/contact-form.php';
require_once IFLYNEPAL_DIR . '/inc/schema.php';
require_once IFLYNEPAL_DIR . '/inc/language-switcher.php';
require_once IFLYNEPAL_DIR . '/inc/geo-language-banner.php';
require_once IFLYNEPAL_DIR . '/inc/disable-comments.php';
require_once IFLYNEPAL_DIR . '/inc/admin-translation-column.php';
require_once IFLYNEPAL_DIR . '/inc/admin-translation-grouping.php';
require_once IFLYNEPAL_DIR . '/inc/auto-translate-content.php';
require_once IFLYNEPAL_DIR . '/inc/admin-bar-locale.php';

// Elementor loads before the theme, so its `elementor/loaded` action has already fired here.
if ( did_action( 'elementor/loaded' ) ) {
	require_once IFLYNEPAL_DIR . '/inc/elementor/elementor.php';
	require_once IFLYNEPAL_DIR . '/inc/elementor/compare-archive.php';
}
