<?php

namespace Extensions\Shop\Tests;

use Tests\TestCase;
use Extensions\Core\Tests\Concerns\CoreAssertions;
use Extensions\Shop\Tests\Concerns\ShopTestBench;

class ShopTestCase extends TestCase
{
    use CoreAssertions, ShopTestBench;
}
