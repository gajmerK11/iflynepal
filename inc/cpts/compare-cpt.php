<?php
/**
 * Compare post type.
 *
 * Mirrors the Compare type on the Cloud Colleague theme: title only, public,
 * URLs under /compare/. It carries no meta box. Unlike Cloud Colleague, an
 * entry's content is built in Elementor (see single-compare.php).
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * The post type's key.
 *
 * @since 1.0.0
 */
const IFLYNEPAL_COMPARE_POST_TYPE = 'compare';

/**
 * Registers the Compare post type.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_register_compare_cpt() {
	register_post_type(
		IFLYNEPAL_COMPARE_POST_TYPE,
		array(
			'labels'          => array(
				'name'          => __( 'Compare', 'iflynepal' ),
				'singular_name' => __( 'Compare', 'iflynepal' ),
				'add_new'       => __( 'Add New', 'iflynepal' ),
				'add_new_item'  => __( 'Add New Compare', 'iflynepal' ),
				'edit_item'     => __( 'Edit Compare', 'iflynepal' ),
				'new_item'      => __( 'New Compare', 'iflynepal' ),
			),
			'public'          => true,
			'has_archive'     => 'compare',
			'menu_icon'       => 'dashicons-chart-bar',
			'show_in_rest'    => false,

			/*
			 * Page capabilities rather than post ones, for the reason recorded on
			 * the Articles, News and Testimonials types: every `*_posts`
			 * capability has been removed from the administrator role on this
			 * install, so a type left on the defaults registers fine and is then
			 * pruned out of the admin menu.
			 */
			'capability_type' => 'page',
			'map_meta_cap'    => true,

			/*
			 * `elementor` makes the type editable in Elementor: an entry is made
			 * here with just a title, then opened with "Edit with Elementor",
			 * where the whole page is built. Without it Elementor refuses the
			 * type unless it is ticked under Elementor > Settings > General >
			 * Post Types, a setting that would not travel to staging or live.
			 */
			'supports'        => array( 'title', 'elementor' ),
			'rewrite'         => array(
				'slug'       => 'compare',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'iflynepal_register_compare_cpt' );

/**
 * Whether a published Elementor Theme Builder template draws the archive.
 *
 * Asked of Elementor Pro's own condition matching, so it also covers a template
 * made by hand rather than through "Edit Archive via Elementor".
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_compare_archive_has_template() {
	if ( ! class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
		return false;
	}

	$module = \ElementorPro\Modules\ThemeBuilder\Module::instance();

	if ( ! $module || ! $module->get_conditions_manager() ) {
		return false;
	}

	return (bool) $module->get_conditions_manager()->get_documents_for_location( 'archive' );
}

/**
 * Sends the Compare archive to the homepage until it has a design.
 *
 * There is no archive design for Compare by default, so /compare/ redirects, as
 * it does on Cloud Colleague. Once an Elementor archive template is published
 * (Compare > Edit Archive via Elementor) the archive shows it instead. Single
 * entries at /compare/{slug}/ are untouched.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_compare_archive_redirect() {
	if ( is_post_type_archive( IFLYNEPAL_COMPARE_POST_TYPE ) && ! iflynepal_compare_archive_has_template() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'iflynepal_compare_archive_redirect' );
