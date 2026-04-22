<?php
/**
 * AI Engine REST API Controller.
 * Powered exclusively by Claude (Anthropic).
 * API key is managed by the plugin developer — not exposed to clients.
 *
 * @package SmartOrderBump
 */

namespace SmartOrderBump\Api\Controllers\AiEngine;

use WP_REST_Controller;
use WP_REST_Server;
use WP_REST_Request;
use WP_REST_Response;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Handles Claude-powered AI Engine: product learning and smart bump selection.
 * The Claude API key is defined as SOBP_CLAUDE_API_KEY in the main plugin file.
 */
class AiEngineSettings extends WP_REST_Controller {

	const ENABLED_OPTION   = 'sobp_ai_enabled';
	const KNOWLEDGE_OPTION = 'sobp_ai_knowledge';

	const CLAUDE_API_URL = 'https://api.anthropic.com/v1/messages';
	const CLAUDE_MODEL   = 'claude-haiku-4-5-20251001';

	public function __construct() {
		$this->namespace = 'sobp/v2';
		$this->rest_base = 'ai-engine';
	}

	public function register_routes() {
		// GET status (enabled?, knowledge summary)
		register_rest_route( $this->namespace, '/' . $this->rest_base . '/status', [
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => [ $this, 'get_status' ],
			'permission_callback' => [ $this, 'permission_callback' ],
		] );

		// POST trigger product learning
		register_rest_route( $this->namespace, '/' . $this->rest_base . '/learn', [
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => [ $this, 'learn_products' ],
			'permission_callback' => [ $this, 'permission_callback' ],
		] );

		// POST toggle AI on/off
		register_rest_route( $this->namespace, '/' . $this->rest_base . '/toggle', [
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => [ $this, 'toggle_ai' ],
			'permission_callback' => [ $this, 'permission_callback' ],
		] );
	}

