<?php

namespace App\Services;

use App\Clients\ProductApiClient;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    public function __construct(
        protected ProductApiClient $productApiClient
    ) {}

    public function getProducts(): array
    {
        $cacheKey = 'products.list';
        // dd(Cache::get('products.list'));

        try {

            $products = $this->productApiClient->getProducts();

            Cache::put($cacheKey, $products, now()->addMinutes(30));

            return $products;

        } catch (\Exception $e) {

            if (Cache::has($cacheKey)) {

                return Cache::get($cacheKey);
            }

            throw $e;
        }
    }

    public function getProductById(int $id): array
    {
        $cacheKey = "products.detail.{$id}";

        try {

            $product = $this->productApiClient->getProductById($id);

            Cache::put($cacheKey, $product, now()->addMinutes(30));

            return $product;

        } catch (\Exception $e) {

            if (Cache::has($cacheKey)) {

                return Cache::get($cacheKey);
            }

            throw $e;
        }
    }

    public function findById(int|string $id): array
    {
        $products = $this->getProducts();

        return collect($products)
            ->firstWhere('id', $id);
    }

}