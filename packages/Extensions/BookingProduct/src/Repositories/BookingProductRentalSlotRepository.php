<?php

namespace Extensions\BookingProduct\Repositories;

use Extensions\BookingProduct\Contracts\BookingProductRentalSlot;
use Extensions\Core\Eloquent\Repository;

class BookingProductRentalSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductRentalSlot::class;
    }
}
