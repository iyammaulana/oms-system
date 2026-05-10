<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Events\OrderProcessingStarted;
use App\Services\ShipmentService;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateShipmentListener implements ShouldQueue
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    public function handle(
    OrderProcessingStarted $event
    ): void
    {
        if ($event->order->shipment) {
            return;
        }

        $this->shipmentService->create(
            $event->order
        );

        $event->order->update([

            'status' => OrderStatus::PROCESSING,
        ]);
    }
}