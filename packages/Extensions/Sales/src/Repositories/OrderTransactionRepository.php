<?php

namespace Extensions\Sales\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\Sales\Contracts\OrderTransaction;

class OrderTransactionRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return OrderTransaction::class;
    }
}
