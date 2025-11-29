<?php

namespace Extensions\Customer\Facades;

use Illuminate\Support\Facades\Facade;
use Extensions\Customer\Captcha as BaseCaptcha;

class Captcha extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseCaptcha::class;
    }
}
