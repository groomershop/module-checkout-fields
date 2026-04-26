define(['ko'], function (ko) {
    'use strict';

    return {
        comments: ko.observable(''),
        document: ko.observable(''),
        pickupPointId: ko.observable(''),
        pickupPointName: ko.observable(''),

        getFields: function () {
            return {
                comments: this.comments(),
                document: this.document(),
                pickupPointId: this.pickupPointId(),
                pickupPointName: this.pickupPointName()
            };
        }
    };
});
