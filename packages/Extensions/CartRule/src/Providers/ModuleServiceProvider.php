<?php

namespace Extensions\CartRule\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\CartRule\Models\CartRule::class,
        \Extensions\CartRule\Models\CartRuleCoupon::class,
        \Extensions\CartRule\Models\CartRuleCouponUsage::class,
        \Extensions\CartRule\Models\CartRuleCustomer::class,
        \Extensions\CartRule\Models\CartRuleTranslation::class,
    ];
}
