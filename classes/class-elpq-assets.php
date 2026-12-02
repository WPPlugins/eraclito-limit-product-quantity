<?php
/**
 * Assets management class.
 *
 * @package Eraclito_Limit_Product_Quantity
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Assets class.
 *
 * Handles loading of CSS and JavaScript assets.
 *
 * @class ELPQ_Assets
 */
class ELPQ_Assets {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		// Enqueue frontend scripts and styles.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );

		// Enqueue admin scripts and styles.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Enqueue frontend assets.
	 */
	public function enqueue_frontend_assets() {
		// Only load on product pages.
		if ( ! is_product() ) {
			return;
		}

		global $post;

		if ( ! $post ) {
			return;
		}

		$product_id   = $post->ID;
		$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

		// Only enqueue if product has a quantity limit.
		if ( ! $max_quantity ) {
			return;
		}

		// Enqueue JavaScript.
		wp_enqueue_script(
			'elpq-frontend',
			ELPQ_PLUGIN_URL . 'assets/js/frontend.js',
			array( 'jquery' ),
			ELPQ_VERSION,
			true
		);

		// Localize script with data.
		wp_localize_script(
			'elpq-frontend',
			'elpqData',
			array(
				'maxQuantity'    => $max_quantity,
				'noticeMessage'  => sprintf(
					/* translators: %d: maximum quantity */
					__( 'The maximum purchasable quantity for this product is %d.', 'eraclito-limit-product-quantity' ),
					$max_quantity
				),
				'errorClass'     => 'woocommerce-error',
				'i18n'           => array(
					'maxReached' => __( 'You have reached the maximum limit.', 'eraclito-limit-product-quantity' ),
				),
			)
		);

		// Enqueue inline styles for notice.
		$custom_css = "
			.elpq-notice {
				padding: 1em 1.5em;
				margin-bottom: 1em;
				background-color: #f0f8ff;
				border-left: 4px solid #2196F3;
				color: #0d47a1;
				font-size: 0.95em;
			}
			.elpq-notice::before {
				content: '\\f05a';
				font-family: 'dashicons';
				display: inline-block;
				margin-right: 0.5em;
				font-size: 1.2em;
				vertical-align: middle;
			}
		";
		wp_enqueue_style( 'dashicons' );
		wp_register_style( 'elpq-frontend', false, array(), ELPQ_VERSION );
		wp_enqueue_style( 'elpq-frontend' );
		wp_add_inline_style( 'elpq-frontend', $custom_css );
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook ) {
		// Only load on product edit pages.
		$allowed_hooks = array( 'post.php', 'post-new.php', 'edit.php' );

		if ( ! in_array( $hook, $allowed_hooks, true ) ) {
			return;
		}

		global $post_type;

		if ( 'product' !== $post_type ) {
			return;
		}

		// Enqueue inline styles for admin.
		$custom_css = "
			.elpq-limit-badge {
				display: inline-block;
				padding: 2px 8px;
				background-color: #1d4f91;
				color: #fff;
				border-radius: 3px;
				font-size: 12px;
				font-weight: 600;
			}
			.elpq-no-limit {
				color: #999;
			}
			.wp-list-table th.column-max_quantity,
			.wp-list-table td.column-max_quantity {
				width: 110px;
				text-align: center;
			}
		";
		wp_register_style( 'elpq-admin', false, array(), ELPQ_VERSION );
		wp_enqueue_style( 'elpq-admin' );
		wp_add_inline_style( 'elpq-admin', $custom_css );
	}

	/**
	 * Get asset URL.
	 *
	 * @param string $path Relative path to asset.
	 * @return string Full URL to asset.
	 */
	public static function get_asset_url( $path ) {
		return ELPQ_PLUGIN_URL . 'assets/' . ltrim( $path, '/' );
	}

	/**
	 * Get asset version.
	 *
	 * @param string $file File path.
	 * @return string Version string.
	 */
	public static function get_asset_version( $file ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			return filemtime( $file );
		}
		return ELPQ_VERSION;
	}
}
