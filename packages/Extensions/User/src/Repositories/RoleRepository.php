<?php

namespace Extensions\User\Repositories;

use Extensions\Core\Eloquent\Repository;

class RoleRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\User\Contracts\Role';
    }
}
