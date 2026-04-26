<?php

declare(strict_types=1);

namespace GroomerShop\CheckoutFields\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Document implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => '', 'label' => ''],
            ['value' => 'receipt', 'label' => __('Receipt')],
            ['value' => 'invoice', 'label' => __('Invoice')],
        ];
    }
}
