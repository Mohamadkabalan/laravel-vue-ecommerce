<?php

namespace Extensions\MagicAI\Facades;

use Illuminate\Support\Facades\Facade;
use Extensions\MagicAI\MagicAI as BaseMagicAI;

class MagicAI extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseMagicAI::class;
    }
}
