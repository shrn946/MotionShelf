<?php
/**
 * Plugin bootstrap.
 *
 * @package ProductCarouselSlider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Product_Carousel_Slider_Plugin {
	/**
	 * Instance.
	 *
	 * @var Product_Carousel_Slider_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Product_Carousel_Slider_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Initialize plugin.
	 *
	 * @return void
	 */
	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_styles' ) );
	}

	/**
	 * Admin notice if Elementor is missing.
	 *
	 * @return void
	 */
	public function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$message = esc_html__( 'Product Carousel Slider requires Elementor to be installed and active.', 'product-carousel-slider' );

		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', $message );
	}

	/**
	 * Register widget.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
			return;
		}

		require_once PCS_PRODUCT_CAROUSEL_PATH . 'includes/widgets/class-product-carousel-slider-widget.php';

		if ( ! class_exists( 'Product_Carousel_Slider_Widget' ) ) {
			return;
		}

		$widgets_manager->register( new Product_Carousel_Slider_Widget() );
	}

	/**
	 * Register scripts.
	 *
	 * @return void
	 */
	public function register_scripts() {
		if ( ! wp_script_is( 'swiper', 'registered' ) ) {
			wp_register_script(
				'swiper',
				'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
				array(),
				'12.0.3',
				true
			);
		}

		wp_register_script(
			'pcs-product-carousel-slider',
			PCS_PRODUCT_CAROUSEL_URL . 'assets/js/product-carousel-slider.js',
			array( 'jquery', 'swiper' ),
			PCS_PRODUCT_CAROUSEL_VERSION,
			true
		);
	}

	/**
	 * Register styles.
	 *
	 * @return void
	 */
	public function register_styles() {
		if ( ! wp_style_is( 'swiper', 'registered' ) ) {
			wp_register_style(
				'swiper',
				'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
				array(),
				'12.0.3'
			);
		}

		wp_register_style(
			'pcs-product-carousel-slider',
			PCS_PRODUCT_CAROUSEL_URL . 'assets/css/product-carousel-slider.css',
			array( 'swiper' ),
			PCS_PRODUCT_CAROUSEL_VERSION
		);
	}
}
