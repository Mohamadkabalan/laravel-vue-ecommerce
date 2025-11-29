<?php

namespace Extensions\Attribute\Repositories;

use Extensions\Core\Eloquent\Repository;

class AttributeGroupRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Attribute\Contracts\AttributeGroup';
    }
}
