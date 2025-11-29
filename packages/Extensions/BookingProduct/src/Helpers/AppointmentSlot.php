<?php

namespace Extensions\BookingProduct\Helpers;

class AppointmentSlot extends Booking
{
    /**
     * @param  \Extensions\BookingProduct\Contracts\BookingProduct  $bookingProduct
     */
    public function haveSufficientQuantity(int $qty, $bookingProduct): bool
    {
        return true;
    }
}
