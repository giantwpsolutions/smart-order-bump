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
use SmartOrderBump\Api\Controllers\Settings\BumpData;
use SmartOrderBump\Api\Controllers\Settings\SettingsData;

defined( 'ABSPATH' ) || exit;

/**
 * Registers all REST API routes for the free plugin.
 * Analytics and AI Engine routes are registered by Smart Order Bump Pro.
 */
class Api {

	use SingletonTrait;

	public function __construct() {
		add_action( 'rest_api_init', [ $this, 'register_api_routes' ] );
	}

	public function register_api_routes() {
		( new Products_Controller() )->register_routes();
		( new Categories_Controller() )->register_routes();
		( new Tags_Controller() )->register_routes();
		( new BumpData() )->register_routes();
		( new SettingsData() )->register_routes();
	}
}
