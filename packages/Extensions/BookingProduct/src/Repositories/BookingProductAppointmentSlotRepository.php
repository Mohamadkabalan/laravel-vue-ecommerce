<?php

namespace Extensions\BookingProduct\Repositories;

use Extensions\BookingProduct\Contracts\BookingProductAppointmentSlot;
use Extensions\Core\Eloquent\Repository;

class BookingProductAppointmentSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductAppointmentSlot::class;
    }
}
