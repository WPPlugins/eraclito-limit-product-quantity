<?php
/**
 * Cart functionality class.
 *
 * @package Eraclito_Limit_Product_Quantity
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cart class.
 *
 * Handles cart validation and quantity limits.
 *
 * @class ELPQ_Cart
 */
class ELPQ_Cart {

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
		// Validate quantity when adding to cart.
		add_filter( 'woocommerce_add_to_cart_validation', array( $this, 'validate_add_to_cart' ), 10, 5 );

		// Limit quantity when adding to cart.
		add_filter( 'woocommerce_add_to_cart_quantity', array( $this, 'limit_add_to_cart_quantity' ), 10, 2 );

		// Validate cart items.
		add_action( 'woocommerce_check_cart_items', array( $this, 'validate_cart_items' ) );

		// Validate cart update.
		add_filter( 'woocommerce_update_cart_validation', array( $this, 'validate_cart_update' ), 10, 4 );
	}

	/**
	 * Validate quantity when adding to cart.
	 *
	 * @param bool $passed      Validation status.
	 * @param int  $product_id  Product ID.
	 * @param int  $quantity    Quantity to add.
	 * @param int  $variation_id Variation ID.
	 * @param array $variations Variation data.
	 * @return bool Validation status.
	 */
	public function validate_add_to_cart( $passed, $product_id, $quantity, $variation_id = 0, $variations = array() ) {
		$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

		if ( ! $max_quantity ) {
			return $passed;
		}

		// Check if adding this quantity would exceed the limit.
		$cart_quantity = $this->get_cart_product_quantity( $product_id );
		$total_quantity = $cart_quantity + $quantity;

		if ( $total_quantity > $max_quantity ) {
			$product = wc_get_product( $product_id );
			$product_name = $product ? $product->get_name() : __( 'questo prodotto', 'eraclito-limit-product-quantity' );

			wc_add_notice(
				sprintf(
					/* translators: 1: product name, 2: maximum quantity, 3: current cart quantity */
					__( 'Non puoi aggiungere questa quantità di "%1$s" al carrello. Il limite massimo è %2$d e ne hai già %3$d nel carrello.', 'eraclito-limit-product-quantity' ),
					$product_name,
					$max_quantity,
					$cart_quantity
				),
				'error'
			);

			return false;
		}

		// If exactly at limit, show info notice.
		if ( $total_quantity === $max_quantity ) {
			$product = wc_get_product( $product_id );
			$product_name = $product ? $product->get_name() : __( 'questo prodotto', 'eraclito-limit-product-quantity' );

			wc_add_notice(
				sprintf(
					/* translators: 1: product name, 2: maximum quantity */
					__( 'Hai raggiunto il limite massimo acquistabile per "%1$s" (%2$d unità).', 'eraclito-limit-product-quantity' ),
					$product_name,
					$max_quantity
				),
				'notice'
			);
		}

		return $passed;
	}

	/**
	 * Limit quantity when adding to cart.
	 *
	 * @param int $quantity   Quantity to add.
	 * @param int $product_id Product ID.
	 * @return int Limited quantity.
	 */
	public function limit_add_to_cart_quantity( $quantity, $product_id ) {
		$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

		if ( ! $max_quantity ) {
			return $quantity;
		}

		// Limit to max quantity.
		if ( $quantity > $max_quantity ) {
			return $max_quantity;
		}

		// Check existing cart quantity.
		$cart_quantity = $this->get_cart_product_quantity( $product_id );
		$available = $max_quantity - $cart_quantity;

		// Ensure we don't exceed the limit.
		if ( $quantity > $available ) {
			return $available > 0 ? $available : 0;
		}

		return $quantity;
	}

	/**
	 * Validate cart items.
	 */
	public function validate_cart_items() {
		if ( ! WC()->cart || WC()->cart->is_empty() ) {
			return;
		}

		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$product_id = $cart_item['product_id'];
			$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

			if ( ! $max_quantity ) {
				continue;
			}

			// Check if quantity exceeds maximum.
			if ( $cart_item['quantity'] > $max_quantity ) {
				$product_name = $cart_item['data']->get_name();

				wc_add_notice(
					sprintf(
						/* translators: 1: product name, 2: maximum quantity */
						__( 'La quantità di "%1$s" nel carrello è stata ridotta al massimo consentito (%2$d unità).', 'eraclito-limit-product-quantity' ),
						$product_name,
						$max_quantity
					),
					'error'
				);

				// Adjust quantity to maximum.
				WC()->cart->set_quantity( $cart_item_key, $max_quantity );
			}
		}
	}

	/**
	 * Validate cart update.
	 *
	 * @param bool   $passed      Validation status.
	 * @param string $cart_item_key Cart item key.
	 * @param array  $values       Cart item values.
	 * @param int    $quantity     New quantity.
	 * @return bool Validation status.
	 */
	public function validate_cart_update( $passed, $cart_item_key, $values, $quantity ) {
		$product_id = $values['product_id'];
		$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

		if ( ! $max_quantity ) {
			return $passed;
		}

		// Check if new quantity exceeds maximum.
		if ( $quantity > $max_quantity ) {
			$product_name = $values['data']->get_name();

			wc_add_notice(
				sprintf(
					/* translators: 1: product name, 2: maximum quantity */
					__( 'La quantità massima acquistabile per "%1$s" è %2$d unità.', 'eraclito-limit-product-quantity' ),
					$product_name,
					$max_quantity
				),
				'error'
			);

			return false;
		}

		return $passed;
	}

	/**
	 * Get total quantity of a product in cart.
	 *
	 * @param int $product_id Product ID.
	 * @return int Total quantity in cart.
	 */
	private function get_cart_product_quantity( $product_id ) {
		if ( ! WC()->cart ) {
			return 0;
		}

		$quantity = 0;

		foreach ( WC()->cart->get_cart() as $cart_item ) {
			if ( $cart_item['product_id'] === $product_id ) {
				$quantity += $cart_item['quantity'];
			}
		}

		return $quantity;
	}
}
