<?php
/**
 * Theme Section widget (legacy, hidden from the panel).
 *
 * Renders one of a page template's fixed sections inside Elementor. The section
 * itself is the theme's own template part, unchanged, so its content is still
 * edited in the Customizer; Elementor only decides where on the page it sits.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget wrapping a theme template part.
 */
class IFly_Nepal_Theme_Section_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-theme-section';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Theme Section', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-folder';
	}

	/**
	 * Hidden from the panel: replaced by one widget per section
	 * (IFly_Nepal_Section_Widget). Still registered so pages that already use
	 * it keep rendering and stay editable.
	 *
	 * @return bool
	 */
	public function show_in_panel() {
		return false;
	}

	/**
	 * Widget categories.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'iflynepal' );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'iflynepal', 'theme', 'section', 'about', 'customizer' );
	}

	/**
	 * Keeps Elementor's wrapper markup minimal; the template part is a full
	 * section on its own.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Section picker and the note pointing to the Customizer.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$options = array();

		// Parts that need $args (the About Nepal chapters) can't be picked here.
		foreach ( iflynepal_elementor_sections() as $section ) {
			if ( $section['args'] ) {
				continue;
			}

			/* translators: 1: page template name, 2: section name. */
			$options[ $section['part'] ] = sprintf( __( '%1$s: %2$s', 'iflynepal' ), $section['template']['label'], $section['label'] );
		}

		$this->start_controls_section(
			'section_part',
			array( 'label' => __( 'Theme Section', 'iflynepal' ) )
		);

		$this->add_control(
			'part',
			array(
				'label'   => __( 'Section', 'iflynepal' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => $options,
				'default' => (string) array_key_first( $options ),
			)
		);

		$this->add_control(
			'customizer_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => sprintf(
					/* translators: %s: link to the Customizer. */
					esc_html__( 'This section\'s text and images are edited in %s. Here you can only move, duplicate or remove it.', 'iflynepal' ),
					'<a href="' . esc_url( admin_url( 'customize.php' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Appearance › Customize', 'iflynepal' ) . '</a>'
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Prints the chosen template part.
	 *
	 * Only parts listed in iflynepal_elementor_templates() are allowed, so the
	 * stored setting can never point get_template_part() at another file.
	 *
	 * @return void
	 */
	protected function render() {
		$part = (string) $this->get_settings_for_display( 'part' );

		if ( ! iflynepal_elementor_is_section_part( $part ) ) {
			return;
		}

		get_template_part( $part );
	}
}
