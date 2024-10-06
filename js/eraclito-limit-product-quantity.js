jQuery(document).ready(function($) {
    var maxQuantity = parseInt(lpq_params.max_quantity);

    // Imposta il campo quantità al massimo consentito
    var quantityInput = $('input.qty');
    if (quantityInput.length > 0) {
        quantityInput.attr('max', maxQuantity);

        // Ascolta i cambiamenti nel campo quantità
        quantityInput.on('change', function() {
            var currentVal = parseInt($(this).val());
            if (currentVal > maxQuantity) {
                $(this).val(maxQuantity);
                // Mostra la notifica
                if (!$('.woocommerce-error').length) {
                    $('form.cart').before('<div class="woocommerce-error">' + lpq_params.notice_message + '</div>');
                }
            }
        });
    }
});
