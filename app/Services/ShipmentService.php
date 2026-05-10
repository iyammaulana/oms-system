<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Interfaces\ShipmentRepositoryInterface;
use App\Models\Order;
use App\Models\Shipment;
use App\Clients\ShippingApiClient;
use Illuminate\Support\Str;

class ShipmentService
{
    public function __construct(
        protected ShipmentRepositoryInterface $shipmentRepository,
        protected ShippingApiClient $shippingApiClient
    ) {}

    public function create(Order $order): Shipment
    {
        return $this->shipmentRepository->create([

            'order_id' => $order->id,

            'courier' => 'JNE',

            'service' => 'REG',

            'tracking_number' => $this->generateTrackingNumber(),

            'shipping_cost' => $order->shipping_cost,

            'status' => ShipmentStatus::PENDING,

            'payload' => [
                'note' => 'Mock shipment created'
            ],
        ]);
    }

    private function generateTrackingNumber(): string
    {
        return 'RESI-' . now()->format('YmdHis') . '-' . Str::random(5);
    }

   public function calculateShippingCost(
        string $destinationCity,
        int $weight
    ): int
    {
        $response = $this->shippingApiClient
            ->calculateShippingCost(

                destinationCity: $destinationCity,
                weight: $weight
            );

        return $response['cost'];
    }
}