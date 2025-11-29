<?php

namespace Extensions\Sales\Repositories;

use Extensions\Core\Eloquent\Repository;

class OrderCommentRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Sales\Contracts\OrderComment';
    }
}
