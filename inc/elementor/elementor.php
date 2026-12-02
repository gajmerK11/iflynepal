<?php
/**
 * Elementor integration.
 *
 * Lets a fixed page template open in Elementor without losing what it already
 * shows. Each of the template's fixed sections becomes its own Elementor
 * widget (About › Hero, Home › Explore …) that renders the same template part,
 * so its content keeps coming from the Customizer. Around those, the client
 * can drop any Elementor widget, and drag a removed section back from the
 * panel.
 *
 * A template opts in by being listed in iflynepal_elementor_templates() and by
 * calling iflynepal_elementor_renders_page() to choose between Elementor
 * content and its own fixed parts.
 *
 * Loaded only when Elementor is active.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page templates whose fixed sections are available as Elementor widgets.
 *
 * Keyed by template file. Each entry carries a short key (used in widget and
 * category names), a label (the panel category title), the Customizer panel
 * or section its content lives in, and its sections in the order the template
 * prints them.
 *
 * Each section is keyed by a slug that becomes the end of its widget name
 * (about + hero = iflynepal-about-hero). Those names are stored in each page's
 * Elementor data, so a slug must never change once a page uses it. A section
 * carries its template part, optional template-part $args, its widget title,
 * an Elementor icon, and where its "edit" link points: a Customizer control
 * ('focus'), else a Customizer section ('section'), else the template's own
 * panel or section.
 *
 * Adding a template or a section here is all it takes to get its widgets; the
 * template file only has to call iflynepal_elementor_renders_page().
 *
 * @return array<string, array{key: string, label: string, customizer: array{type: string, id: string}, parts: array<string, array{part: string, args?: array, label: string, icon: string, focus?: string, section?: string}>}>
 */
