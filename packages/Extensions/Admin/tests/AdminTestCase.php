<?php

namespace Extensions\Admin\Tests;

use Tests\TestCase;
use Extensions\Admin\Tests\Concerns\AdminTestBench;
use Extensions\Core\Tests\Concerns\CoreAssertions;

class AdminTestCase extends TestCase
{
    use AdminTestBench, CoreAssertions;
}
