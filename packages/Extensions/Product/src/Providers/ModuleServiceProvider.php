<?php

namespace Extensions\Product\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Product\Models\Product::class,
        \Extensions\Product\Models\ProductAttributeValue::class,
        \Extensions\Product\Models\ProductBundleOption::class,
        \Extensions\Product\Models\ProductBundleOptionProduct::class,
        \Extensions\Product\Models\ProductBundleOptionTranslation::class,
        \Extensions\Product\Models\ProductCustomerGroupPrice::class,
        \Extensions\Product\Models\ProductCustomizableOption::class,
        \Extensions\Product\Models\ProductCustomizableOptionPrice::class,
        \Extensions\Product\Models\ProductCustomizableOptionTranslation::class,
        \Extensions\Product\Models\ProductDownloadableLink::class,
        \Extensions\Product\Models\ProductDownloadableSample::class,
        \Extensions\Product\Models\ProductFlat::class,
        \Extensions\Product\Models\ProductGroupedProduct::class,
        \Extensions\Product\Models\ProductImage::class,
        \Extensions\Product\Models\ProductInventory::class,
        \Extensions\Product\Models\ProductInventoryIndex::class,
        \Extensions\Product\Models\ProductOrderedInventory::class,
        \Extensions\Product\Models\ProductPriceIndex::class,
        \Extensions\Product\Models\ProductReview::class,
        \Extensions\Product\Models\ProductReviewAttachment::class,
        \Extensions\Product\Models\ProductSalableInventory::class,
        \Extensions\Product\Models\ProductVideo::class,
    ];
}