function iflynepal_elementor_templates() {
	return array(
		'front-page.php'                => array(
			'key'        => 'home',
			'label'      => __( 'Home', 'iflynepal' ),
			'customizer' => array(
				'type' => 'panel',
				'id'   => 'iflynepal_homepage',
			),
			'parts'      => array(
				'hero'              => array(
					'part'  => 'template-parts/home/hero-section',
					'label' => __( 'Hero', 'iflynepal' ),
					'icon'  => 'eicon-header',
					'focus' => 'iflynepal_hero_title',
				),
				'trusted-partner'   => array(
					'part'  => 'template-parts/home/trusted-partner-section',
					'label' => __( 'Trusted Partner', 'iflynepal' ),
					'icon'  => 'eicon-check-circle',
					'focus' => 'iflynepal_partner_title',
				),
				'explore'           => array(
					'part'  => 'template-parts/home/explore-section',
					'label' => __( 'Explore', 'iflynepal' ),
					'icon'  => 'eicon-gallery-grid',
					'focus' => 'iflynepal_explore_title',
				),
				'upcoming-journeys' => array(
					'part'  => 'template-parts/home/upcoming-journeys-section',
					'label' => __( 'Upcoming Journeys', 'iflynepal' ),
					'icon'  => 'eicon-calendar',
					'focus' => 'iflynepal_upcoming_heading',
				),
				'reasons'           => array(
					'part'  => 'template-parts/home/reasons-section',
					'label' => __( 'A Few Good Reasons', 'iflynepal' ),
					'icon'  => 'eicon-bullet-list',
					'focus' => 'iflynepal_reasons_heading',
				),
				'trust'             => array(
					'part'  => 'template-parts/home/trust-section',
					'label' => __( 'Why Trust iFly Nepal', 'iflynepal' ),
					'icon'  => 'eicon-star',
					'focus' => 'iflynepal_trust_title',
				),
				'people'            => array(
					'part'  => 'template-parts/home/people-section',
					'label' => __( 'People Behind the Journey', 'iflynepal' ),
					'icon'  => 'eicon-person',
					'focus' => 'iflynepal_people_title',
				),
				// The reviews are Testimonial posts; only the review-site links are in the Customizer.
				'testimonials'      => array(
					'part'    => 'template-parts/sections/testimonials',
					'label'   => __( 'Testimonials', 'iflynepal' ),
					'icon'    => 'eicon-testimonial',
					'section' => 'iflynepal_footer_reviews',
				),
				'guides'            => array(
					'part'    => 'template-parts/home/guides-section',
					'label'   => __( 'FAQ / Travel Guide', 'iflynepal' ),
					'icon'    => 'eicon-help-o',
					'section' => 'iflynepal_faq',
				),
				'cta'               => array(
					'part'  => 'template-parts/home/cta-section',
					'label' => __( 'Closing call to action', 'iflynepal' ),
					'icon'  => 'eicon-call-to-action',
					'focus' => 'iflynepal_cta_title',
				),
			),
		),
		'page-about.php'                => array(
			'key'        => 'about',
			'label'      => __( 'About', 'iflynepal' ),
			'customizer' => array(
				'type' => 'section',
				'id'   => 'iflynepal_about_company',
			),
			'parts'      => array(
				'hero'      => array(
					'part'  => 'template-parts/about/hero-section',
					'label' => __( 'Hero', 'iflynepal' ),
					'icon'  => 'eicon-header',
					'focus' => 'iflynepal_about_hero_heading',
				),
				'overview'  => array(
					'part'  => 'template-parts/about/overview-section',
					'label' => __( 'Overview', 'iflynepal' ),
					'icon'  => 'eicon-info-box',
					'focus' => 'iflynepal_about_overview_heading',
				),
				'vision'    => array(
					'part'  => 'template-parts/about/vision-section',
					'label' => __( 'Vision', 'iflynepal' ),
					'icon'  => 'eicon-eye',
					'focus' => 'iflynepal_about_vision_heading',
				),
				'offer'     => array(
					'part'  => 'template-parts/about/offer-section',
					'label' => __( 'What we offer', 'iflynepal' ),
					'icon'  => 'eicon-bullet-list',
					'focus' => 'iflynepal_about_offer_heading',
				),
				'executive' => array(
					'part'  => 'template-parts/team/executive-section',
					'label' => __( 'Executive team', 'iflynepal' ),
					'icon'  => 'eicon-person',
					'focus' => 'iflynepal_team_executive_heading',
				),
				'cta'       => array(
					'part'  => 'template-parts/about/cta-section',
					'label' => __( 'Closing call to action', 'iflynepal' ),
					'icon'  => 'eicon-call-to-action',
					'focus' => 'iflynepal_about_cta_heading',
				),
			),
		),
		'page-about-country.php'        => array(
			'key'        => 'nepal',
			'label'      => __( 'About Nepal', 'iflynepal' ),
			'customizer' => array(
				'type' => 'section',
				'id'   => 'iflynepal_about_country',
			),
			'parts'      => array_merge(
				array(
					'hero'  => array(
						'part'  => 'template-parts/about-country/hero-section',
						'label' => __( 'Hero', 'iflynepal' ),
						'icon'  => 'eicon-header',
						'focus' => 'iflynepal_country_hero_heading',
					),
					'index' => array(
						'part'  => 'template-parts/about-country/index-bar',
						'label' => __( 'Chapter index', 'iflynepal' ),
						'icon'  => 'eicon-anchor',
					),
				),
				iflynepal_elementor_country_chapter_parts()
			),
		),
		'page-contact-us.php'           => array(
			'key'        => 'contact',
			'label'      => __( 'Contact Us', 'iflynepal' ),
			'customizer' => array(
				'type' => 'panel',
				'id'   => 'iflynepal_contact',
			),
			'parts'      => array(
				'hero'    => array(
					'part'  => 'template-parts/contact/hero-section',
					'label' => __( 'Hero & head office', 'iflynepal' ),
					'icon'  => 'eicon-header',
					'focus' => 'iflynepal_contact_hero_title',
				),
				'enquiry' => array(
					'part'  => 'template-parts/contact/enquiry-section',
					'label' => __( 'Enquiry form & map', 'iflynepal' ),
					'icon'  => 'eicon-form-horizontal',
					'focus' => 'iflynepal_contact_enquiry_title',
				),
			),
		),
		'page-csr.php'                  => array(
			'key'        => 'csr',
			'label'      => __( 'CSR', 'iflynepal' ),
			'customizer' => array(
				'type' => 'section',
				'id'   => 'iflynepal_csr',
			),
			'parts'      => array(
				'hero'           => array(
					'part'  => 'template-parts/csr/hero-section',
					'label' => __( 'Hero', 'iflynepal' ),
					'icon'  => 'eicon-header',
					'focus' => 'iflynepal_csr_hero_heading',
				),
				'commitment'     => array(
					'part'  => 'template-parts/csr/commitment-section',
					'label' => __( 'Commitment', 'iflynepal' ),
					'icon'  => 'eicon-info-box',
					'focus' => 'iflynepal_csr_commitment_heading',
				),
				'pledge'         => array(
					'part'  => 'template-parts/csr/pledge-section',
					'label' => __( 'Pledge band', 'iflynepal' ),
					'icon'  => 'eicon-blockquote',
					'focus' => 'iflynepal_csr_pledge_heading',
				),
				'pillars'        => array(
					'part'  => 'template-parts/csr/pillars-section',
					'label' => __( 'Sustainability pillars', 'iflynepal' ),
					'icon'  => 'eicon-column',
					'focus' => 'iflynepal_csr_pillars_heading',
				),
				'community'      => array(
					'part'  => 'template-parts/csr/community-section',
					'label' => __( 'Community projects', 'iflynepal' ),
					'icon'  => 'eicon-person',
					'focus' => 'iflynepal_csr_community_heading',
				),
				'empowerment'    => array(
					'part'  => 'template-parts/csr/empowerment-section',
					'label' => __( 'How tourism empowers', 'iflynepal' ),
					'icon'  => 'eicon-bullet-list',
					'focus' => 'iflynepal_csr_tourism_heading',
				),
				'accountability' => array(
					'part'  => 'template-parts/csr/accountability-section',
					'label' => __( 'Accountability', 'iflynepal' ),
					'icon'  => 'eicon-check-circle',
					'focus' => 'iflynepal_csr_accountability_heading',
				),
				'close'          => array(
					'part'  => 'template-parts/csr/close-section',
					'label' => __( 'Closing invitation', 'iflynepal' ),
					'icon'  => 'eicon-call-to-action',
					'focus' => 'iflynepal_csr_close_heading',
				),
			),
		),
		'page-visa-services.php'        => array(
			'key'        => 'visa',
			'label'      => __( 'Visa Services', 'iflynepal' ),
			'customizer' => array(
				'type' => 'section',
				'id'   => 'iflynepal_visa',
			),
			'parts'      => array(
				'hero'         => array(
					'part'  => 'template-parts/visa/hero-section',
					'label' => __( 'Hero', 'iflynepal' ),
					'icon'  => 'eicon-header',
					'focus' => 'iflynepal_visa_hero_heading',
				),
				'services'     => array(
					'part'  => 'template-parts/visa/services-section',
					'label' => __( 'What we handle', 'iflynepal' ),
					'icon'  => 'eicon-info-box',
					'focus' => 'iflynepal_visa_services_heading',
				),
				'types'        => array(
					'part'  => 'template-parts/visa/types-section',
					'label' => __( 'Visa categories', 'iflynepal' ),
					'icon'  => 'eicon-bullet-list',
					'focus' => 'iflynepal_visa_types_heading',
				),
				'destinations' => array(
					'part'  => 'template-parts/visa/destinations-section',
					'label' => __( 'Destinations', 'iflynepal' ),
					'icon'  => 'eicon-globe',
					'focus' => 'iflynepal_visa_destinations_heading',
				),
				'process'      => array(
					'part'  => 'template-parts/visa/process-section',
					'label' => __( 'Process', 'iflynepal' ),
					'icon'  => 'eicon-number-field',
					'focus' => 'iflynepal_visa_process_heading',
				),
				'packages'     => array(
					'part'  => 'template-parts/visa/packages-section',
					'label' => __( 'Packages', 'iflynepal' ),
					'icon'  => 'eicon-price-table',
					'focus' => 'iflynepal_visa_packages_heading',
				),
				'notice'       => array(
					'part'  => 'template-parts/visa/notice-section',
					'label' => __( 'Fee notice', 'iflynepal' ),
					'icon'  => 'eicon-alert',
					'focus' => 'iflynepal_visa_notice_heading',
				),
				'cta'          => array(
					'part'  => 'template-parts/visa/cta-section',
					'label' => __( 'Closing call to action', 'iflynepal' ),
					'icon'  => 'eicon-call-to-action',
					'focus' => 'iflynepal_visa_cta_heading',
				),
			),
		),
		'page-terms-and-conditions.php' => array(
			'key'        => 'terms',
			'label'      => __( 'Terms & Conditions', 'iflynepal' ),
			'customizer' => array(
				'type' => 'panel',
				'id'   => 'iflynepal_terms',
			),
			'parts'      => array(
				'hero'    => array(
					'part'    => 'template-parts/terms/hero-section',
					'label'   => __( 'Hero', 'iflynepal' ),
					'icon'    => 'eicon-header',
					'section' => 'iflynepal_terms_hero',
				),
				'clauses' => array(
					'part'    => 'template-parts/terms/clauses-section',
					'label'   => __( 'Terms', 'iflynepal' ),
					'icon'    => 'eicon-document-file',
					'section' => 'iflynepal_terms_legal_heading',
				),
				'contact' => array(
					'part'    => 'template-parts/terms/contact-section',
					'label'   => __( 'Questions before you book', 'iflynepal' ),
					'icon'    => 'eicon-call-to-action',
					'section' => 'iflynepal_terms_cta',
				),
			),
		),
		'page-cookie-policy.php'        => array(
			'key'        => 'cookie',
			'label'      => __( 'Cookie Policy', 'iflynepal' ),
			'customizer' => array(
				'type' => 'panel',
				'id'   => 'iflynepal_cookie',
			),
			'parts'      => array(
				'hero'    => array(
					'part'    => 'template-parts/cookie/hero-section',
					'label'   => __( 'Hero', 'iflynepal' ),
					'icon'    => 'eicon-header',
					'section' => 'iflynepal_cookie_hero',
				),
				'types'   => array(
					'part'    => 'template-parts/cookie/types-section',
					'label'   => __( 'Cookie types', 'iflynepal' ),
					'icon'    => 'eicon-gallery-grid',
					'section' => 'iflynepal_cookie_legal_extra',
				),
				'clauses' => array(
					'part'    => 'template-parts/cookie/clauses-section',
					'label'   => __( 'Policy', 'iflynepal' ),
					'icon'    => 'eicon-document-file',
					'section' => 'iflynepal_cookie_legal_heading',
				),
			),
		),
		'page-privacy-policy.php'       => array(
			'key'        => 'privacy',
			'label'      => __( 'Privacy Policy', 'iflynepal' ),
			'customizer' => array(
				'type' => 'panel',
				'id'   => 'iflynepal_privacy',
			),
			'parts'      => array(
				'hero'    => array(
					'part'    => 'template-parts/privacy/hero-section',
					'label'   => __( 'Hero', 'iflynepal' ),
					'icon'    => 'eicon-header',
					'section' => 'iflynepal_privacy_hero',
				),
				'clauses' => array(
					'part'    => 'template-parts/privacy/clauses-section',
					'label'   => __( 'Policy', 'iflynepal' ),
					'icon'    => 'eicon-document-file',
					'section' => 'iflynepal_privacy_legal_heading',
				),
			),
		),
		'page-sustainable-policy.php'   => array(
			'key'        => 'sustainability',
			'label'      => __( 'Sustainability Policy', 'iflynepal' ),
			'customizer' => array(
				'type' => 'panel',
				'id'   => 'iflynepal_sustainability',
			),
			'parts'      => array(
				'hero'    => array(
					'part'    => 'template-parts/sustainability/hero-section',
					'label'   => __( 'Hero', 'iflynepal' ),
					'icon'    => 'eicon-header',
					'section' => 'iflynepal_sustainability_hero',
				),
				'pledge'  => array(
					'part'    => 'template-parts/sustainability/pledge-section',
					'label'   => __( 'Our commitment', 'iflynepal' ),
					'icon'    => 'eicon-check-circle',
					'section' => 'iflynepal_sustainability_legal_extra',
				),
				'clauses' => array(
					'part'    => 'template-parts/sustainability/clauses-section',
					'label'   => __( 'Policy', 'iflynepal' ),
					'icon'    => 'eicon-document-file',
					'section' => 'iflynepal_sustainability_legal_heading',
				),
			),
		),
		'page-authors.php'              => array(
			'key'        => 'authors',
			'label'      => __( 'Authors', 'iflynepal' ),
			'customizer' => array(
				'type' => 'panel',
				'id'   => 'iflynepal_authors',
			),
			'parts'      => array(
				'hero' => array(
					'part'    => 'template-parts/authors/hero-section',
					'label'   => __( 'Hero', 'iflynepal' ),
					'icon'    => 'eicon-header',
					'section' => 'iflynepal_authors_hero',
				),
				'list' => array(
					'part'    => 'template-parts/authors/list-section',
					'label'   => __( 'Authors grid', 'iflynepal' ),
					'icon'    => 'eicon-gallery-grid',
					'section' => 'iflynepal_authors_list',
				),
			),
		),
	);
}

