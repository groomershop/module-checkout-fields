<?php

declare(strict_types=1);

namespace GroomerShop\CheckoutFields\Model;

use GroomerShop\CheckoutFields\Api\CheckoutFieldsManagementInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteIdMaskFactory;

class CheckoutFieldsManagement implements CheckoutFieldsManagementInterface
{
    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly CartRepositoryInterface $cartRepository,
        private readonly QuoteIdMaskFactory $quoteIdMaskFactory
    ) {
    }

    public function saveForCurrentCustomer(
        string $comments = '',
        string $document = '',
        string $pickupPointId = '',
        string $pickupPointName = ''
    ): bool {
        $quote = $this->checkoutSession->getQuote();
        return $this->saveFields($quote, $comments, $document, $pickupPointId, $pickupPointName);
    }

    public function saveForGuest(
        string $cartId,
        string $comments = '',
        string $document = '',
        string $pickupPointId = '',
        string $pickupPointName = ''
    ): bool {
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'masked_id');
        $quote = $this->cartRepository->get((int) $quoteIdMask->getQuoteId());
        return $this->saveFields($quote, $comments, $document, $pickupPointId, $pickupPointName);
    }

    private function saveFields(
        $quote,
        string $comments,
        string $document,
        string $pickupPointId,
        string $pickupPointName
    ): bool {
        $quote->setData('checkout_comments', $comments);
        $quote->setData('checkout_document', $document);
        $quote->setData('checkout_pickup_point_id', $pickupPointId);
        $quote->setData('checkout_pickup_point_name', $pickupPointName);
        $this->cartRepository->save($quote);
        return true;
    }
}
