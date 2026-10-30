/**
 * Eraclito Limit Product Quantity - Frontend JavaScript
 *
 * @package Eraclito_Limit_Product_Quantity
 */

(function( $ ) {
	'use strict';

	/**
	 * Quantity limiter object.
	 */
	const elpqLimiter = {

		/**
		 * Initialize.
		 */
		init: function() {
			// Check if data is available.
			if ( typeof elpqData === 'undefined' ) {
				return;
			}

			this.maxQuantity = parseInt( elpqData.maxQuantity, 10 );
			this.noticeMessage = elpqData.noticeMessage;
			this.$quantityInput = $( 'input.qty' );

			// Bail if no quantity input found.
			if ( this.$quantityInput.length === 0 ) {
				return;
			}

			this.bindEvents();
			this.setInitialMax();
		},

		/**
		 * Bind events.
		 */
		bindEvents: function() {
			// Listen to quantity changes.
			this.$quantityInput.on( 'change input', this.handleQuantityChange.bind( this ) );

			// Listen to quantity increment/decrement buttons.
			$( document ).on( 'click', '.quantity .plus, .quantity .minus', this.handleButtonClick.bind( this ) );

			// Clear notices when modal/popup closes (for variable products).
			$( document ).on( 'woocommerce_variation_has_changed', this.clearNotices.bind( this ) );
		},

		/**
		 * Set initial max attribute.
		 */
		setInitialMax: function() {
			this.$quantityInput.attr( 'max', this.maxQuantity );

			// If initial value exceeds max, adjust it.
			const currentVal = parseInt( this.$quantityInput.val(), 10 );
			if ( currentVal > this.maxQuantity ) {
				this.$quantityInput.val( this.maxQuantity );
				this.showNotice();
			}
		},

		/**
		 * Handle quantity change.
		 *
		 * @param {Event} e Event object.
		 */
		handleQuantityChange: function( e ) {
			const $input = $( e.target );
			let currentVal = parseInt( $input.val(), 10 );

			// Handle empty or invalid values.
			if ( isNaN( currentVal ) || currentVal < 1 ) {
				$input.val( 1 );
				return;
			}

			// Check if exceeds maximum.
			if ( currentVal > this.maxQuantity ) {
				$input.val( this.maxQuantity );
				this.showNotice();
			} else {
				this.clearNotices();
			}
		},

		/**
		 * Handle plus/minus button click.
		 */
		handleButtonClick: function() {
			// Use setTimeout to allow WooCommerce to update value first.
			setTimeout( function() {
				const currentVal = parseInt( this.$quantityInput.val(), 10 );

				if ( currentVal > this.maxQuantity ) {
					this.$quantityInput.val( this.maxQuantity );
					this.showNotice();
				}
			}.bind( this ), 100 );
		},

		/**
		 * Show notice message.
		 */
		showNotice: function() {
			// Remove existing notices.
			this.clearNotices();

			// Create notice element.
			const $notice = $( '<div/>' )
				.addClass( elpqData.errorClass + ' elpq-js-notice' )
				.html( '<p>' + this.noticeMessage + '</p>' )
				.hide()
				.fadeIn( 300 );

			// Insert before add to cart form.
			$( 'form.cart' ).before( $notice );

			// Auto-hide after 5 seconds.
			setTimeout( function() {
				$notice.fadeOut( 300, function() {
					$( this ).remove();
				});
			}, 5000 );
		},

		/**
		 * Clear all notices.
		 */
		clearNotices: function() {
			$( '.elpq-js-notice' ).fadeOut( 200, function() {
				$( this ).remove();
			});
		}
	};

	/**
	 * Document ready.
	 */
	$( document ).ready( function() {
		elpqLimiter.init();
	});

})( jQuery );