/**
 * The About Nepal chapters as registry sections, one per chapter.
 *
 * The template prints one shared part per chapter and tells it which chapter
 * through its $args, so each chapter widget passes its own slug. The first
 * chapter also gets the class that clears the index bar above it.
 *
 * @return array<string, array> Sections keyed by chapter slug.
 */
function iflynepal_elementor_country_chapter_parts() {
	$parts = array();
	$first = true;

	foreach ( iflynepal_country_chapters() as $slug => $chapter ) {
		$parts[ $slug ] = array(
			'part'  => 'template-parts/about-country/chapter',
			'args'  => array(
				'slug'  => $slug,
				'first' => $first,
			),
			'label' => $chapter['label'],
			'icon'  => 'eicon-document-file',
			'focus' => 'iflynepal_country_' . $slug . '_heading',
		);

		$first = false;
	}

	return $parts;
}

/**
 * Every template section as a flat list, one entry per widget.
 *
 * @return array<string, array{name: string, slug: string, part: string, args: array, label: string, icon: string, focus: string, section: string, template_file: string, template: array}> Keyed by widget name.
 */
function iflynepal_elementor_sections() {
	$sections = array();

	foreach ( iflynepal_elementor_templates() as $file => $template ) {
		foreach ( $template['parts'] as $slug => $info ) {
			$name = iflynepal_elementor_section_widget_name( $template, $slug );

			$sections[ $name ] = array(
				'name'          => $name,
				'slug'          => $slug,
				'part'          => $info['part'],
				'args'          => isset( $info['args'] ) ? $info['args'] : array(),
				'label'         => $info['label'],
				'icon'          => $info['icon'],
				'focus'         => isset( $info['focus'] ) ? $info['focus'] : '',
				'section'       => isset( $info['section'] ) ? $info['section'] : '',
				'template_file' => $file,
				'template'      => $template,
			);
		}
	}

	return $sections;
}

