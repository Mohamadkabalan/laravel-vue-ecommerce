<?php

return [
    /**
     * Application service providers.
     */
    App\Providers\AppServiceProvider::class,

    /**
     * Extensions's service providers.
     */
    Extensions\Admin\Providers\AdminServiceProvider::class,
    Extensions\Attribute\Providers\AttributeServiceProvider::class,
    Extensions\BookingProduct\Providers\BookingProductServiceProvider::class,
    Extensions\CMS\Providers\CMSServiceProvider::class,
    Extensions\CartRule\Providers\CartRuleServiceProvider::class,
    Extensions\CatalogRule\Providers\CatalogRuleServiceProvider::class,
    Extensions\Category\Providers\CategoryServiceProvider::class,
    Extensions\Checkout\Providers\CheckoutServiceProvider::class,
    Extensions\Core\Providers\CoreServiceProvider::class,
    Extensions\Core\Providers\EnvValidatorServiceProvider::class,
    Extensions\Customer\Providers\CustomerServiceProvider::class,
    Extensions\DataGrid\Providers\DataGridServiceProvider::class,
    Extensions\DataTransfer\Providers\DataTransferServiceProvider::class,
    Extensions\DebugBar\Providers\DebugBarServiceProvider::class,
    Extensions\FPC\Providers\FPCServiceProvider::class,
    Extensions\GDPR\Providers\GDPRServiceProvider::class,
    Extensions\Installer\Providers\InstallerServiceProvider::class,
    Extensions\Inventory\Providers\InventoryServiceProvider::class,
    Extensions\MagicAI\Providers\MagicAIServiceProvider::class,
    Extensions\Marketing\Providers\MarketingServiceProvider::class,
    Extensions\Notification\Providers\NotificationServiceProvider::class,
    Extensions\Payment\Providers\PaymentServiceProvider::class,
    Extensions\Paypal\Providers\PaypalServiceProvider::class,
    Extensions\Product\Providers\ProductServiceProvider::class,
    Extensions\Rule\Providers\RuleServiceProvider::class,
    Extensions\Sales\Providers\SalesServiceProvider::class,
    Extensions\Shipping\Providers\ShippingServiceProvider::class,
    Extensions\Shop\Providers\ShopServiceProvider::class,
    Extensions\Sitemap\Providers\SitemapServiceProvider::class,
    Extensions\SocialLogin\Providers\SocialLoginServiceProvider::class,
    Extensions\SocialShare\Providers\SocialShareServiceProvider::class,
    Extensions\Tax\Providers\TaxServiceProvider::class,
    Extensions\Theme\Providers\ThemeServiceProvider::class,
    Extensions\User\Providers\UserServiceProvider::class,
];
