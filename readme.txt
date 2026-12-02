=== Eraclito Limit Product Quantity ===
Contributors: alessio.rosi
Tags: woocommerce, product, max quantity, limit quantity, cart
Requires at least: 5.8
Tested up to: 7.1.5
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Limit the maximum quantity of a product that can be purchased per order and warn customers when the limit is reached.

== Description ==

**Eraclito Limit Product Quantity** lets you set a maximum quantity for each WooCommerce product in a single order. Perfect for products with limited availability, special offers, or to prevent bulk purchases.

**Features**

* Custom limit for each product
* Quantity input capped on the product page, with an informative notice
* Cart validation: excess quantities are reduced to the allowed maximum, with a clear message
* Works with the Cart and Checkout blocks (Store API)
* Limit column in the admin products list
* Compatible with High-Performance Order Storage (HPOS)
* English interface, Italian translation included

**Use cases**

* Limit purchases of products on sale
* Manage products with limited stock
* Prevent bulk purchases from resellers
* Control the distribution of exclusive products

Requires WooCommerce 5.0 or higher. Tested with WooCommerce 11.3.1.

= More plugins by Eraclito =

* [Pause Sales on Woo](https://wordpress.org/plugins/pause-sales-on-woo/) - pause WooCommerce sales and show a custom banner message to your customers.
* [Payment Method Order Column](https://wordpress.org/plugins/payment-method-order-column/) - add a payment method column to the WooCommerce orders list, with filtering and sorting.
* [Woocommerce Poste Delivery Business PRO](https://www.eraclito.it/woocommerce-poste-delivery-business/) - integrate Poste Italiane Delivery Business shipping and tracking into WooCommerce.

== Installation ==

1. Install the plugin from the WordPress plugin directory, or upload the plugin folder to `/wp-content/plugins/`.
2. Activate the plugin from the Plugins menu. WooCommerce must be installed and active.
3. Edit a product and open the General tab of Product data.
4. Set the "Maximum quantity per order" field and save the product.

== Frequently Asked Questions ==

= Does it work with all product types? =

Yes, with simple products, variable products and all product types supported by WooCommerce.

= What happens if a customer already exceeds the limit in the cart? =

The quantity is automatically reduced to the maximum allowed and a message is shown.

= Can I set different limits for different products? =

Yes, every product can have its own limit. Products without a limit are not restricted.

= Does the limit apply across multiple orders? =

No, the limit applies to a single order. Customers can place more separate orders.

= How do I remove the limit from a product? =

Leave the "Maximum quantity per order" field empty and save the product.

== Screenshots ==

1. The "Maximum quantity per order" field in the product data panel
2. Informative notice and quantity cap on the product page
3. Limit column in the admin products list
4. Notice shown when the requested quantity exceeds the limit

== Changelog ==

= 2.1.0 =
* Interface strings are now in English, Italian translation included.
* Verified compatibility with WordPress 7.1.5 and WooCommerce 11.3.1.
* Admin limit badge now uses the Eraclito palette.
* Added icons, banner and screenshots for the plugin directory.

= 2.0.3 =
* WordPress 7.1.4 and WooCommerce 11.2.1 compatibility
* Declared compatibility with HPOS and Cart/Checkout blocks
* Limit also enforced in the Cart block (Store API)
* WooCommerce notice when the requested quantity exceeds the limit and is reduced
* Fix cart quantity count, notice icon and admin CSS loading
* Added en_US and it_IT translations

= 2.0.2 =
* WordPress 7.1 compatibility
* WooCommerce 11.0.1 compatibility

= 2.0.1 =
* WordPress 6.9 compatibility
* WooCommerce 10.4.3 compatibility

= 2.0.0 =
* Complete restructuring with an OOP, class-based architecture
* Improved translation system and POT file
* Improved validation and clearer user messages
* Custom column in the admin products list
* Declared HPOS compatibility
* Improved security with data sanitization and validation
* Developer hook `elpq_loaded`

= 1.3 =
* First public release

= 1.2 =
* Fix functions names

= 1.1 =
* Initial commit

== Upgrade Notice ==

= 2.1.0 =
Interface strings are now in English (Italian translation included). No settings are changed.
