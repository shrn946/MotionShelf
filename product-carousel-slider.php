<?php
/**
 * Plugin Name: MotionShelf Slider
 * Description: Elementor carousel widget with manual and WooCommerce product slides using Swiper.js.
 * Version: 1.0.0
 * Author: Hassan Naqvi
 * License: GPL-2.0-or-later
 * Text Domain: product-carousel-slider
 * Requires at least: 6.0
 * Requires PHP: 7.4
 *
 * @package ProductCarouselSlider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PCS_PRODUCT_CAROUSEL_FILE', __FILE__ );
define( 'PCS_PRODUCT_CAROUSEL_PATH', plugin_dir_path( __FILE__ ) );
define( 'PCS_PRODUCT_CAROUSEL_URL', plugin_dir_url( __FILE__ ) );
define( 'PCS_PRODUCT_CAROUSEL_VERSION', '1.0.0' );

require_once PCS_PRODUCT_CAROUSEL_PATH . 'includes/class-product-carousel-slider-plugin.php';

Product_Carousel_Slider_Plugin::instance();
