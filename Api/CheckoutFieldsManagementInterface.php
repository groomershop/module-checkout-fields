<?php

declare(strict_types=1);

namespace GroomerShop\CheckoutFields\Api;

interface CheckoutFieldsManagementInterface
{
    /**
     * Save checkout fields for the current logged-in customer's quote.
     *
     * @param string $comments
     * @param string $document
     * @param string $pickupPointId
     * @param string $pickupPointName
     * @return bool
     */
    public function saveForCurrentCustomer(
        string $comments = '',
        string $document = '',
        string $pickupPointId = '',
        string $pickupPointName = ''
    ): bool;

    /**
     * Save checkout fields for a guest quote identified by masked cart ID.
     *
     * @param string $cartId Masked quote ID
     * @param string $comments
     * @param string $document
     * @param string $pickupPointId
     * @param string $pickupPointName
     * @return bool
     */
    public function saveForGuest(
        string $cartId,
        string $comments = '',
        string $document = '',
        string $pickupPointId = '',
        string $pickupPointName = ''
    ): bool;
}
