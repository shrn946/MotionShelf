<?php
/**
 * Elementor widget.
 *
 * @package ProductCarouselSlider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Product_Carousel_Slider_Widget extends \Elementor\Widget_Base {
	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'product_carousel_slider';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Product Carousel Slider', 'product-carousel-slider' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-slider-push';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Get style dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'pcs-product-carousel-slider' );
	}

	/**
	 * Get script dependencies.
	 *
	 * @return array
	 */
	public function get_script_depends() {
		return array( 'pcs-product-carousel-slider' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->register_source_controls();
		$this->register_carousel_controls();
		$this->register_style_controls();
	}

	/**
	 * Source controls.
	 *
	 * @return void
	 */
	private function register_source_controls() {
		$this->start_controls_section(
			'section_content_source',
			array(
				'label' => esc_html__( 'Slider Content Source', 'product-carousel-slider' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'content_source',
			array(
				'label'   => esc_html__( 'Source', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'manual',
				'options' => array(
					'manual'      => esc_html__( 'Manual Slides', 'product-carousel-slider' ),
					'woocommerce' => esc_html__( 'WooCommerce Products', 'product-carousel-slider' ),
				),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Product Image', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'subtitle',
			array(
				'label'       => esc_html__( 'Collection / Subtitle', 'product-carousel-slider' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Collection', 'product-carousel-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Product Title', 'product-carousel-slider' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Product Name', 'product-carousel-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'price',
			array(
				'label'       => esc_html__( 'Price Text', 'product-carousel-slider' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '$150.00',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'       => esc_html__( 'Button Text (Optional)', 'product-carousel-slider' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'button_link',
			array(
				'label'         => esc_html__( 'Button Link', 'product-carousel-slider' ),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => 'https://',
				'show_external' => true,
				'default'       => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$repeater->add_control(
			'card_bg_mode',
			array(
				'label'   => esc_html__( 'Card Background Type', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'gradient',
				'options' => array(
					'solid'    => esc_html__( 'Solid', 'product-carousel-slider' ),
					'gradient' => esc_html__( 'Gradient', 'product-carousel-slider' ),
				),
			)
		);

		$repeater->add_control(
			'card_bg_color_1',
			array(
				'label'   => esc_html__( 'Card Color 1', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#fbe5cc',
			)
		);

		$repeater->add_control(
			'card_bg_color_2',
			array(
				'label'     => esc_html__( 'Card Color 2', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#fdf3ea',
				'condition' => array(
					'card_bg_mode' => 'gradient',
				),
			)
		);

		$repeater->add_control(
			'scene_bg_mode',
			array(
				'label'   => esc_html__( 'Background Type', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'gradient',
				'options' => array(
					'solid'    => esc_html__( 'Solid', 'product-carousel-slider' ),
					'gradient' => esc_html__( 'Gradient', 'product-carousel-slider' ),
				),
			)
		);

		$repeater->add_control(
			'scene_bg_color_1',
			array(
				'label'   => esc_html__( 'Background Color 1', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#fcead6',
			)
		);

		$repeater->add_control(
			'scene_bg_color_2',
			array(
				'label'     => esc_html__( 'Background Color 2', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#fff4e8',
				'condition' => array(
					'scene_bg_mode' => 'gradient',
				),
			)
		);

		$this->add_control(
			'manual_slides',
			array(
				'label'       => esc_html__( 'Manual Slides', 'product-carousel-slider' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'condition'   => array(
					'content_source' => 'manual',
				),
				'title_field' => '{{{ title }}}',
				'default'     => $this->get_default_manual_slides(),
			)
		);

		if ( ! class_exists( 'WooCommerce' ) ) {
			$this->add_control(
				'woocommerce_notice',
				array(
					'type'      => \Elementor\Controls_Manager::ALERT,
					'alert_type'=> 'warning',
					'content'   => esc_html__( 'WooCommerce is not active. Manual Slides will still work, but WooCommerce Products source cannot load products.', 'product-carousel-slider' ),
					'condition' => array(
						'content_source' => 'woocommerce',
					),
				)
			);
		}

		$this->add_control(
			'wc_categories',
			array(
				'label'       => esc_html__( 'Select Product Categories', 'product-carousel-slider' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $this->get_product_categories(),
				'condition'   => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_products_count',
			array(
				'label'     => esc_html__( 'Number of Products to Show', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 8,
				'min'       => 1,
				'max'       => 50,
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_orderby',
			array(
				'label'     => esc_html__( 'Order By', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'date',
				'options'   => array(
					'date'       => esc_html__( 'Date', 'product-carousel-slider' ),
					'title'      => esc_html__( 'Title', 'product-carousel-slider' ),
					'price'      => esc_html__( 'Price', 'product-carousel-slider' ),
					'rand'       => esc_html__( 'Random', 'product-carousel-slider' ),
					'popularity' => esc_html__( 'Popularity', 'product-carousel-slider' ),
				),
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_order',
			array(
				'label'     => esc_html__( 'Order', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'DESC',
				'options'   => array(
					'ASC'  => esc_html__( 'ASC', 'product-carousel-slider' ),
					'DESC' => esc_html__( 'DESC', 'product-carousel-slider' ),
				),
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_featured_only',
			array(
				'label'        => esc_html__( 'Featured Products Only', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'product-carousel-slider' ),
				'label_off'    => esc_html__( 'No', 'product-carousel-slider' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_on_sale_only',
			array(
				'label'        => esc_html__( 'On-sale Products Only', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'product-carousel-slider' ),
				'label_off'    => esc_html__( 'No', 'product-carousel-slider' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_show_image',
			array(
				'label'        => esc_html__( 'Show Product Image', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_show_title',
			array(
				'label'        => esc_html__( 'Show Product Title', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_show_category',
			array(
				'label'        => esc_html__( 'Show Product Category', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_show_price',
			array(
				'label'        => esc_html__( 'Show Product Price', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_show_rating',
			array(
				'label'        => esc_html__( 'Show Product Rating', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_show_add_to_cart',
			array(
				'label'        => esc_html__( 'Show Add to Cart Button', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_link_to_product',
			array(
				'label'        => esc_html__( 'Link Image/Title to Product Page', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$default_palette = $this->get_woocommerce_default_palette_colors();

		$this->add_control(
			'wc_bg_color_0',
			array(
				'label'     => esc_html__( 'Product Color 1', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[0],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_1',
			array(
				'label'     => esc_html__( 'Product Color 2', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[1],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_2',
			array(
				'label'     => esc_html__( 'Product Color 3', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[2],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_3',
			array(
				'label'     => esc_html__( 'Product Color 4', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[3],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_4',
			array(
				'label'     => esc_html__( 'Product Color 5', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[4],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_5',
			array(
				'label'     => esc_html__( 'Product Color 6', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[5],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_6',
			array(
				'label'     => esc_html__( 'Product Color 7', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[6],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_7',
			array(
				'label'     => esc_html__( 'Product Color 8', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[7],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_8',
			array(
				'label'     => esc_html__( 'Product Color 9', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[8],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_bg_color_9',
			array(
				'label'     => esc_html__( 'Product Color 10', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => $default_palette[9],
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->add_control(
			'wc_color_pattern',
			array(
				'label'     => esc_html__( 'Color Pattern', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'repeat',
				'options'   => array(
					'repeat' => esc_html__( 'Repeat 1-10', 'product-carousel-slider' ),
					'random' => esc_html__( 'Random From Palette', 'product-carousel-slider' ),
				),
				'condition' => array(
					'content_source' => 'woocommerce',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Carousel behavior controls.
	 *
	 * @return void
	 */
	private function register_carousel_controls() {
		$this->start_controls_section(
			'section_carousel_settings',
			array(
				'label' => esc_html__( 'Carousel Settings', 'product-carousel-slider' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'slides_per_view',
			array(
				'label'          => esc_html__( 'Slides Per View', 'product-carousel-slider' ),
				'type'           => \Elementor\Controls_Manager::NUMBER,
				'devices'        => array( 'desktop', 'tablet', 'mobile' ),
				'desktop_default'=> 1.4,
				'tablet_default' => 1.2,
				'mobile_default' => 1,
				'min'            => 1,
				'max'            => 4,
				'step'           => 0.1,
			)
		);

		$this->add_control(
			'items_limit',
			array(
				'label'       => esc_html__( 'Number of Slides/Products to Show', 'product-carousel-slider' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'max'         => 50,
				'description' => esc_html__( '0 means use all available items from selected source.', 'product-carousel-slider' ),
			)
		);

		$this->add_control(
			'space_between',
			array(
				'label'   => esc_html__( 'Space Between Slides (px)', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 30,
				'min'     => 0,
				'max'     => 100,
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Loop', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 3000,
				'min'       => 1000,
				'max'       => 15000,
				'step'      => 100,
				'condition' => array(
					'autoplay' => 'yes',
				),
			)
		);

		$this->add_control(
			'animation_speed',
			array(
				'label'   => esc_html__( 'Animation Speed (ms)', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 900,
				'min'     => 150,
				'max'     => 3000,
			)
		);

		$this->add_control(
			'show_navigation',
			array(
				'label'        => esc_html__( 'Show Prev/Next Buttons', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_pagination',
			array(
				'label'        => esc_html__( 'Show Pagination Dots', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'enable_mouse_drag',
			array(
				'label'        => esc_html__( 'Enable Mouse Drag', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'enable_keyboard',
			array(
				'label'        => esc_html__( 'Enable Keyboard Navigation', 'product-carousel-slider' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style controls.
	 *
	 * @return void
	 */
	private function register_style_controls() {
		$this->start_controls_section(
			'section_style_colors',
			array(
				'label' => esc_html__( 'Style', 'product-carousel-slider' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-card__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => esc_html__( 'Subtitle/Category Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-card__collection' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => esc_html__( 'Price Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-card__price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => esc_html__( 'Button Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-card__button' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_text_color',
			array(
				'label'     => esc_html__( 'Button Text Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-card__button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_hover_color',
			array(
				'label'     => esc_html__( 'Button Hover Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-card__button:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'navigation_color',
			array(
				'label'     => esc_html__( 'Navigation Button Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-carousel__nav-button span'  => 'color: {{VALUE}};',
					'{{WRAPPER}} .co-carousel__nav-button:before' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'navigation_hover_color',
			array(
				'label'     => esc_html__( 'Navigation Hover Color', 'product-carousel-slider' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .co-carousel__nav-button:hover span' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title Typography', 'product-carousel-slider' ),
				'selector' => '{{WRAPPER}} .co-card__title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Subtitle Typography', 'product-carousel-slider' ),
				'selector' => '{{WRAPPER}} .co-card__collection',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'price_typography',
				'label'    => esc_html__( 'Price Typography', 'product-carousel-slider' ),
				'selector' => '{{WRAPPER}} .co-card__price',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'label'    => esc_html__( 'Button Typography', 'product-carousel-slider' ),
				'selector' => '{{WRAPPER}} .co-card__button',
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Card Padding', 'product-carousel-slider' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .co-card__info' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_border_radius',
			array(
				'label'      => esc_html__( 'Card Border Radius', 'product-carousel-slider' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .co-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => esc_html__( 'Image Width', 'product-carousel-slider' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array(
					'%'  => array(
						'min' => 50,
						'max' => 180,
					),
					'px' => array(
						'min' => 120,
						'max' => 520,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .co-card__shoe' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'      => esc_html__( 'Image Height', 'product-carousel-slider' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 120,
						'max' => 420,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .co-card__shoe-img' => 'height: {{SIZE}}{{UNIT}}; object-fit: contain;',
				),
			)
		);

		$this->add_responsive_control(
			'image_spacing',
			array(
				'label'      => esc_html__( 'Image Spacing', 'product-carousel-slider' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => -120,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .co-card__shoe' => 'top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'text_alignment',
			array(
				'label'   => esc_html__( 'Text Alignment', 'product-carousel-slider' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'product-carousel-slider' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'product-carousel-slider' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'product-carousel-slider' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default' => 'left',
				'selectors'=> array(
					'{{WRAPPER}} .co-card__info' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget.
	 *
	 * @return void
	 */
	protected function render() {
		$settings   = $this->get_settings_for_display();
		$source     = isset( $settings['content_source'] ) ? $settings['content_source'] : 'manual';
		$is_woocommerce_source = ( 'woocommerce' === $source );
		$items      = $this->get_render_items( $settings );
		$instance_id = 'co-carousel-' . $this->get_id();

		if ( 'woocommerce' === $source && ! class_exists( 'WooCommerce' ) ) {
			printf(
				'<div class="co-carousel-notice">%s</div>',
				esc_html__( 'WooCommerce Products source is selected, but WooCommerce is not active. Switch to Manual Slides or activate WooCommerce.', 'product-carousel-slider' )
			);
			return;
		}

		if ( empty( $items ) ) {
			printf(
				'<div class="co-carousel-notice">%s</div>',
				esc_html__( 'No slides found for this widget configuration.', 'product-carousel-slider' )
			);
			return;
		}

		$slides_desktop = isset( $settings['slides_per_view'] ) ? (float) $settings['slides_per_view'] : 1.4;
		$slides_tablet  = isset( $settings['slides_per_view_tablet'] ) ? (float) $settings['slides_per_view_tablet'] : 1.2;
		$slides_mobile  = isset( $settings['slides_per_view_mobile'] ) ? (float) $settings['slides_per_view_mobile'] : 1;

		$options = array(
			'slidesPerViewDesktop' => max( 1, $slides_desktop ),
			'slidesPerViewTablet'  => max( 1, $slides_tablet ),
			'slidesPerViewMobile'  => max( 1, $slides_mobile ),
			'spaceBetween'         => isset( $settings['space_between'] ) ? (int) $settings['space_between'] : 30,
			'speed'                => isset( $settings['animation_speed'] ) ? (int) $settings['animation_speed'] : 900,
			'loop'                 => ( isset( $settings['loop'] ) && 'yes' === $settings['loop'] ),
			'autoplay'             => ( isset( $settings['autoplay'] ) && 'yes' === $settings['autoplay'] ),
			'autoplayDelay'        => isset( $settings['autoplay_delay'] ) ? (int) $settings['autoplay_delay'] : 3000,
			'showNavigation'       => ( isset( $settings['show_navigation'] ) && 'yes' === $settings['show_navigation'] ),
			'showPagination'       => ( isset( $settings['show_pagination'] ) && 'yes' === $settings['show_pagination'] ),
			'mouseDrag'            => ( isset( $settings['enable_mouse_drag'] ) && 'yes' === $settings['enable_mouse_drag'] ),
			'keyboard'             => ( isset( $settings['enable_keyboard'] ) && 'yes' === $settings['enable_keyboard'] ),
		);

		?>
		<div
			id="<?php echo esc_attr( $instance_id ); ?>"
			class="co-carousel-wrap<?php echo $is_woocommerce_source ? ' co-carousel-wrap--woocommerce' : ''; ?>"
			data-carousel-options="<?php echo esc_attr( wp_json_encode( $options ) ); ?>"
		>
			<div class="swiper co-carousel">
				<div class="swiper-wrapper">
					<?php foreach ( $items as $item ) : ?>
						<div
							class="swiper-slide co-carousel__slide"
							data-bg-style="<?php echo esc_attr( $item['background_style'] ); ?>"
							data-bg-gradient="<?php echo esc_attr( $item['scene_background_css'] ); ?>"
						>
							<div
								class="co-card co-card--style-<?php echo esc_attr( $item['background_style'] ); ?>"
								style="<?php echo esc_attr( 'background: ' . $item['card_background_css'] . ';' ); ?>"
							>
								<div class="co-card__shoe">
									<?php if ( ! empty( $item['image_url'] ) ) : ?>
										<?php if ( ! empty( $item['image_link'] ) ) : ?>
											<a href="<?php echo esc_url( $item['image_link'] ); ?>">
										<?php endif; ?>
										<img class="co-card__shoe-img" src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" />
										<?php if ( ! empty( $item['image_link'] ) ) : ?>
											</a>
										<?php endif; ?>
									<?php endif; ?>
									<span class="co-card__shoe-shadow"></span>
								</div>
								<div class="co-card__info">
									<?php if ( ! empty( $item['subtitle'] ) ) : ?>
										<div class="co-card__collection text-mask"><span class="co-text-mask-line"><?php echo esc_html( $item['subtitle'] ); ?></span></div>
									<?php endif; ?>

									<?php if ( ! empty( $item['title'] ) ) : ?>
										<div class="co-card__title text-mask">
											<span class="co-text-mask-line">
											<?php if ( ! empty( $item['title_link'] ) ) : ?>
												<a href="<?php echo esc_url( $item['title_link'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $item['title'] ); ?>
											<?php endif; ?>
											</span>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $item['price'] ) ) : ?>
										<div class="co-card__price text-mask">
											<span class="co-text-mask-line">
											<?php if ( ! empty( $item['price_html'] ) ) : ?>
												<?php echo wp_kses_post( $item['price'] ); ?>
											<?php else : ?>
												<?php echo esc_html( $item['price'] ); ?>
											<?php endif; ?>
											</span>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $item['rating_html'] ) ) : ?>
										<div class="co-card__rating"><?php echo wp_kses_post( $item['rating_html'] ); ?></div>
									<?php endif; ?>

									<?php if ( ! empty( $item['button_text'] ) && ! empty( $item['button_link'] ) ) : ?>
										<a
											class="co-card__button"
											href="<?php echo esc_url( $item['button_link'] ); ?>"
											<?php echo ! empty( $item['button_target'] ) ? 'target="_blank"' : ''; ?>
											<?php echo ! empty( $item['button_nofollow'] ) ? 'rel="nofollow"' : ''; ?>
										><?php echo esc_html( $item['button_text'] ); ?></a>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<?php if ( ! empty( $options['showPagination'] ) ) : ?>
					<div class="co-carousel__pagination"></div>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $options['showNavigation'] ) ) : ?>
				<div class="co-carousel__nav-buttons">
					<div class="co-carousel__nav-button prev"><span><?php esc_html_e( 'Prev', 'product-carousel-slider' ); ?></span></div>
					<div class="co-carousel__nav-button next"><span><?php esc_html_e( 'Next', 'product-carousel-slider' ); ?></span></div>
				</div>
			<?php endif; ?>

			<div class="co-background co-background--style-0"></div>
			<div class="co-background co-background--style-1"></div>
			<div class="co-background co-background--style-2"></div>
			<div class="co-background co-background--style-3"></div>
		</div>
		<?php
	}

	/**
	 * Get default manual slides.
	 *
	 * @return array
	 */
	private function get_default_manual_slides() {
		return array(
			array(
				'image'            => array( 'url' => 'https://codocular.com/lab/swiper-carousel/nike1.85b9a747.png' ),
				'subtitle'         => "Men's Original",
				'title'            => 'Nike Air Force',
				'price'            => '$150.00',
				'button_text'      => 'Shop Now',
				'button_link'      => array( 'url' => '#' ),
				'card_bg_mode'     => 'gradient',
				'card_bg_color_1'  => '#fdf3ea',
				'card_bg_color_2'  => '#fbe5cc',
				'scene_bg_mode'    => 'gradient',
				'scene_bg_color_1' => '#fff4e8',
				'scene_bg_color_2' => '#fcead6',
			),
			array(
				'image'            => array( 'url' => 'https://codocular.com/lab/swiper-carousel/nike2.3412fa36.png' ),
				'subtitle'         => 'Jordans',
				'title'            => 'Nike Air Jordan',
				'price'            => '$249.99',
				'button_text'      => 'Shop Now',
				'button_link'      => array( 'url' => '#' ),
				'card_bg_mode'     => 'gradient',
				'card_bg_color_1'  => '#f7fdfc',
				'card_bg_color_2'  => '#c3e3dd',
				'scene_bg_mode'    => 'gradient',
				'scene_bg_color_1' => '#ecf8f6',
				'scene_bg_color_2' => '#d0e9e4',
			),
			array(
				'image'            => array( 'url' => 'https://codocular.com/lab/swiper-carousel/nike3.14907490.png' ),
				'subtitle'         => 'Purple Rain',
				'title'            => 'Nike Air Max',
				'price'            => '$150.00',
				'button_text'      => 'Shop Now',
				'button_link'      => array( 'url' => '#' ),
				'card_bg_mode'     => 'gradient',
				'card_bg_color_1'  => '#fcf4f4',
				'card_bg_color_2'  => '#f6c8cb',
				'scene_bg_mode'    => 'gradient',
				'scene_bg_color_1' => '#fde9ea',
				'scene_bg_color_2' => '#f8d3d6',
			),
			array(
				'image'            => array( 'url' => 'https://codocular.com/lab/swiper-carousel/nike4.62fca82d.png' ),
				'subtitle'         => "Men's Original",
				'title'            => 'Nike Revolution',
				'price'            => '$175.00',
				'button_text'      => 'Shop Now',
				'button_link'      => array( 'url' => '#' ),
				'card_bg_mode'     => 'gradient',
				'card_bg_color_1'  => '#f9f2fb',
				'card_bg_color_2'  => '#eac7f5',
				'scene_bg_mode'    => 'gradient',
				'scene_bg_color_1' => '#f7ecfb',
				'scene_bg_color_2' => '#eed3f7',
			),
		);
	}

	/**
	 * Build render items for selected source.
	 *
	 * @param array $settings Elementor settings.
	 * @return array
	 */
	private function get_render_items( $settings ) {
		$source        = isset( $settings['content_source'] ) ? $settings['content_source'] : 'manual';
		$limit_control = isset( $settings['items_limit'] ) ? (int) $settings['items_limit'] : 0;

		if ( 'woocommerce' === $source ) {
			return $this->get_woocommerce_items( $settings, $limit_control );
		}

		$slides = isset( $settings['manual_slides'] ) && is_array( $settings['manual_slides'] ) ? $settings['manual_slides'] : array();
		if ( $limit_control > 0 ) {
			$slides = array_slice( $slides, 0, $limit_control );
		}

		$default_palette = $this->get_default_palette_colors();
		$items = array();
		foreach ( $slides as $slide_index => $slide ) {
			$image = isset( $slide['image']['url'] ) ? $slide['image']['url'] : '';
			$link  = isset( $slide['button_link'] ) && is_array( $slide['button_link'] ) ? $slide['button_link'] : array();
			$slot  = $slide_index % 4;
			$card_base_color = $default_palette[ $slot ];
			$card_light_color = $this->adjust_hex_color_brightness( $card_base_color, 20 );
			$scene_light_color = $this->adjust_hex_color_brightness( $card_base_color, 28 );
			$scene_lighter_color = $this->adjust_hex_color_brightness( $card_base_color, 38 );

			$card_bg_mode = isset( $slide['card_bg_mode'] ) ? $slide['card_bg_mode'] : 'gradient';
			$card_bg_1    = isset( $slide['card_bg_color_1'] ) ? $slide['card_bg_color_1'] : $card_light_color;
			$card_bg_2    = isset( $slide['card_bg_color_2'] ) ? $slide['card_bg_color_2'] : $card_base_color;

			$scene_bg_mode = isset( $slide['scene_bg_mode'] ) ? $slide['scene_bg_mode'] : 'gradient';
			$scene_bg_1    = isset( $slide['scene_bg_color_1'] ) ? $slide['scene_bg_color_1'] : $scene_lighter_color;
			$scene_bg_2    = isset( $slide['scene_bg_color_2'] ) ? $slide['scene_bg_color_2'] : $scene_light_color;

			$items[] = array(
				'image_url'         => $image,
				'image_link'        => '',
				'subtitle'          => isset( $slide['subtitle'] ) ? $slide['subtitle'] : '',
				'title'             => isset( $slide['title'] ) ? $slide['title'] : '',
				'title_link'        => '',
				'price'             => isset( $slide['price'] ) ? $slide['price'] : '',
				'price_html'        => false,
				'rating_html'       => '',
				'button_text'       => isset( $slide['button_text'] ) ? $slide['button_text'] : '',
				'button_link'       => isset( $link['url'] ) ? $link['url'] : '',
				'button_target'     => ! empty( $link['is_external'] ),
				'button_nofollow'   => ! empty( $link['nofollow'] ),
				'background_style'  => (string) $slot,
				'card_background_css'  => $this->build_background_css( $card_bg_mode, $card_bg_1, $card_bg_2, $card_base_color ),
				'scene_background_css' => $this->build_background_css( $scene_bg_mode, $scene_bg_1, $scene_bg_2, $scene_light_color ),
			);
		}

		return $items;
	}

	/**
	 * Build WooCommerce items.
	 *
	 * @param array $settings Elementor settings.
	 * @param int   $limit_control Global limit override.
	 * @return array
	 */
	private function get_woocommerce_items( $settings, $limit_control ) {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return array();
		}

		$requested_limit = isset( $settings['wc_products_count'] ) ? (int) $settings['wc_products_count'] : 8;
		$limit           = $limit_control > 0 ? $limit_control : max( 1, $requested_limit );
		$order           = isset( $settings['wc_order'] ) && 'ASC' === strtoupper( $settings['wc_order'] ) ? 'ASC' : 'DESC';
		$orderby         = isset( $settings['wc_orderby'] ) ? $settings['wc_orderby'] : 'date';

		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'order'          => $order,
		);

		$tax_query = array();

		if ( ! empty( $settings['wc_categories'] ) && is_array( $settings['wc_categories'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => array_map( 'intval', $settings['wc_categories'] ),
				'operator' => 'IN',
			);
		}

		if ( ! empty( $settings['wc_featured_only'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => array( 'featured' ),
				'operator' => 'IN',
			);
		}

		if ( ! empty( $tax_query ) ) {
			$args['tax_query'] = $tax_query;
		}

		if ( ! empty( $settings['wc_on_sale_only'] ) ) {
			$on_sale_ids = wc_get_product_ids_on_sale();
			$args['post__in'] = ! empty( $on_sale_ids ) ? $on_sale_ids : array( 0 );
		}

		switch ( $orderby ) {
			case 'title':
				$args['orderby'] = 'title';
				break;
			case 'price':
				$args['meta_key'] = '_price';
				$args['orderby']  = 'meta_value_num';
				break;
			case 'rand':
				$args['orderby'] = 'rand';
				break;
			case 'popularity':
				$args['meta_key'] = 'total_sales';
				$args['orderby']  = 'meta_value_num';
				break;
			case 'date':
			default:
				$args['orderby'] = 'date';
				break;
		}

		$query = new \WP_Query( $args );
		$items = array();
		$palette_colors = $this->get_woocommerce_palette_colors( $settings );
		$palette_count  = max( 1, count( $palette_colors ) );
		$color_pattern  = isset( $settings['wc_color_pattern'] ) ? $settings['wc_color_pattern'] : 'repeat';

		if ( $query->have_posts() ) {
			$index = 0;
			while ( $query->have_posts() ) {
				$query->the_post();
				$product = wc_get_product( get_the_ID() );
				if ( ! $product ) {
					continue;
				}

				$category_names = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
				$category_text  = ! empty( $category_names ) ? $category_names[0] : '';
				$link_enabled   = ! empty( $settings['wc_link_to_product'] );
				$product_link   = get_permalink( $product->get_id() );
				$rating_html    = '';

				if ( ! empty( $settings['wc_show_rating'] ) ) {
					$rating_html = wc_get_rating_html( $product->get_average_rating() );
				}

				$slot = $this->get_woocommerce_color_slot( $index, $product->get_id(), $color_pattern, $palette_count );
				$card_base_color   = $palette_colors[ $slot ];
				$card_light_color  = $this->adjust_hex_color_brightness( $card_base_color, 20 );
				$scene_light_color = $this->adjust_hex_color_brightness( $card_base_color, 40 );
				$scene_lighter_color = $this->adjust_hex_color_brightness( $card_base_color, 50 );

				$items[] = array(
					'image_url'         => ! empty( $settings['wc_show_image'] ) ? $this->get_woocommerce_product_image_url( $product ) : '',
					'image_link'        => $link_enabled ? $product_link : '',
					'subtitle'          => ! empty( $settings['wc_show_category'] ) ? $category_text : '',
					'title'             => ! empty( $settings['wc_show_title'] ) ? $product->get_name() : '',
					'title_link'        => $link_enabled ? $product_link : '',
					'price'             => ! empty( $settings['wc_show_price'] ) ? $product->get_price_html() : '',
					'price_html'        => true,
					'rating_html'       => $rating_html,
					'button_text'       => ! empty( $settings['wc_show_add_to_cart'] ) ? $product->add_to_cart_text() : '',
					'button_link'       => ! empty( $settings['wc_show_add_to_cart'] ) ? $product->add_to_cart_url() : '',
					'button_target'     => false,
					'button_nofollow'   => false,
					'background_style'  => (string) $slot,
					'card_background_css'  => $this->build_background_css( 'gradient', $card_light_color, $card_base_color, $card_base_color ),
					'scene_background_css' => $this->build_background_css( 'gradient', $scene_lighter_color, $scene_light_color, $scene_light_color ),
				);
				$index++;
			}
			wp_reset_postdata();
		}

		return $items;
	}

	/**
	 * Get WooCommerce product image URL with placeholder fallback.
	 *
	 * @param \WC_Product $product Product object.
	 * @return string
	 */
	private function get_woocommerce_product_image_url( $product ) {
		$image_url = '';
		$image_id  = $product->get_image_id();

		if ( $image_id ) {
			$image_url = wp_get_attachment_image_url( $image_id, 'woocommerce_single' );
		}

		if ( empty( $image_url ) ) {
			$image_url = wc_placeholder_img_src( 'woocommerce_single' );
		}

		return (string) $image_url;
	}

	/**
	 * Get default 4-color palette from original design.
	 *
	 * @return array
	 */
	private function get_default_palette_colors() {
		return array(
			'#fbe5cc',
			'#c3e3dd',
			'#f6c8cb',
			'#eac7f5',
		);
	}

	/**
	 * Get default 10-color WooCommerce palette.
	 *
	 * @return array
	 */
	private function get_woocommerce_default_palette_colors() {
		return array(
			'#fbe5cc',
			'#c3e3dd',
			'#f6c8cb',
			'#eac7f5',
			'#ffd9d0',
			'#d7f0c5',
			'#cde8ff',
			'#ffe5b8',
			'#e2d6ff',
			'#ffd3e8',
		);
	}

	/**
	 * Get WooCommerce palette colors from controls with safe defaults.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	private function get_woocommerce_palette_colors( $settings ) {
		$defaults = $this->get_woocommerce_default_palette_colors();
		$colors   = array();

		for ( $index = 0; $index < count( $defaults ); $index++ ) {
			$key      = 'wc_bg_color_' . $index;
			$selected = isset( $settings[ $key ] ) ? $settings[ $key ] : $defaults[ $index ];
			$colors[] = $this->sanitize_item_color( $selected, $defaults[ $index ] );
		}

		return $colors;
	}

	/**
	 * Get WooCommerce color slot index.
	 *
	 * @param int    $index Product loop index.
	 * @param int    $product_id Product ID.
	 * @param string $pattern Pattern mode.
	 * @param int    $palette_count Palette count.
	 * @return int
	 */
	private function get_woocommerce_color_slot( $index, $product_id, $pattern, $palette_count ) {
		$count = max( 1, (int) $palette_count );

		if ( 'random' === $pattern ) {
			$hash = abs( crc32( (string) $product_id ) );
			return (int) ( $hash % $count );
		}

		return (int) ( $index % $count );
	}

	/**
	 * Sanitize a color value and return fallback when invalid.
	 *
	 * @param string $color Raw color value.
	 * @param string $fallback Fallback color.
	 * @return string
	 */
	private function sanitize_item_color( $color, $fallback ) {
		$sanitized = sanitize_hex_color( is_string( $color ) ? $color : '' );
		return $sanitized ? $sanitized : $fallback;
	}

	/**
	 * Build safe background CSS from mode and colors.
	 *
	 * @param string $mode Background mode.
	 * @param string $color_1 First color.
	 * @param string $color_2 Second color.
	 * @param string $fallback Fallback color.
	 * @return string
	 */
	private function build_background_css( $mode, $color_1, $color_2, $fallback ) {
		$safe_fallback = $this->sanitize_item_color( $fallback, '#f5f5f5' );
		$safe_1        = $this->sanitize_item_color( $color_1, $safe_fallback );
		$safe_2        = $this->sanitize_item_color( $color_2, $safe_fallback );

		if ( 'gradient' === $mode ) {
			return sprintf( 'linear-gradient(163deg, %1$s 0%%, %2$s 100%%)', $safe_1, $safe_2 );
		}

		return $safe_1;
	}

	/**
	 * Lighten a hex color by a percentage.
	 *
	 * @param string $hex_color Hex color.
	 * @param int    $percent Percent amount.
	 * @return string
	 */
	private function adjust_hex_color_brightness( $hex_color, $percent ) {
		$hex = sanitize_hex_color_no_hash( (string) $hex_color );
		if ( ! $hex ) {
			return '#f5f5f5';
		}

		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		$r = hexdec( substr( $hex, 0, 2 ) );
		$g = hexdec( substr( $hex, 2, 2 ) );
		$b = hexdec( substr( $hex, 4, 2 ) );

		$blend = max( 0, min( 100, (int) $percent ) ) / 100;
		$r     = (int) round( $r + ( 255 - $r ) * $blend );
		$g     = (int) round( $g + ( 255 - $g ) * $blend );
		$b     = (int) round( $b + ( 255 - $b ) * $blend );

		return sprintf( '#%02x%02x%02x', $r, $g, $b );
	}

	/**
	 * Get product categories options.
	 *
	 * @return array
	 */
	private function get_product_categories() {
		$options = array();

		if ( ! class_exists( 'WooCommerce' ) ) {
			return $options;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return $options;
		}

		foreach ( $terms as $term ) {
			$options[ $term->term_id ] = $term->name;
		}

		return $options;
	}
}
