<?php
/**
 * Plugin Name: Eraclito Limit Product Quantity
 * Plugin URI: https://www.eraclito.it
 * Description: Limita la quantità massima acquistabile di un prodotto per ordine e avvisa l'utente se viene raggiunto il limite sulla pagina del prodotto.
 * Version: 2.0.3
 * Author: Alessio Rosi - Eraclito
 * Author URI: https://www.eraclito.it
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: eraclito-limit-product-quantity
 * Domain Path: /languages
 * Requires at least: 5.8
 * Tested up to: 7.1.4
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 5.0
 * WC tested up to: 11.2.1
 *
 * @package Eraclito_Limit_Product_Quantity
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'ELPQ_VERSION', '2.0.3' );
define( 'ELPQ_PLUGIN_FILE', __FILE__ );
define( 'ELPQ_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ELPQ_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ELPQ_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class.
 *
 * @class Eraclito_Limit_Product_Quantity
 */
final class Eraclito_Limit_Product_Quantity {

	/**
	 * The single instance of the class.
	 *
	 * @var Eraclito_Limit_Product_Quantity
	 */
	protected static $instance = null;

	/**
	 * Main instance.
	 * Ensures only one instance is loaded or can be loaded.
	 *
	 * @return Eraclito_Limit_Product_Quantity
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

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
		// Check if WooCommerce is active.
		add_action( 'plugins_loaded', array( $this, 'check_dependencies' ) );

		// Load plugin textdomain.
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

		// Initialize plugin.
		add_action( 'woocommerce_loaded', array( $this, 'init' ) );
	}

	/**
	 * Check if WooCommerce is active.
	 */
	public function check_dependencies() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );
			return;
		}
	}

	/**
	 * Display notice if WooCommerce is missing.
	 */
	public function woocommerce_missing_notice() {
		?>
		<div class="notice notice-error">
			<p>
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: WooCommerce plugin link */
						__( '<strong>Eraclito Limit Product Quantity</strong> richiede che %s sia installato e attivo.', 'eraclito-limit-product-quantity' ),
						'<a href="https://wordpress.org/plugins/woocommerce/" target="_blank">WooCommerce</a>'
					)
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Load plugin textdomain.
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'eraclito-limit-product-quantity',
			false,
			dirname( ELPQ_PLUGIN_BASENAME ) . '/languages'
		);
	}

	/**
	 * Initialize the plugin.
	 */
	public function init() {
		// Include required files.
		$this->includes();

		// Initialize components.
		$this->init_components();

		// Plugin loaded action.
		do_action( 'elpq_loaded' );
	}

	/**
	 * Include required files.
	 */
	private function includes() {
		require_once ELPQ_PLUGIN_DIR . 'classes/class-elpq-admin.php';
		require_once ELPQ_PLUGIN_DIR . 'classes/class-elpq-frontend.php';
		require_once ELPQ_PLUGIN_DIR . 'classes/class-elpq-cart.php';
		require_once ELPQ_PLUGIN_DIR . 'classes/class-elpq-assets.php';
	}

	/**
	 * Initialize plugin components.
	 */
	private function init_components() {
		// Initialize admin functionality.
		if ( is_admin() ) {
			new ELPQ_Admin();
		}

		// Initialize frontend functionality.
		if ( ! is_admin() ) {
			new ELPQ_Frontend();
		}

		// Initialize assets (frontend and admin hooks).
		new ELPQ_Assets();

		// Initialize cart functionality (both admin and frontend).
		new ELPQ_Cart();
	}

	/**
	 * Get the plugin version.
	 *
	 * @return string
	 */
	public function get_version() {
		return ELPQ_VERSION;
	}

	/**
	 * Get the plugin directory path.
	 *
	 * @return string
	 */
	public function plugin_path() {
		return ELPQ_PLUGIN_DIR;
	}

	/**
	 * Get the plugin URL.
	 *
	 * @return string
	 */
	public function plugin_url() {
		return ELPQ_PLUGIN_URL;
	}
}

/**
 * Returns the main instance of Eraclito_Limit_Product_Quantity.
 *
 * @return Eraclito_Limit_Product_Quantity
 */
function ELPQ() {
	return Eraclito_Limit_Product_Quantity::instance();
}

// Declare compatibility with HPOS and Cart/Checkout Blocks.
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', ELPQ_PLUGIN_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', ELPQ_PLUGIN_FILE, true );
		}
	}
);

// Initialize the plugin.
ELPQ();
