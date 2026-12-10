<?php
/**
 * Elementor editing for the Compare archive (/compare/).
 *
 * An archive has no post of its own, so it cannot hold an Elementor layout the
 * way a page does. Elementor Pro's Theme Builder fixes that with an Archive
 * template tied to the archive by condition. This file adds a link under
 * Compare in the admin menu, "Edit Archive via Elementor", that finds that
 * template or, on the first click, creates it as an empty draft and opens it.
 *
 * Until the template is published, /compare/ keeps redirecting to the homepage
 * (see iflynepal_compare_archive_redirect()). Once it is published, /compare/
 * shows the template instead.
 *
 * Nothing here runs unless Elementor Pro is active.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key that marks the Elementor template that draws the Compare archive.
 *
 * @since 1.0.0
 */
const IFLYNEPAL_COMPARE_ARCHIVE_META = '_iflynepal_compare_archive_template';

/**
 * Capability needed to edit the Compare archive.
 *
 * Pages' capability, because that is what the Compare type itself is managed by
 * (see compare-cpt.php) and "can edit others' pages" is the right bar for a
 * public archive.
 *
 * @since 1.0.0
 *
 * @return string
 */
function iflynepal_compare_archive_capability() {
	return 'edit_others_pages';
}

/**
 * Whether Elementor and Elementor Pro's Theme Builder are available.
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_compare_archive_ready() {
	return did_action( 'elementor/loaded' )
		&& class_exists( '\ElementorPro\Plugin' )
		&& class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' );
}

/**
 * The Elementor template that draws the Compare archive, if one was made here.
 *
 * @since 1.0.0
 *
 * @return int Template ID, 0 when there is none.
 */
function iflynepal_compare_archive_find_template() {
	$ids = get_posts(
		array(
			'post_type'              => 'elementor_library',
			'post_status'            => 'any',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'meta_key'               => IFLYNEPAL_COMPARE_ARCHIVE_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Run only when the admin link is clicked or the menu drawn, and looks for one template.
			'meta_value'             => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- As above.
		)
	);

	return $ids ? (int) $ids[0] : 0;
}

/**
 * Adds "Edit Archive via Elementor" under Compare in the admin menu.
 *
 * The item is a link to the admin-post handler below, with a nonce, rather than
 * a screen of its own: the click finds or creates the template and goes
 * straight into the editor.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_compare_archive_menu() {
	global $submenu;

	if ( ! current_user_can( iflynepal_compare_archive_capability() ) || ! iflynepal_compare_archive_ready() ) {
		return;
	}

	$url = add_query_arg(
		array(
			'action'   => 'iflynepal_compare_archive',
			'_wpnonce' => wp_create_nonce( 'iflynepal_compare_archive' ),
		),
		admin_url( 'admin-post.php' )
	);

	// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Appending a plain link to a menu has no API: add_submenu_page() wants a screen slug, not a URL.
	$submenu[ 'edit.php?post_type=' . IFLYNEPAL_COMPARE_POST_TYPE ][] = array(
		__( 'Edit Archive via Elementor', 'iflynepal' ),
		iflynepal_compare_archive_capability(),
		$url,
	);
}
add_action( 'admin_menu', 'iflynepal_compare_archive_menu', 99 );

/**
 * Opens the Compare archive's template in Elementor, creating it first if needed.
 *
 * Runs on a link, so it is guarded: the capability, a nonce, and the lookup
 * before the creation, which makes the request safe to repeat.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_compare_archive_handle_edit() {
	if ( ! current_user_can( iflynepal_compare_archive_capability() ) ) {
		wp_die( esc_html__( 'You are not allowed to edit this template.', 'iflynepal' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'iflynepal_compare_archive' );

	if ( ! iflynepal_compare_archive_ready() ) {
		wp_die( esc_html__( 'Elementor Pro is needed to edit this archive.', 'iflynepal' ), '', array( 'response' => 409 ) );
	}

	$template_id = iflynepal_compare_archive_find_template();

	if ( ! $template_id ) {
		$template_id = iflynepal_compare_archive_create_template();
	}

	if ( is_wp_error( $template_id ) ) {
		wp_die( esc_html( $template_id->get_error_message() ), '', array( 'response' => 500 ) );
	}

	$document = \Elementor\Plugin::$instance->documents->get( $template_id );

	if ( ! $document ) {
		wp_die( esc_html__( 'The template could not be opened.', 'iflynepal' ), '', array( 'response' => 500 ) );
	}

	wp_safe_redirect( $document->get_edit_url() );
	exit;
}
add_action( 'admin_post_iflynepal_compare_archive', 'iflynepal_compare_archive_handle_edit' );

/**
 * Creates the Compare archive's Elementor template: an empty draft, tied to the
 * archive by condition and previewing it in the editor.
 *
 * Empty on purpose. The archive has no fixed design, so the client starts from a
 * blank canvas and builds it, listing entries with a Loop Grid or Posts widget.
 *
 * @since 1.0.0
 *
 * @return int|WP_Error Template ID.
 */
