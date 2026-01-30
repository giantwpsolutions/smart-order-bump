<?php
  /**
 * Admin Menu Setup for Smart Order Bump.
 *
 * @package Smart Order Bump
 */

namespace SmartOrderBump\Admin;

use SmartOrderBump\Traits\SingletonTrait;

defined( 'ABSPATH' ) || exit;



/**
 * Admin Menu Class
 */
class AdminMenu {

    use SingletonTrait;
    /**
     * Class Constructor
     */
    public function __construct() {

        add_action( 'admin_menu', [ $this, 'sobp_menu' ] );
    }

    /**
     * Registers the Smart Order Bump submenu under WooCommerce.
     */
    public function sobp_menu() {

        global $submenu;
        // Check if WooCommerce is active
        if ( ! is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
            return;  // WooCommerce is not active, don't add the menu
        }

        // Add submenu under WooCommerce Marketing menu

        $parent_slug = 'woocommerce';
        $capability  = 'manage_woocommerce';

        add_submenu_page( $parent_slug, __( 'Smart Order Bump', 'smart-order-bump' ), __( 'Smart Order Bump', 'smart-order-bump' ), $capability, 'smart-order-bump', [ $this, 'render_page' ] );

    }

    /**
     * Render the submenu page content
     * 
     * @return void
     */
    public function render_page() {

        echo '<div class="wrap"><div id="smart-order-bump"></div></div>';
    }
}
