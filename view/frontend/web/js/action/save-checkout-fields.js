define([
    'mage/storage',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/url-builder',
    'Magento_Customer/js/model/customer',
    'GroomerShop_CheckoutFields/js/model/checkout-fields-data',
    'Magento_Checkout/js/model/error-processor'
], function (storage, quote, urlBuilder, customer, checkoutFieldsData, errorProcessor) {
    'use strict';

    return function () {
        var url, fields;

        fields = checkoutFieldsData.getFields();

        if (customer.isLoggedIn()) {
            url = urlBuilder.createUrl('/groomershop/checkout-fields/mine', {});
        } else {
            url = urlBuilder.createUrl('/groomershop/checkout-fields/:cartId', {
                cartId: quote.getQuoteId()
            });
        }

        return storage.post(url, JSON.stringify(fields)).fail(function (response) {
            errorProcessor.process(response);
        });
    };
});