/**
 * Widget name for a template section, e.g. iflynepal-about-hero.
 *
 * Stored in each page's Elementor data, so it must never change once a page
 * uses it.
 *
 * @param array  $template Entry from iflynepal_elementor_templates().
 * @param string $slug     Section slug, a key of the entry's parts.
 * @return string
 */
function iflynepal_elementor_section_widget_name( $template, $slug ) {
	return 'iflynepal-' . $template['key'] . '-' . $slug;
}

/**
 * Panel category name for a template, e.g. iflynepal-about.
 *
 * @param array $template Entry from iflynepal_elementor_templates().
 * @return string
 */
function iflynepal_elementor_category_name( $template ) {
	return 'iflynepal-' . $template['key'];
}

/**
 * Customizer link for a section: its control, else its Customizer section,
 * else the template's own panel or section.
 *
 * @param array $section Entry from iflynepal_elementor_sections().
 * @return string
 */
function iflynepal_elementor_customizer_url( $section ) {
	if ( $section['focus'] ) {
		$focus = array( 'autofocus[control]' => $section['focus'] );
	} elseif ( $section['section'] ) {
		$focus = array( 'autofocus[section]' => $section['section'] );
	} else {
		$customizer = $section['template']['customizer'];
		$focus      = array( 'autofocus[' . $customizer['type'] . ']' => $customizer['id'] );
	}

	return add_query_arg( $focus, admin_url( 'customize.php' ) );
}

