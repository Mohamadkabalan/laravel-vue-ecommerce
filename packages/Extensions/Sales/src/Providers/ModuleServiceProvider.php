<?php

namespace Extensions\Sales\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Sales\Models\DownloadableLinkPurchased::class,
        \Extensions\Sales\Models\Invoice::class,
        \Extensions\Sales\Models\InvoiceItem::class,
        \Extensions\Sales\Models\Order::class,
        \Extensions\Sales\Models\OrderAddress::class,
        \Extensions\Sales\Models\OrderComment::class,
        \Extensions\Sales\Models\OrderItem::class,
        \Extensions\Sales\Models\OrderPayment::class,
        \Extensions\Sales\Models\OrderTransaction::class,
        \Extensions\Sales\Models\Refund::class,
        \Extensions\Sales\Models\RefundItem::class,
        \Extensions\Sales\Models\Shipment::class,
        \Extensions\Sales\Models\ShipmentItem::class,
    ];
}