	public function permission_callback( WP_REST_Request $request ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return new WP_Error( 'forbidden', __( 'Forbidden.', 'smart-order-bump' ), [ 'status' => 403 ] );
		}
		if ( in_array( $request->get_method(), [ 'POST', 'PUT', 'PATCH', 'DELETE' ], true ) ) {
			if ( ! wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
				return new WP_Error( 'invalid_nonce', __( 'Invalid nonce.', 'smart-order-bump' ), [ 'status' => 403 ] );
			}
		}
		return true;
	}

	/**
	 * GET /ai-engine/status
	 */
	public function get_status( WP_REST_Request $request ) {
		$enabled   = (bool) get_option( self::ENABLED_OPTION, false );
		$knowledge = get_option( self::KNOWLEDGE_OPTION, [] );

		return new WP_REST_Response( [
			'success' => true,
			'data'    => [
				'enabled'   => $enabled,
				'knowledge' => [
					'learned_at'    => $knowledge['learned_at'] ?? null,
					'product_count' => $knowledge['product_count'] ?? 0,
					'bump_count'    => $knowledge['bump_count'] ?? 0,
					'summary'       => $knowledge['summary'] ?? '',
				],
			],
		], 200 );
	}

	/**
	 * POST /ai-engine/learn
	 */
	public function learn_products( WP_REST_Request $request ) {
		$result = self::do_learn();

		if ( is_wp_error( $result ) ) {
			return new WP_REST_Response( [ 'success' => false, 'message' => $result->get_error_message() ], 400 );
		}

		return new WP_REST_Response( [
			'success' => true,
			'message' => sprintf(
				/* translators: 1: number of products, 2: number of bumps */
				__( 'Learning complete! Analyzed %1$d products and mapped them to %2$d bumps.', 'smart-order-bump' ),
				$result['product_count'],
				$result['mapped_count']
			),
			'data' => $result,
		], 200 );
	}

	/**
	 * POST /ai-engine/toggle
	 */
	public function toggle_ai( WP_REST_Request $request ) {
		$params  = $request->get_json_params();
		$enabled = isset( $params['enabled'] ) ? (bool) $params['enabled'] : false;

		if ( $enabled ) {
			$knowledge = get_option( self::KNOWLEDGE_OPTION, [] );
			if ( empty( $knowledge['recommendations'] ) ) {
				return new WP_REST_Response( [
					'success' => false,
					'message' => __( 'Please run "Analyze Products" before enabling AI mode.', 'smart-order-bump' ),
				], 400 );
			}
		}

		update_option( self::ENABLED_OPTION, $enabled );

		return new WP_REST_Response( [
			'success' => true,
			'message' => $enabled
				? __( 'AI-powered bump selection enabled.', 'smart-order-bump' )
				: __( 'AI mode disabled. Manual bumps will be shown.', 'smart-order-bump' ),
			'data'    => [ 'enabled' => $enabled ],
		], 200 );
	}

	// ── Auto-learn hooks ────────────────────────────────────────────────────────

	/**
	 * Register WordPress hooks. Called from Init.php.
	 */
	public static function register_hooks() {
		add_action( 'transition_post_status', [ __CLASS__, 'on_product_published' ], 10, 3 );
		add_action( 'sobp_ai_auto_learn', [ __CLASS__, 'run_scheduled_learn' ] );
	}

	/**
	 * Fires when any post changes status. Schedules a re-learn if a product is newly published.
	 */
	public static function on_product_published( $new_status, $old_status, $post ) {
		// Only act when a product first reaches publish
		if ( $new_status !== 'publish' || $post->post_type !== 'product' || $old_status === 'publish' ) {
			return;
		}

		// Only auto-re-learn if knowledge already exists (first-time setup is manual)
		$knowledge = get_option( self::KNOWLEDGE_OPTION, [] );
		if ( empty( $knowledge['recommendations'] ) ) {
			return;
		}

		// Schedule a single background event (60s delay avoids blocking the admin save)
		if ( ! wp_next_scheduled( 'sobp_ai_auto_learn' ) ) {
			wp_schedule_single_event( time() + 60, 'sobp_ai_auto_learn' );
		}
	}

	/**
	 * WP-Cron callback — runs the learning process in the background.
	 */
	public static function run_scheduled_learn() {
		self::do_learn();
	}

	// ── Core learning logic (shared by REST endpoint + cron) ───────────────────

	/**
	 * Fetches all products + bumps, sends to Claude, stores recommendation map.
	 *
	 * @return array|WP_Error  Result array on success, WP_Error on failure.
	 */
	public static function do_learn() {
		$api_key = defined( 'SOBP_CLAUDE_API_KEY' ) ? SOBP_CLAUDE_API_KEY : '';
		if ( empty( $api_key ) ) {
			return new WP_Error( 'no_key', __( 'Claude API key is not configured.', 'smart-order-bump' ) );
		}

		// Fetch all published WC products
		$product_query = new \WC_Product_Query( [
			'status' => 'publish',
			'limit'  => 200,
			'return' => 'objects',
		] );
		$wc_products = $product_query->get_products();

		if ( empty( $wc_products ) ) {
			return new WP_Error( 'no_products', __( 'No products found in your store.', 'smart-order-bump' ) );
		}

		$products = [];
		foreach ( $wc_products as $product ) {
			$pid        = $product->get_id();
			$categories = wp_get_post_terms( $pid, 'product_cat', [ 'fields' => 'names' ] );

			// Read description directly from post to avoid WooCommerce filters that can
			// pass null through wp_kses_post, triggering PHP 8.1 deprecation in kses.php.
			$raw_desc = (string) ( get_post_field( 'post_content', $pid ) ?: get_post_field( 'post_excerpt', $pid ) );

			$products[] = [
				'id'          => $pid,
				'name'        => (string) $product->get_name(),
				'description' => wp_strip_all_tags( substr( $raw_desc, 0, 200 ) ),
				'price'       => (string) $product->get_price(),
				'categories'  => is_array( $categories ) ? implode( ', ', $categories ) : '',
			];
		}

		// Fetch all active bumps
		$bumps_raw = get_option( 'sobp_bumps', [] );
		$bumps     = [];
		foreach ( $bumps_raw as $bump ) {
			if ( ( $bump['status'] ?? '' ) !== 'active' ) continue;
			$bump_product = wc_get_product( $bump['product'] ?? 0 );
			if ( ! $bump_product ) continue;
			$bumps[] = [
				'id'           => $bump['id'],
				'name'         => $bump['name'] ?? $bump_product->get_name(),
				'product_id'   => $bump_product->get_id(),
				'product_name' => $bump_product->get_name(),
				'discount'     => ( $bump['discountValue'] ?? 0 ) . ( $bump['discountType'] === 'percentage' ? '%' : ' fixed' ),
			];
		}

		if ( empty( $bumps ) ) {
			return new WP_Error( 'no_bumps', __( 'No active bumps found. Please create at least one active bump first.', 'smart-order-bump' ) );
		}

		// Build Claude prompt
		$prompt = "You are an e-commerce optimization expert. Analyze this WooCommerce store's products and order bumps.\n\n" .
			"Your task: For each product, decide which order bump would be most relevant to show when that product is in the customer's cart. " .
			"Consider: complementary products, accessories, price compatibility, category relationships.\n\n" .
			"PRODUCTS:\n" . wp_json_encode( $products, JSON_PRETTY_PRINT ) . "\n\n" .
			"ORDER BUMPS (each bump offers a specific product as an add-on):\n" . wp_json_encode( $bumps, JSON_PRETTY_PRINT ) . "\n\n" .
			"Return ONLY a valid JSON object with this exact structure (no markdown, no explanation):\n" .
			"{\n  \"recommendations\": {\n    \"<product_id>\": \"<bump_id>\"\n  },\n  \"summary\": \"One sentence about your strategy\"\n}\n\n" .
			"Only include products that have a genuinely good bump match. Use numeric product IDs as string keys.";

		$claude_response = wp_remote_post( self::CLAUDE_API_URL, [
			'timeout' => 60,
			'headers' => [
				'x-api-key'         => $api_key,
				'anthropic-version' => '2023-06-01',
				'content-type'      => 'application/json',
			],
			'body' => wp_json_encode( [
				'model'      => self::CLAUDE_MODEL,
				'max_tokens' => 2048,
				'messages'   => [ [ 'role' => 'user', 'content' => $prompt ] ],
			] ),
		] );

		if ( is_wp_error( $claude_response ) ) {
			return new WP_Error( 'api_error', sprintf(
				/* translators: %s: error message from the API */
				__( 'Claude API error: %s', 'smart-order-bump' ),
				$claude_response->get_error_message()
			) );
		}

		$code = wp_remote_retrieve_response_code( $claude_response );
		$body = json_decode( wp_remote_retrieve_body( $claude_response ), true );

		if ( $code !== 200 ) {
			$msg = $body['error']['message'] ?? 'Claude API returned an error.';
			return new WP_Error( 'api_error', $msg );
		}

		$claude_text = $body['content'][0]['text'] ?? '';

		// Parse Claude's JSON response
		$parsed = json_decode( $claude_text, true );
		if ( ! $parsed || ! isset( $parsed['recommendations'] ) ) {
			preg_match( '/\{.*\}/s', $claude_text, $matches );
			$parsed = $matches ? json_decode( $matches[0], true ) : null;
		}

		if ( ! $parsed || ! isset( $parsed['recommendations'] ) ) {
			return new WP_Error( 'parse_error', __( 'Could not parse Claude response. Please try again.', 'smart-order-bump' ) );
		}

		// Store knowledge
		$knowledge = [
			'recommendations' => $parsed['recommendations'],
			'summary'         => $parsed['summary'] ?? '',
			'learned_at'      => current_time( 'c' ),
			'product_count'   => count( $products ),
			'bump_count'      => count( $bumps ),
		];
		update_option( self::KNOWLEDGE_OPTION, $knowledge );

		return [
			'mapped_count'  => count( $parsed['recommendations'] ),
			'product_count' => count( $products ),
			'bump_count'    => count( $bumps ),
			'summary'       => $parsed['summary'] ?? '',
		];
	}

	/**
	 * Static helper for Frontend.php — get the recommended bump_id for cart items.
	 *
	 * @param  int[] $cart_product_ids
	 * @return string|null  bump_id or null if no match
	 */
	public static function get_ai_bump_for_cart( array $cart_product_ids ): ?string {
		if ( ! get_option( self::ENABLED_OPTION, false ) ) {
			return null;
		}
		$knowledge = get_option( self::KNOWLEDGE_OPTION, [] );
		$recs      = $knowledge['recommendations'] ?? [];
		if ( empty( $recs ) ) return null;

		foreach ( $cart_product_ids as $product_id ) {
			$key = (string) $product_id;
			if ( isset( $recs[ $key ] ) ) {
				return $recs[ $key ];
			}
		}
		return null;
	}
}
