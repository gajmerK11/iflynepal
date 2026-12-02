<?php
/**
 * Template Section widget.
 *
 * One Elementor widget per fixed section of a page template ("About › Hero",
 * "About › Overview" …), so a removed section is put back by dragging its own
 * tile from the panel, like any native widget.
 *
 * A single class serves every section. Each registration passes the section in
 * through Elementor's widget $args, the same way Elementor's own WordPress
 * widget wrapper serves every WP_Widget with one class. The section itself is
 * the theme's template part, unchanged, so its content is still edited in the
 * Customizer; Elementor only decides where on the page it sits.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget wrapping one theme template part.
 */
class IFly_Nepal_Section_Widget extends \Elementor\Widget_Base {

	/**
	 * The section this widget renders, from iflynepal_elementor_sections().
	 *
	 * Kept in a property of its own: Elementor only keeps $args as default args
	 * on the type instance, while every page instance is built with them again,
	 * and get_name() is needed by both before the parent constructor finishes.
	 *
	 * @var array{name: string, slug: string, part: string, args: array, label: string, icon: string, focus: string, section: string, template_file: string, template: array}
	 */
	private $section;

	/**
	 * Builds the widget for one section.
	 *
	 * @param array      $data Element data. Empty for the type instance.
	 * @param array|null $args Must carry 'section', an entry of iflynepal_elementor_sections().
	 * @throws \Exception When the section is missing; Elementor skips the element.
	 */
	public function __construct( $data = array(), $args = null ) {
		if ( empty( $args['section'] ) ) {
			throw new \Exception( 'IFly_Nepal_Section_Widget needs a section.' );
		}

		$this->section = $args['section'];

		parent::__construct( $data, $args );
	}

	/**
	 * Widget slug, e.g. iflynepal-about-hero.
	 *
	 * @return string
	 */
	public function get_name() {
		return $this->section['name'];
	}

	/**
	 * Widget title: the section's name.
	 *
	 * @return string
	 */
	public function get_title() {
		return $this->section['label'];
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return $this->section['icon'];
	}

	/**
	 * The template's own panel category, e.g. "About".
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( iflynepal_elementor_category_name( $this->section['template'] ) );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'iflynepal', $this->section['template']['label'], $this->section['label'] );
	}

	/**
	 * Shown in the panel only while editing a page on this section's own
	 * template, so a template's sections can be added back, moved and
	 * reordered on that template but never placed on another one.
	 *
	 * Hiding only affects the panel: a widget already in a page's layout still
	 * renders.
	 *
	 * @return bool
	 */
	public function show_in_panel() {
		return iflynepal_elementor_editor_template() === $this->section['template_file'];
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
	 * Only a note pointing to where the content is edited.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array( 'label' => $this->section['label'] )
		);

		$this->add_control(
			'customizer_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => sprintf(
					/* translators: %s: link to the Customizer. */
					esc_html__( 'This section\'s text and images are edited in %s. Here you can move, duplicate or remove it. Removed by mistake? Drag it back from the panel.', 'iflynepal' ),
					'<a href="' . esc_url( iflynepal_elementor_customizer_url( $this->section ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Appearance › Customize', 'iflynepal' ) . '</a>'
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Prints the section's template part.
	 *
	 * The part and its $args come from the theme's own registry, never from
	 * stored settings.
	 *
	 * @return void
	 */
	protected function render() {
		get_template_part( $this->section['part'], null, $this->section['args'] );
	}
}
