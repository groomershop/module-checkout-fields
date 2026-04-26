<?php

declare(strict_types=1);

namespace GroomerShop\CheckoutFields\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;
use Magento\Quote\Model\Quote;

class SaveOrderBeforeSubmit implements ObserverInterface
{
    private const FIELDS = [
        'checkout_comments',
        'checkout_document',
        'checkout_pickup_point_id',
        'checkout_pickup_point_name',
    ];

    public function execute(Observer $observer): void
    {
        /** @var Order $order */
        $order = $observer->getEvent()->getData('order');
        /** @var Quote $quote */
        $quote = $observer->getEvent()->getData('quote');

        foreach (self::FIELDS as $field) {
            $order->setData($field, $quote->getData($field));
        }
    }
}
