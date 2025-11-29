<?php

namespace Extensions\BookingProduct\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\BookingProduct\Models\BookingProduct::class,
        \Extensions\BookingProduct\Models\BookingProductDefaultSlot::class,
        \Extensions\BookingProduct\Models\BookingProductAppointmentSlot::class,
        \Extensions\BookingProduct\Models\BookingProductEventTicket::class,
        \Extensions\BookingProduct\Models\BookingProductEventTicketTranslation::class,
        \Extensions\BookingProduct\Models\BookingProductRentalSlot::class,
        \Extensions\BookingProduct\Models\BookingProductTableSlot::class,
        \Extensions\BookingProduct\Models\Booking::class,
    ];
}
