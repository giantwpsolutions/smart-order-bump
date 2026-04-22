<?php

namespace SmartOrderBump;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use SmartOrderBump\Traits\SingletonTrait;

/**
 * Class Assets
 *
 * Manages the assets for the Smart Order Bump plugin.
 */

class Assets {

    use SingletonTrait;

    public function __construct() {
        add_action( 'admin_enqueue_scripts', [ $this, 'sobp_enqueue_admin_assets' ], 50 );
        add_action( 'wp_enqueue_scripts', [ $this, 'sobp_enqueue_frontend_assets' ] );

        add_filter( 'script_loader_tag', [ $this, 'add_attribute_type' ], 10, 3 );
        add_action( 'in_admin_header', [ $this, 'disable_core_update_notifications' ] );
    }

    /**
     * Enqueue admin assets (Vue app)
     */
    public function sobp_enqueue_admin_assets() {
        if ( ! is_admin() ) return;

        $screen = get_current_screen();
        if ( ! $screen || $screen->id !== 'woocommerce_page_smart-order-bump' ) return;

        wp_enqueue_script( 'wp-i18n' );
        wp_enqueue_script( 'wp-api-fetch' );

        $is_dev = defined( 'WP_DEBUG' ) && WP_DEBUG;

        if ( $is_dev ) {
            // Development: Load from Vite dev server
            $dev_js = 'http://localhost:5174/src/main.js';

            wp_enqueue_script(
                'sobp-vue-app',
                $dev_js,
                [ 'wp-i18n' ],
                time(),
                true
            );
        } else {
            // Production: Load from dist folder
            $prod_js  = plugin_dir_url( __DIR__ ) . 'dist/assets/main.js';
            $prod_css = plugin_dir_url( __DIR__ ) . 'dist/assets/main.css';

            wp_enqueue_script(
                'sobp-vue-app',
                $prod_js,
                [ 'wp-i18n' ],
                time(),
                true
            );

            wp_enqueue_style(
                'sobp-vue-styles',
                $prod_css,
                [],
                time()
            );
        }

        wp_localize_script(
            'sobp-vue-app',
            'sobpPluginData',
            [
                'pluginUrl'     => esc_url( plugin_dir_url( __DIR__ ) ),
                'restUrl'       => esc_url_raw( rest_url( trailingslashit( 'sobp/v2' ) ) ),
                'nonce'         => wp_create_nonce( 'wp_rest' ),
                'wcPlaceholder' => function_exists( 'wc_placeholder_img_src' ) ? esc_url( wc_placeholder_img_src() ) : '',
                'proActive'     => defined( 'SOBP_PRO_ACTIVE' ) && SOBP_PRO_ACTIVE,
            ]
        );
    }

    /**
     * Enqueue frontend assets
     */
    public function sobp_enqueue_frontend_assets() {
        // Frontend assets will be added here as needed
    }

    /**
     * Add type="module" for Vite/Vue build in admin.
     */
    public function add_attribute_type( $tag, $handle, $src ) {
        if ( 'sobp-vue-app' === $handle ) {
            return str_replace(
                '<script ',
                '<script type="module" ',
                $tag
            );
        }
        return $tag;
    }

    /**
     * Hide core update nags on our settings page.
     */
    public function disable_core_update_notifications() {
        $screen = get_current_screen();
        if ( $screen && $screen->id === 'woocommerce_page_smart-order-bump' ) {
            remove_all_actions( 'admin_notices' );
            remove_all_actions( 'network_admin_notices' );
        }
    }
}