<?php

namespace Extensions\Admin\Http\Controllers\Catalog\Product;

use Illuminate\Http\JsonResponse;
use Extensions\Admin\Http\Controllers\Controller;
use Extensions\Product\Helpers\BundleOption;
use Extensions\Product\Repositories\ProductRepository;

class BundleController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected BundleOption $bundleOptionHelper
    ) {}

    /**
     * Returns the compare items of the customer.
     */
    public function options(int $id): JsonResponse
    {
        $product = $this->productRepository->findOrFail($id);

        return new JsonResponse([
            'data' => $this->bundleOptionHelper->getBundleConfig($product),
        ]);
    }
}
