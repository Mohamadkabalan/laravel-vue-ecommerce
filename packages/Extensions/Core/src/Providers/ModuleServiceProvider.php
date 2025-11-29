<?php

namespace Extensions\Core\Providers;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Core\Models\Channel::class,
        \Extensions\Core\Models\CoreConfig::class,
        \Extensions\Core\Models\Country::class,
        \Extensions\Core\Models\CountryState::class,
        \Extensions\Core\Models\CountryStateTranslation::class,
        \Extensions\Core\Models\CountryTranslation::class,
        \Extensions\Core\Models\Currency::class,
        \Extensions\Core\Models\CurrencyExchangeRate::class,
        \Extensions\Core\Models\Locale::class,
        \Extensions\Core\Models\SubscribersList::class,
        \Extensions\Core\Models\Visit::class,
    ];
}
