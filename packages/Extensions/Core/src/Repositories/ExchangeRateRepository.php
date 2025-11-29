<?php

namespace Extensions\Core\Repositories;

use Extensions\Core\Eloquent\Repository;

class ExchangeRateRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Core\Contracts\CurrencyExchangeRate';
    }
}