/**
 * Template file a page is shown with, among the listed ones.
 *
 * Follows what WordPress itself would pick: front-page.php for the static
 * front page, then the template assigned under Page Attributes, then
 * page-{slug}.php for a page whose slug matches a template.
 *
 * @param int $post_id Page ID.
 * @return string Template file, or '' when the page uses none of the listed ones.
 */
function iflynepal_elementor_page_template( $post_id ) {
	$post_id   = (int) $post_id;
	$templates = iflynepal_elementor_templates();

	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return '';
	}

	if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $post_id ) {
		return 'front-page.php';
	}

	$assigned = (string) get_page_template_slug( $post_id );

	if ( '' !== $assigned ) {
		return isset( $templates[ $assigned ] ) ? $assigned : '';
	}

	$by_slug = 'page-' . get_post_field( 'post_name', $post_id ) . '.php';

	return isset( $templates[ $by_slug ] ) ? $by_slug : '';
}

/**
 * Template file of the page open in the Elementor editor.
 *
 * Empty outside the editor, or when the page uses none of the listed
 * templates.
 *
 * @return string
 */
function iflynepal_elementor_editor_template() {
	$plugin  = \Elementor\Plugin::$instance;
	$post_id = $plugin->editor ? (int) $plugin->editor->get_post_id() : 0;

	if ( ! $post_id ) {
		$document = $plugin->documents->get_current();
		$post_id  = $document ? (int) $document->get_main_id() : 0;
	}

	return iflynepal_elementor_page_template( $post_id );
}

