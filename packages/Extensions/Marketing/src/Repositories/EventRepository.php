<?php

namespace Extensions\Marketing\Repositories;

use Extensions\Core\Eloquent\Repository;

class EventRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Marketing\Contracts\Event';
    }
}
