<?php

namespace App\Clients;

use App\Models\ApiLog;
use Illuminate\Support\Facades\Http;


class ShippingApiClient
{
    public function calculateShippingCost(
        string $destinationCity,
        int $weight
    ): array
    {
        $endpoint = 'http://127.0.0.1:8001/mock/shipping/calculate';

        $payload = [

            'origin' => 'Jakarta',

            'destination' => $destinationCity,

            'weight' => $weight,

            'courier' => 'JNE',
        ];

        try {

            $response = Http::timeout(5)

                ->post($endpoint, $payload);

            ApiLog::create([

                'service_name' => 'MockShippingAPI',

                'endpoint' => $endpoint,

                'request_payload' => $payload,

                'response_payload' => $response->json(),

                'status_code' => $response->status(),

                'is_success' => $response->successful(),
            ]);

            if (!$response->successful()) {

                throw new \Exception(
                    'Shipping API request failed'
                );
            }

            return $response->json();

        } catch (\Throwable $e) {

            ApiLog::create([

                'service_name' => 'MockShippingAPI',

                'endpoint' => $endpoint,

                'request_payload' => $payload,

                'response_payload' => [

                    'error' => $e->getMessage(),
                ],

                'status_code' => 500,

                'is_success' => false,
            ]);

            return [

                'courier' => 'JNE',

                'service' => 'REG',

                'cost' => 10000,

                'etd' => 'fallback',
            ];
        }
    }
}