/**
 * Whether a template part is one of the listed sections.
 *
 * @param string $part Template part slug.
 * @return bool
 */
function iflynepal_elementor_is_section_part( $part ) {
	return in_array( $part, wp_list_pluck( iflynepal_elementor_sections(), 'part' ), true );
}

/**
 * Whether the current page should print its Elementor content instead of the
 * template's fixed parts.
 *
 * True once the page has been opened in Elementor, and inside the editor's
 * preview so the editor has a content area to work on.
 *
 * @param int $post_id Optional. Page ID. Defaults to the current page.
 * @return bool
 */
function iflynepal_elementor_renders_page( $post_id = 0 ) {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return false;
	}

	$post_id = $post_id ? $post_id : get_queried_object_id();
	$plugin  = \Elementor\Plugin::$instance;

	if ( ! $post_id ) {
		return false;
	}

	if ( $plugin->preview->is_preview_mode( $post_id ) ) {
		return true;
	}

	$document = $plugin->documents->get( $post_id );

	// Built with Elementor AND saved with content: a page that only carries the
	// edit-mode flag (opened once, never saved) keeps drawing its fixed sections.
	return $document && $document->is_built_with_elementor() && iflynepal_elementor_has_saved_layout( $post_id );
}

/**
 * Whether a page has Elementor content stored of its own.
 *
 * The pre-filled starting layout (see iflynepal_elementor_seed_layout()) is only
 * ever handed out while someone is editing, so on the live site this reads what
 * was really saved.
 *
 * @param int $post_id Page ID.
 * @return bool
 */
function iflynepal_elementor_has_saved_layout( $post_id ) {
	$stored = get_post_meta( (int) $post_id, '_elementor_data', true );

	return ! empty( is_string( $stored ) ? json_decode( $stored, true ) : $stored );
}

/**
 * Whether the current request is someone using the Elementor editor on a post.
 *
 * The editor itself, its preview frame, or its AJAX calls, by a user who may
 * edit that post. Nothing a visitor does counts.
 *
 * @param int $post_id Post ID (a revision is fine).
 * @return bool
 */
function iflynepal_elementor_is_editing( $post_id ) {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_post', (int) $post_id ) ) {
		return false;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- only reads which Elementor screen is asked for; the editor does its own checks.
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';

	return 'elementor' === $action
		|| isset( $_GET['elementor-preview'] )
		|| ( wp_doing_ajax() && 'elementor_ajax' === $action );
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
}