function iflynepal_compare_archive_create_template() {
	// Two clicks at once must not make two templates.
	$lock = 'iflynepal_compare_archive_lock';

	if ( ! add_option( $lock, time(), '', false ) ) {
		if ( (int) get_option( $lock ) < time() - MINUTE_IN_SECONDS ) {
			delete_option( $lock );
		}

		$existing = iflynepal_compare_archive_find_template();

		return $existing ? $existing : new WP_Error( 'iflynepal_compare_archive_busy', __( 'The template is being created. Try again in a moment.', 'iflynepal' ) );
	}

	$document = \Elementor\Plugin::$instance->documents->create(
		'archive',
		array(
			'post_title'  => __( 'Compare archive', 'iflynepal' ),
			'post_status' => 'draft',
		),
		array( IFLYNEPAL_COMPARE_ARCHIVE_META => '1' )
	);

	if ( is_wp_error( $document ) || ! $document ) {
		delete_option( $lock );

		return is_wp_error( $document ) ? $document : new WP_Error( 'iflynepal_compare_archive_create', __( 'The template could not be created.', 'iflynepal' ) );
	}

	$document->save(
		array(
			'elements' => array(),
			'settings' => array( 'preview_type' => 'post_type_archive/' . IFLYNEPAL_COMPARE_POST_TYPE ),
		)
	);

	$template_id = $document->get_main_id();

	\ElementorPro\Modules\ThemeBuilder\Module::instance()->get_conditions_manager()->save_conditions(
		$template_id,
		array(
			array(
				'type'     => 'include',
				'name'     => 'archive',
				'sub_name' => IFLYNEPAL_COMPARE_POST_TYPE . '_archive',
			),
		)
	);

	delete_option( $lock );

	return $template_id;
}

/**
 * Keeps the template to the people who may use Elementor on the archive.
 *
 * Creating it needs iflynepal_compare_archive_capability(), but Elementor lets
 * anyone who can edit posts open a template once it exists, and this one is a
 * public archive. So editing or deleting it needs the same capability.
 *
 * @since 1.0.0
 *
 * @param string[] $caps    Primitive capabilities required.
 * @param string   $cap     Capability being checked.
 * @param int      $user_id User ID.
 * @param array    $args    Context; the first item is the post ID for post capabilities.
 * @return string[]
 */
function iflynepal_compare_archive_restrict_caps( $caps, $cap, $user_id, $args ) {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post' ), true ) || empty( $args[0] ) ) {
		return $caps;
	}

	if ( '1' !== (string) get_post_meta( (int) $args[0], IFLYNEPAL_COMPARE_ARCHIVE_META, true ) ) {
		return $caps;
	}

	if ( ! user_can( $user_id, iflynepal_compare_archive_capability() ) ) {
		$caps[] = 'do_not_allow';
	}

	return $caps;
}
add_filter( 'map_meta_cap', 'iflynepal_compare_archive_restrict_caps', 10, 4 );

/**
 * Opens a <main> landmark around the Elementor-built Compare archive.
 *
 * Elementor's archive output has no such element, and the page would lose its
 * main landmark. Only the Compare archive is touched.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_compare_archive_open_main() {
	if ( is_post_type_archive( IFLYNEPAL_COMPARE_POST_TYPE ) ) {
		echo '<main id="main" class="site-main ifn-compare-archive">';
	}
}
add_action( 'elementor/theme/before_do_archive', 'iflynepal_compare_archive_open_main' );

/**
 * Closes the <main> landmark opened by iflynepal_compare_archive_open_main().
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_compare_archive_close_main() {
	if ( is_post_type_archive( IFLYNEPAL_COMPARE_POST_TYPE ) ) {
		echo '</main>';
	}
}
add_action( 'elementor/theme/after_do_archive', 'iflynepal_compare_archive_close_main' );
