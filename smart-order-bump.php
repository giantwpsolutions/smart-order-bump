<?php
/**
 * Plugin Name: Smart Order Bump
 * Plugin URI: https://giantwpsolutions.com/plugins/smart-order-bump
 * Description: Boost your sales with Smart Order Bump for WooCommerce. Easily add irresistible offers at checkout to increase average order value and enhance customer experience.
 * Version: 1.0.0
 * Author: Giant WP Solutions
 * Author URI: https://giantwpsolutions.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: smart-order-bump
 * Requires at least: 5.8
 * Tested up to: 6.9
 * WC requires at least: 3.0.0
 * WC Tested up to: 10.4.3
 * Requires PHP: 7.4
 * WooCommerce HPOS support: yes
 * Domain path: /languages
 * @package Smart Order Bump
 *
 * */

if (! defined('ABSPATH')) {
    exit;}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__  . '/app/functions.php';

/**
 * The main plugin class
 */

final class Smart_Order_Bump{

      /**
     * The plugin version
     */
    const version = '1.0.0';

    /**
     * Class Constructor
     */
    public function __construct()
    {
        register_activation_hook( __FILE__ , [ $this, 'activate' ] );
        add_action( 'plugins_loaded', [ $this, 'on_plugins_loaded'] );
        add_action( 'admin_notices', [ $this, 'check_woocommerce_active' ] );
        $this->declare_hpos_compatibility();
        $this->define_constants();
    }

    /**
     * Initializes a singleton instance
     * 
     * @return Smart_Order_Bump
     */
    public static function init()
    {
        static $instance = false;

        if ( ! $instance) {
            $instance = new self();
        }

        return $instance;
    }
    /**
     * Define constant
     */
    public function define_constants()
    {       
        define( 'SMART_ORDER_BUMP_VERSION', self::version );
        define( 'SMART_ORDER_BUMP_FILE', __FILE__ );
        define( 'SMART_ORDER_BUMP_PATH', __DIR__ );
        define( 'SMART_ORDER_BUMP_URL', plugins_url( '', SMART_ORDER_BUMP_FILE ) );
        define( 'SMART_ORDER_BUMP_ASSETS', SMART_ORDER_BUMP_URL . '/assets' );
    }

    
    /**
     * Do stuff upon plugin activation
     * @return void
     */
    public function activate()
    {
        if ( ! class_exists( 'WooCommerce' ) ) {
            deactivate_plugins( plugin_basename( __FILE__ ) );

            wp_die(
                esc_html__( 'Smart Order Bump requires WooCommerce to be installed and active.', 'smart-order-bump' ),
                esc_html__( 'Plugin dependency check', 'smart-order-bump' ),
                [ 'back_link' => true ]
            );
        }

        $install_time = get_option( 'sobp_installation_time' );

        if ( ! $install_time ) {
            update_option( 'sobp_installation_time', time() );
        }

        update_option( 'sobp_version', self::version );

        // Set transient to trigger redirect to settings page
        set_transient( 'sobp_activation_redirect', true, 30 );
    }

    /**
     * Load plugin textdomain for translations
     * @return void
     */
    public function on_plugins_loaded()
    {

        if ( class_exists( 'WooCommerce' ) ) {

            \SmartOrderBump\Api\Api::instance();
            \SmartOrderBump\Init::instance();

        } else {
            add_action( 'admin_notices', [ $this, 'woocommerce_missing_notice' ] );
        }
    }

    /**
     * Show alert if WooCommerce is deactivated
     */
    public function check_woocommerce_active()
    {
        if ( ! class_exists( 'WooCommerce' ) ) {
            sobp_WoocommerceDeactivationAlert();
        }
    }

    /**     * Declare HPOS compatibility
     */
    public function declare_hpos_compatibility()
    {
        add_action( 'before_woocommerce_init', function() {
            if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
                \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__ );
            }
        });
    }



}


/**
 * Initializes the main plugin
 * @return Smart_Order_Bump
 */
function smart_Order_Bump()
{
    return Smart_Order_Bump::init();
}

/**
 * Kick-off the plugin
 */
smart_Order_Bump();