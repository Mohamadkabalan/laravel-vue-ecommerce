<?php

namespace Extensions\BookingProduct\Repositories;

use Extensions\BookingProduct\Contracts\BookingProductTableSlot;
use Extensions\Core\Eloquent\Repository;

class BookingProductTableSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductTableSlot::class;
    }
}
