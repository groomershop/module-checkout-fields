var config = {
    config: {
        mixins: {
            'Magento_Checkout/js/action/place-order': {
                'GroomerShop_CheckoutFields/js/action/place-order-mixin': true
            },
            'Magento_Checkout/js/action/set-payment-information': {
                'GroomerShop_CheckoutFields/js/action/place-order-mixin': true
            }
        }
    }
};
