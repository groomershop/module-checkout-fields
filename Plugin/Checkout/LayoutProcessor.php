<?php

declare(strict_types=1);

namespace GroomerShop\CheckoutFields\Plugin\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessor as BaseLayoutProcessor;

class LayoutProcessor
{
    public function afterProcess(BaseLayoutProcessor $subject, array $jsLayout): array
    {
        $paymentStep = &$jsLayout['components']['checkout']['children']['steps']['children']['billing-step'];

        if (!isset($paymentStep['children']['payment']['children']['beforeMethods'])) {
            $paymentStep['children']['payment']['children']['beforeMethods'] = [
                'component' => 'uiComponent',
                'displayArea' => 'beforeMethods',
                'children' => [],
            ];
        }

        $paymentStep['children']['payment']['children']['beforeMethods']['children']['groomershop-checkout-fields'] = [
            'component' => 'GroomerShop_CheckoutFields/js/view/checkout/checkout-fields',
            'config' => [
                'template' => 'GroomerShop_CheckoutFields/checkout/checkout-fields',
            ],
            'displayArea' => 'beforeMethods',
            'sortOrder' => 5,
        ];

        return $jsLayout;
    }
}
