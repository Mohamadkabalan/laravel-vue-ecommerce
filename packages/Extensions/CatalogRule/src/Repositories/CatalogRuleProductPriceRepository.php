<?php

namespace Extensions\CatalogRule\Repositories;

use Extensions\Core\Eloquent\Repository;

class CatalogRuleProductPriceRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return 'Extensions\CatalogRule\Contracts\CatalogRuleProductPrice';
    }
}
