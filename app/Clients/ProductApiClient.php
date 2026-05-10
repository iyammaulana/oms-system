<?php

namespace App\Clients;

use App\Models\ApiLog;
use Illuminate\Support\Facades\Http;

class ProductApiClient
{
    public function getProducts(): array
    {
        $endpoint = 'https://fakestoreapi.com/products';

        try {

            $response = Http::timeout(10)->get($endpoint);

            ApiLog::create([
                'service_name' => 'FakeStoreAPI',

                'endpoint' => $endpoint,

                'request_payload' => null,

                'response_payload' => $response->json(),

                'status_code' => $response->status(),

                'is_success' => $response->successful(),
            ]);

            return $response->json();

        } catch (\Exception $e) {

            ApiLog::create([
                'service_name' => 'FakeStoreAPI',

                'endpoint' => $endpoint,

                'request_payload' => null,

                'response_payload' => null,

                'status_code' => 500,

                'is_success' => false,

                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function getProductById(int $id): array
    {
        $endpoint = "https://fakestoreapi.com/products/{$id}";

        try {

            $response = Http::timeout(10)->get($endpoint);

            ApiLog::create([
                'service_name' => 'FakeStoreAPI',

                'endpoint' => $endpoint,

                'request_payload' => null,

                'response_payload' => $response->json(),

                'status_code' => $response->status(),

                'is_success' => $response->successful(),
            ]);

            return $response->json();

        } catch (\Exception $e) {

            ApiLog::create([
                'service_name' => 'FakeStoreAPI',

                'endpoint' => $endpoint,

                'request_payload' => null,

                'response_payload' => null,

                'status_code' => 500,

                'is_success' => false,

                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
    
}