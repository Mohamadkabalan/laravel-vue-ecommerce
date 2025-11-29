<?php

namespace Extensions\Customer\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\Customer\Contracts\Wishlist;

class WishlistRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Wishlist::class;
    }
}
