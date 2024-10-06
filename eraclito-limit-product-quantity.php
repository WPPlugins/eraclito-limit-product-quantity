<?php
/*
Plugin Name: Eraclito Limit Product Quantity
Plugin URI:   https://www.eraclito.it/applicazioni-web/eraclito-limit-product-quantity/
Description: Limita la quantità massima acquistabile di un prodotto per ordine e avvisa l'utente se viene raggiunto il limite sulla pagina del prodotto.
Version: 1.3
Author: Alessio Rosi - Eraclito
Author:       Eraclito - Alessio Rosi 
Author URI:   https://www.eraclito.it
License:      GPL2
License URI:  https://www.gnu.org/licenses/gpl-2.0.html
Text Domain:  eraclito-limit-product-quantity
Domain Path:  /languages
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Eraclito_Limit_Product_Quantity {

    public function __construct() {
        // Aggiungi il campo personalizzato nel tab Generale
        add_action('woocommerce_product_options_general_product_data', array($this, 'add_custom_quantity_field'));

        // Salva il campo personalizzato
        add_action('woocommerce_process_product_meta', array($this, 'save_custom_quantity_field'));

        // Controlla la quantità nel carrello
        add_action('woocommerce_check_cart_items', array($this, 'check_cart_quantities'));

        // Aggiungi il controllo in frontend per limitare la quantità
        add_action('wp_enqueue_scripts', array($this, 'enqueue_custom_script'));

        // Verifica la quantità al momento dell'aggiunta al carrello
        add_filter('woocommerce_add_to_cart_quantity', array($this, 'limit_quantity_on_add_to_cart'), 10, 2);

        // Notifica l'utente se è stata raggiunta la quantità massima
        add_filter('woocommerce_add_to_cart_validation', array($this, 'notify_if_max_quantity_reached'), 10, 3);
    }

    // Funzione per aggiungere il campo personalizzato
    public function add_custom_quantity_field() {
        woocommerce_wp_text_input(array(
            'id' => '_max_allowed_quantity',
            'label' => __('Quantità massima per ordine', 'woocommerce'),
            'description' => __('Imposta la quantità massima acquistabile per questo prodotto in un singolo ordine.', 'woocommerce'),
            'desc_tip' => true,
            'type' => 'number',
            'custom_attributes' => array(
                'min' => '1',
                'step' => '1',
            ),
        ));
    }

    // Funzione per salvare il campo personalizzato
    public function save_custom_quantity_field($post_id) {
        $max_quantity = isset($_POST['_max_allowed_quantity']) ? intval($_POST['_max_allowed_quantity']) : '';
        update_post_meta($post_id, '_max_allowed_quantity', $max_quantity);
    }

    // Funzione per controllare le quantità nel carrello
    public function check_cart_quantities() {
        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            $product_id = $cart_item['product_id'];
            $max_quantity = get_post_meta($product_id, '_max_allowed_quantity', true);

            if ($max_quantity && $cart_item['quantity'] > $max_quantity) {
                wc_add_notice(sprintf(__('La quantità massima acquistabile per "%s" è %d.', 'woocommerce'), $cart_item['data']->get_name(), $max_quantity), 'error');
                WC()->cart->set_quantity($cart_item_key, $max_quantity);
            }
        }
    }

    // Funzione per aggiungere lo script JS in frontend
    public function enqueue_custom_script() {
        if (is_product()) {
            global $post;
            $product_id = $post->ID;
            $max_quantity = get_post_meta($product_id, '_max_allowed_quantity', true);

            if ($max_quantity) {
                wp_enqueue_script('limit-product-quantity', plugin_dir_url(__FILE__) . 'js/eraclito-limit-product-quantity.js', array('jquery'), '1.0', true);
                wp_localize_script('limit-product-quantity', 'lpq_params', array(
                    'max_quantity' => $max_quantity,
                    'notice_message' => sprintf(__('La quantità massima acquistabile per questo prodotto è %d.', 'woocommerce'), $max_quantity),
                ));
            }
        }
    }

    // Funzione per limitare la quantità quando si aggiunge al carrello
    public function limit_quantity_on_add_to_cart($quantity, $product_id) {
        $max_quantity = get_post_meta($product_id, '_max_allowed_quantity', true);
        if ($max_quantity && $quantity > $max_quantity) {
            return $max_quantity;
        }
        return $quantity;
    }

    // Funzione per notificare se è stata raggiunta la quantità massima
    public function notify_if_max_quantity_reached($passed, $product_id, $quantity) {
        $max_quantity = get_post_meta($product_id, '_max_allowed_quantity', true);

        if ($max_quantity && $quantity >= $max_quantity) {
            wc_add_notice(sprintf(__('Hai raggiunto il numero massimo acquistabile di "%s".', 'woocommerce'), get_the_title($product_id)), 'notice');
        }

        return $passed;
    }
}

new Eraclito_Limit_Product_Quantity();
