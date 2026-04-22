<?php
/**
 * Debug script to check bumps
 * Access via: /wp-content/plugins/smart-order-bump/debug-bumps.php
 */

// Load WordPress
require_once dirname( dirname( dirname( dirname( __FILE__ ) ) ) ) . '/wp-load.php';

if ( ! current_user_can( 'manage_options' ) ) {
	die( 'Access denied' );
}

echo '<h1>Smart Order Bump Debug</h1>';

// Check if bumps exist
$bumps = get_option( 'sobp_bumps', [] );
echo '<h2>Bumps in Database:</h2>';
echo '<pre>';
print_r( $bumps );
echo '</pre>';

// Check active bumps
$active_bumps = array_filter( $bumps, function( $bump ) {
	return isset( $bump['status'] ) && $bump['status'] === 'active';
} );
echo '<h2>Active Bumps (status=active):</h2>';
echo '<pre>';
print_r( $active_bumps );
echo '</pre>';

// Check if WooCommerce is active
echo '<h2>WooCommerce Status:</h2>';
echo function_exists( 'WC' ) ? '✓ WooCommerce is active' : '✗ WooCommerce is NOT active';
echo '<br>';
echo WC() && WC()->cart ? '✓ Cart is available' : '✗ Cart is NOT available';

// Check if we're on checkout
echo '<h2>Current Page:</h2>';
echo 'Is Checkout: ' . ( is_checkout() ? 'Yes' : 'No' );
echo '<br>';
echo 'Has Cart: ' . ( WC() && WC()->cart && ! WC()->cart->is_empty() ? 'Yes (Items: ' . WC()->cart->get_cart_contents_count() . ')' : 'No (Empty cart)' );

// Check hook
echo '<h2>Hook Status:</h2>';
global $wp_filter;
if ( isset( $wp_filter['woocommerce_review_order_before_payment'] ) ) {
	echo '✓ woocommerce_review_order_before_payment hook is registered';
	echo '<pre>';
	print_r( $wp_filter['woocommerce_review_order_before_payment'] );
	echo '</pre>';
} else {
	echo '✗ woocommerce_review_order_before_payment hook is NOT registered';
}
