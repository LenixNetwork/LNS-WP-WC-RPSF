<?php
/**
 * Plugin Name: LENIX Related Products Stock Filter
 * Description: Hides out-of-stock products from WooCommerce related products.
 * Version: 1.0.0
 * Author: LENIX Network Solutions
 * Author URI: https://www.lenix.at
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Requires Plugins: woocommerce
 * Text Domain: lenix-related-products-stock-filter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register plugin hooks after all plugins have loaded.
 *
 * @return void
 */
function lns_rpsf_init() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return;
	}

	add_filter( 'woocommerce_related_products', 'lns_rpsf_filter_related_products' );
}
add_action( 'plugins_loaded', 'lns_rpsf_init', 20 );

/**
 * Remove unavailable products from the native related-product result.
 *
 * This filter runs after WooCommerce has loaded its related-product IDs and
 * before the final result is sliced for display. It therefore also applies to
 * IDs loaded from WooCommerce's related-products transient cache.
 *
 * @param array $related_product_ids Related-product IDs. WooCommerce also
 *                                   passes the source product ID and arguments,
 *                                   which this callback does not need.
 * @return array
 */
function lns_rpsf_filter_related_products( $related_product_ids ) {
	if ( empty( $related_product_ids ) || ! is_array( $related_product_ids ) ) {
		return array();
	}

	$related_product_ids = array_filter(
		$related_product_ids,
		static function ( $related_product_id ) {
			$related_product = wc_get_product( $related_product_id );

			return $related_product && $related_product->is_in_stock();
		}
	);

	return array_values( $related_product_ids );
}