/**
 * Whether the current front-end request is one where the theme's Elementor
 * support is in use: a page on one of the listed templates drawn through
 * Elementor, or any other part of the site that says so (the booking plugin's
 * archives and packages).
 *
 * Everything the theme changes about styles for Elementor is limited to these
 * requests, so a page built in Elementor for another purpose is left as it was.
 *
 * @return bool
 */
function iflynepal_elementor_is_our_request() {
	$ours = false;

	if ( is_singular( 'page' ) ) {
		$page_id = get_queried_object_id();
		$ours    = '' !== iflynepal_elementor_page_template( $page_id ) && iflynepal_elementor_renders_page( $page_id );
	}

	/**
	 * Whether this request is one the theme's Elementor support covers.
	 *
	 * @param bool $ours True for a listed page template drawn through Elementor.
	 */
	return (bool) apply_filters( 'iflynepal_elementor_is_our_request', $ours );
}

/**
 * Registers one panel category per template ("Home", "About" …), plus the
 * legacy "iFly Nepal" category the hidden Theme Section widget still belongs
 * to.
 *
 * A template's sections are offered only on pages using that template (see
 * IFly_Nepal_Section_Widget::show_in_panel()), so the edited page shows just
 * its own template's category, expanded; the others have no visible widgets
 * and Elementor hides empty categories.
 *
 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
 * @return void
 */
