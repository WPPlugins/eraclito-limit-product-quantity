<?php
/**
 * Frontend functionality class.
 *
 * @package Eraclito_Limit_Product_Quantity
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Frontend class.
 *
 * Handles all frontend-related functionality.
 *
 * @class ELPQ_Frontend
 */
class ELPQ_Frontend {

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
		// Modify quantity input args.
		add_filter( 'woocommerce_quantity_input_args', array( $this, 'modify_quantity_input_args' ), 10, 2 );

		// Add notice on product page.
		add_action( 'woocommerce_before_add_to_cart_button', array( $this, 'display_quantity_notice' ) );
	}

	/**
	 * Modify quantity input arguments to set max attribute.
	 *
	 * @param array      $args    Quantity input arguments.
	 * @param WC_Product $product Product object.
	 * @return array Modified arguments.
	 */
	public function modify_quantity_input_args( $args, $product ) {
		if ( ! $product ) {
			return $args;
		}

		$product_id   = $product->get_id();
		$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

		if ( $max_quantity ) {
			// Set max value.
			$args['max_value'] = $max_quantity;

			// Ensure input_value doesn't exceed max.
			if ( isset( $args['input_value'] ) && $args['input_value'] > $max_quantity ) {
				$args['input_value'] = $max_quantity;
			}
		}

		return $args;
	}

	/**
	 * Display quantity notice on product page.
	 */
	public function display_quantity_notice() {
		global $product;

		if ( ! $product ) {
			return;
		}

		$product_id   = $product->get_id();
		$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

		if ( $max_quantity ) {
			$notice = sprintf(
				/* translators: %d: maximum quantity allowed */
				_n(
					'Puoi acquistare al massimo %d unità di questo prodotto per ordine.',
					'Puoi acquistare al massimo %d unità di questo prodotto per ordine.',
					$max_quantity,
					'eraclito-limit-product-quantity'
				),
				$max_quantity
			);

			echo '<div class="elpq-notice woocommerce-info">' . esc_html( $notice ) . '</div>';
		}
	}

	/**
	 * Get maximum quantity for a product.
	 *
	 * @param int $product_id Product ID.
	 * @return int|false Maximum quantity or false if not set.
	 */
	public static function get_max_quantity( $product_id ) {
		return ELPQ_Admin::get_max_quantity( $product_id );
	}
}
