define([
    'mage/utils/wrapper',
    'GroomerShop_CheckoutFields/js/action/save-checkout-fields'
], function (wrapper, saveCheckoutFields) {
    'use strict';

    return function (targetAction) {
        return wrapper.wrap(targetAction, function (originalAction) {
            var args = Array.prototype.slice.call(arguments, 1);

            return saveCheckoutFields().then(function () {
                return originalAction.apply(this, args);
            }.bind(this)).fail(function () {
                return originalAction.apply(this, args);
            }.bind(this));
        });
    };
});
