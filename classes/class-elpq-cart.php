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

		// Expose the limit to the Cart/Checkout blocks (Store API).
		add_filter( 'woocommerce_store_api_product_quantity_maximum', array( $this, 'store_api_maximum_quantity' ), 10, 3 );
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
			$product_name = $product ? $product->get_name() : __( 'this product', 'eraclito-limit-product-quantity' );

			wc_add_notice(
				sprintf(
					/* translators: 1: product name, 2: maximum quantity, 3: current cart quantity */
					__( 'You cannot add this quantity of "%1$s" to the cart. The maximum limit is %2$d and you already have %3$d in the cart.', 'eraclito-limit-product-quantity' ),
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
			$product_name = $product ? $product->get_name() : __( 'this product', 'eraclito-limit-product-quantity' );

			wc_add_notice(
				sprintf(
					/* translators: 1: product name, 2: maximum quantity */
					__( 'You have reached the maximum purchasable quantity for "%1$s" (%2$d units).', 'eraclito-limit-product-quantity' ),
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

		// Quantity still available considering what is already in the cart.
		$available = max( 0, $max_quantity - $this->get_cart_product_quantity( $product_id ) );

		// Reduce to the allowed quantity and warn the customer.
		if ( $quantity > $available ) {
			$this->add_adjusted_notice( $product_id, $max_quantity, $available );
			return $available;
		}

		return $quantity;
	}

	/**
	 * Add a WooCommerce notice when the requested quantity is reduced.
	 *
	 * @param int $product_id   Product ID.
	 * @param int $max_quantity Maximum quantity allowed per order.
	 * @param int $new_quantity Quantity actually added to the cart.
	 */
	private function add_adjusted_notice( $product_id, $max_quantity, $new_quantity ) {
		// Store API (blocks) requests have no notice rendering.
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return;
		}

		$product      = wc_get_product( $product_id );
		$product_name = $product ? $product->get_name() : __( 'this product', 'eraclito-limit-product-quantity' );

		if ( $new_quantity > 0 ) {
			$message = sprintf(
				/* translators: 1: product name, 2: maximum quantity, 3: quantity added to cart */
				__( 'The requested quantity for "%1$s" exceeds the maximum limit of %2$d units per order. It has been reduced to the allowed quantity: %3$d.', 'eraclito-limit-product-quantity' ),
				$product_name,
				$max_quantity,
				$new_quantity
			);
		} else {
			$message = sprintf(
				/* translators: 1: product name, 2: maximum quantity */
				__( 'The requested quantity for "%1$s" exceeds the maximum limit of %2$d units per order, which is already reached in the cart. No units were added.', 'eraclito-limit-product-quantity' ),
				$product_name,
				$max_quantity
			);
		}

		wc_add_notice( $message, 'notice' );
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
						__( 'The quantity of "%1$s" in the cart has been reduced to the maximum allowed (%2$d units).', 'eraclito-limit-product-quantity' ),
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
					__( 'The maximum purchasable quantity for "%1$s" is %2$d units.', 'eraclito-limit-product-quantity' ),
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
	 * Limit maximum quantity in Cart/Checkout blocks.
	 *
	 * @param int        $value     Current maximum quantity.
	 * @param WC_Product $product   Product object.
	 * @param array|null $cart_item Cart item, if any.
	 * @return int Maximum quantity.
	 */
	public function store_api_maximum_quantity( $value, $product, $cart_item = null ) {
		$product_id   = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		$max_quantity = ELPQ_Admin::get_max_quantity( $product_id );

		if ( ! $max_quantity ) {
			return $value;
		}

		return $value ? min( (int) $value, $max_quantity ) : $max_quantity;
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
			if ( absint( $cart_item['product_id'] ) === absint( $product_id ) ) {
				$quantity += $cart_item['quantity'];
			}
		}

		return $quantity;
	}
}