function iflynepal_elementor_register_category( $elements_manager ) {
	foreach ( iflynepal_elementor_templates() as $template ) {
		$elements_manager->add_category(
			iflynepal_elementor_category_name( $template ),
			array(
				'title'  => $template['label'],
				'icon'   => 'eicon-folder',
				'active' => true,
			)
		);
	}

	$elements_manager->add_category(
		'iflynepal',
		array(
			'title' => __( 'iFly Nepal', 'iflynepal' ),
			'icon'  => 'eicon-folder',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'iflynepal_elementor_register_category' );

/**
 * Registers the theme's widgets.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_elementor_register_widgets( $widgets_manager ) {
	require_once IFLYNEPAL_DIR . '/inc/elementor/class-ifly-nepal-theme-section-widget.php';
	require_once IFLYNEPAL_DIR . '/inc/elementor/class-ifly-nepal-section-widget.php';

	// Legacy single picker widget: hidden from the panel, kept so pages that
	// already use it keep rendering.
	$widgets_manager->register( new IFly_Nepal_Theme_Section_Widget() );

	foreach ( iflynepal_elementor_sections() as $section ) {
		$widgets_manager->register( new IFly_Nepal_Section_Widget( array(), array( 'section' => $section ) ) );
	}
}
add_action( 'elementor/widgets/register', 'iflynepal_elementor_register_widgets' );

/**
 * Pre-fills a page's Elementor layout the first time it is opened.
 *
 * A page on a listed template has no Elementor data until it is first saved in
 * Elementor. Without this, opening it would show an empty canvas and saving
 * would replace the fixed sections with nothing. Instead, it starts with one
 * section widget per fixed part, in template order. The real meta takes over
 * from the first save.
 *
 * @param mixed  $value     Value short-circuiting get_metadata(), null by default.
 * @param int    $object_id Post ID.
 * @param string $meta_key  Meta key.
 * @return mixed
 */
function iflynepal_elementor_seed_layout( $value, $object_id, $meta_key ) {
	if ( '_elementor_data' !== $meta_key || null !== $value ) {
		return $value;
	}

	// The editor opens a page's autosave instead of the page when the autosave
	// is newer, so an empty autosave is seeded from its page's template.
	$page_id = wp_is_post_revision( $object_id );
	$page_id = $page_id ? $page_id : (int) $object_id;

	// Only while someone is editing: visitors and the live page see what was saved.
	if ( ! iflynepal_elementor_is_editing( $page_id ) ) {
		return $value;
	}

	$template = iflynepal_elementor_page_template( $page_id );

	if ( '' === $template ) {
		return $value;
	}

	remove_filter( 'get_post_metadata', 'iflynepal_elementor_seed_layout', 10 );
	$stored   = get_post_meta( $object_id, '_elementor_data', true );
	$has_data = ! empty( is_string( $stored ) ? json_decode( $stored, true ) : $stored );
	add_filter( 'get_post_metadata', 'iflynepal_elementor_seed_layout', 10, 3 );

	if ( $has_data ) {
		return $value;
	}

	$templates      = iflynepal_elementor_templates();
	$use_containers = \Elementor\Plugin::$instance->experiments->is_feature_active( 'container' );
	$zero_spacing   = array(
		'unit'     => 'px',
		'top'      => '0',
		'right'    => '0',
		'bottom'   => '0',
		'left'     => '0',
		'isLinked' => true,
	);
	$layout         = array();

	foreach ( $templates[ $template ]['parts'] as $slug => $info ) {
		$label  = $info['label'];
		$id     = substr( md5( $object_id . $slug ), 0, 7 );
		$widget = array(
			'id'         => substr( md5( $object_id . $slug . 'widget' ), 0, 7 ),
			'elType'     => 'widget',
			'widgetType' => iflynepal_elementor_section_widget_name( $templates[ $template ], $slug ),
			'settings'   => array(),
			'elements'   => array(),
		);

		if ( $use_containers ) {
			$layout[] = array(
				'id'       => $id,
				'elType'   => 'container',
				'isInner'  => false,
				'settings' => array(
					'_title'        => $label,
					'content_width' => 'full',
					'padding'       => $zero_spacing,
				),
				'elements' => array( $widget ),
			);
			continue;
		}

		$layout[] = array(
			'id'       => $id,
			'elType'   => 'section',
			'isInner'  => false,
			'settings' => array(
				'_title' => $label,
				'layout' => 'full_width',
				'gap'    => 'no',
			),
			'elements' => array(
				array(
					'id'       => substr( md5( $object_id . $slug . 'column' ), 0, 7 ),
					'elType'   => 'column',
					'isInner'  => false,
					'settings' => array( '_column_size' => 100 ),
					'elements' => array( $widget ),
				),
			),
		);
	}

	return array( wp_json_encode( $layout ) );
}
add_filter( 'get_post_metadata', 'iflynepal_elementor_seed_layout', 10, 3 );

/**
 * Prints the theme's stylesheets after Elementor's.
 *
 * Elementor ships a reset for every image inside its layouts (`.elementor img`:
 * height auto, no radius, no shadow) with the same weight as the theme's own
 * image rules, so whichever sheet prints last wins. Elementor's printed last,
 * and the theme's section images (cards, covers) lost their height and corners.
 * Moving the theme's sheets after Elementor's gives the theme the last word
 * again, and only where Elementor's stylesheet is on the page at all.
 *
 * @param string[] $handles Style handles in the order they will print.
 * @return string[]
 */
function iflynepal_elementor_style_order( $handles ) {
	if ( ! in_array( 'elementor-frontend', $handles, true ) || ! iflynepal_elementor_is_our_request() ) {
		return $handles;
	}

	$styles = wp_styles();
	$ours   = array();
	$rest   = array();
	$last   = -1;

	foreach ( $handles as $handle ) {
		if ( 0 === strpos( $handle, 'iflynepal-' ) ) {
			$ours[] = $handle;
			continue;
		}

		$rest[] = $handle;
		$src    = isset( $styles->registered[ $handle ] ) ? (string) $styles->registered[ $handle ]->src : '';

		if ( false !== strpos( $src, '/elementor' ) ) {
			$last = count( $rest ) - 1;
		}
	}

	array_splice( $rest, $last + 1, 0, $ours );

	return $rest;
}
add_filter( 'print_styles_array', 'iflynepal_elementor_style_order', 20 );

/**
 * Loads the theme's image rules for Elementor layouts, on pages where
 * Elementor's stylesheet is on the page at all.
 *
 * See bin/build-elementor-images.js for why they are needed.
 *
 * @return void
 */
function iflynepal_elementor_enqueue_image_rules() {
	if ( ! wp_style_is( 'elementor-frontend', 'enqueued' ) || ! iflynepal_elementor_is_our_request() ) {
		return;
	}

	wp_enqueue_style(
		'iflynepal-elementor-images',
		IFLYNEPAL_URI . '/assets/css/elementor-images.css',
		array( 'iflynepal-main' ),
		iflynepal_asset_version( 'assets/css/elementor-images.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'iflynepal_elementor_enqueue_image_rules', 99 );
