<?php

namespace Extensions\Tax\Repositories;

use Extensions\Core\Eloquent\Repository;

class TaxRateRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Tax\Contracts\TaxRate';
    }
}
