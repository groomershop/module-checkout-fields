define([
    'uiComponent',
    'GroomerShop_CheckoutFields/js/model/checkout-fields-data'
], function (Component, checkoutFieldsData) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'GroomerShop_CheckoutFields/checkout/checkout-fields'
        },

        checkoutFieldsData: checkoutFieldsData,

        getDocumentOptions: function () {
            return [
                {value: '', label: ''},
                {value: 'receipt', label: $.mage.__('Receipt')},
                {value: 'invoice', label: $.mage.__('Invoice')}
            ];
        }
    });
});
