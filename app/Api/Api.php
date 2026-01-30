<?php
/**
 * API Handler for Smart Order Bump.
 *
 * @package SmartOrderBump
 */

namespace SmartOrderBump\Api;

use SmartOrderBump\Traits\SingletonTrait;
use SmartOrderBump\Api\Controllers\Shared\Products_Controller;
use SmartOrderBump\Api\Controllers\Shared\Categories_Controller;
use SmartOrderBump\Api\Controllers\Shared\Tags_Controller;

defined( 'ABSPATH' ) || exit;

/**
 * Registers all REST API routes.
 */
class Api {

    use SingletonTrait;

    /**
     * Class constructor.
     */
    public function __construct() {
        add_action( 'rest_api_init', [ $this, 'register_api_routes' ] );
    }

    /**
     * Registers REST API routes for all controllers.
     *
     * @return void
     */
    public function register_api_routes() {
        // Shared Controllers
        $products_controller = new Products_Controller();
        $products_controller->register_routes();

        $categories_controller = new Categories_Controller();
        $categories_controller->register_routes();

        $tags_controller = new Tags_Controller();
        $tags_controller->register_routes();
    }
}