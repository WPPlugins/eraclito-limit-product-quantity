<?php
/**
 * Admin functionality class.
 *
 * @package Eraclito_Limit_Product_Quantity
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin class.
 *
 * Handles all admin-related functionality including product meta fields.
 *
 * @class ELPQ_Admin
 */
class ELPQ_Admin {

	/**
	 * Meta key for maximum allowed quantity.
	 *
	 * @var string
	 */
	const META_KEY = '_max_allowed_quantity';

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
		// Add custom field to product data panel.
		add_action( 'woocommerce_product_options_general_product_data', array( $this, 'add_quantity_field' ) );

		// Save custom field.
		add_action( 'woocommerce_process_product_meta', array( $this, 'save_quantity_field' ) );

		// Add column to products list table.
		add_filter( 'manage_edit-product_columns', array( $this, 'add_product_column' ) );
		add_action( 'manage_product_posts_custom_column', array( $this, 'render_product_column' ), 10, 2 );
	}

	/**
	 * Add custom quantity field to product data panel.
	 */
	public function add_quantity_field() {
		global $post;

		echo '<div class="options_group">';

		woocommerce_wp_text_input(
			array(
				'id'                => self::META_KEY,
				'label'             => __( 'Maximum quantity per order', 'eraclito-limit-product-quantity' ),
				'description'       => __( 'Set the maximum quantity of this product that can be purchased in a single order. Leave empty for no limit.', 'eraclito-limit-product-quantity' ),
				'desc_tip'          => true,
				'type'              => 'number',
				'custom_attributes' => array(
					'min'  => '1',
					'step' => '1',
				),
				'value'             => get_post_meta( $post->ID, self::META_KEY, true ),
			)
		);

		echo '</div>';
	}

	/**
	 * Save custom quantity field.
	 *
	 * @param int $post_id The post ID.
	 */
	public function save_quantity_field( $post_id ) {
		// Nonce is verified by WooCommerce before this hook runs.
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		// Check if the field is set.
		if ( ! isset( $_POST[ self::META_KEY ] ) ) {
			delete_post_meta( $post_id, self::META_KEY );
			return;
		}

		// Sanitize and validate the value.
		$max_quantity = absint( wp_unslash( $_POST[ self::META_KEY ] ) );
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		// Save or delete the meta.
		if ( $max_quantity > 0 ) {
			update_post_meta( $post_id, self::META_KEY, $max_quantity );
		} else {
			delete_post_meta( $post_id, self::META_KEY );
		}
	}

	/**
	 * Add custom column to products list.
	 *
	 * @param array $columns Existing columns.
	 * @return array Modified columns.
	 */
	public function add_product_column( $columns ) {
		$new_columns = array();

		foreach ( $columns as $key => $value ) {
			$new_columns[ $key ] = $value;

			// Add our column after the price column.
			if ( 'price' === $key ) {
				$new_columns['max_quantity'] = __( 'Quantity limit', 'eraclito-limit-product-quantity' );
			}
		}

		return $new_columns;
	}

	/**
	 * Render custom column content.
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function render_product_column( $column, $post_id ) {
		if ( 'max_quantity' === $column ) {
			$max_quantity = get_post_meta( $post_id, self::META_KEY, true );

			if ( $max_quantity ) {
				echo '<span class="elpq-limit-badge">' . esc_html( $max_quantity ) . '</span>';
			} else {
				echo '<span class="elpq-no-limit">&mdash;</span>';
			}
		}
	}

	/**
	 * Get maximum allowed quantity for a product.
	 *
	 * @param int $product_id Product ID.
	 * @return int|false Maximum quantity or false if not set.
	 */
	public static function get_max_quantity( $product_id ) {
		$max_quantity = get_post_meta( $product_id, self::META_KEY, true );
		return $max_quantity ? absint( $max_quantity ) : false;
	}
}
