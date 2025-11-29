<?php

namespace Extensions\Sales\Repositories;

use Extensions\Core\Eloquent\Repository;

/**
 * Order Address Repository
 *
 * @author    Mohamad Kabalan <mkabalane@gmail.com>
 * @copyright 2018 Extensions Software Pvt Ltd (http://www.extensions.com)
 */
class OrderAddressRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Sales\Contracts\OrderAddress';
    }
}
