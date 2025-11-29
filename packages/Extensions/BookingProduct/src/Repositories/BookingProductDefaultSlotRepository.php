<?php

namespace Extensions\BookingProduct\Repositories;

use Extensions\BookingProduct\Contracts\BookingProductDefaultSlot;
use Extensions\Core\Eloquent\Repository;

class BookingProductDefaultSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductDefaultSlot::class;
    }
}
