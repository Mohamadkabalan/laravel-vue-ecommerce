<?php

namespace Extensions\DataTransfer\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\DataTransfer\Contracts\ImportBatch;

class ImportBatchRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ImportBatch::class;
    }
}
