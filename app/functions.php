<?php
defined( 'ABSPATH' ) || exit;

// Define plugin constants if not already defined
if ( ! defined( 'SOBP_VERSION' ) ) {
	define( 'SOBP_VERSION', '1.0.0' );
}
if ( ! defined( 'SOBP_PLUGIN_PATH' ) ) {
	define( 'SOBP_PLUGIN_PATH', plugin_dir_path( dirname( __FILE__ ) ) );
}
if ( ! defined( 'SOBP_PLUGIN_URL' ) ) {
	define( 'SOBP_PLUGIN_URL', plugin_dir_url( dirname( __FILE__ ) ) );
}

function sobp_WoocommerceDeactivationAlert()
{
?>
    <div class="notice notice-error is-dismissible">
        <p>
            <?php esc_html_e(
                'WooCommerce is deactivated! The "Smart Order Bump" plugin requires WooCommerce to function properly. Please reactivate WooCommerce.',
                'smart-order-bump'
            ); ?>
        </p>
    </div>
<?php
}