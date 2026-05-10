<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Events\OrderShipped;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateShipmentShippedListener 
{
    public function handle(
        OrderShipped $event
    ): void
    {
        $event->order->shipment?->update([

            'status' => ShipmentStatus::SHIPPED,
        ]);

        $event->order->update([

            'status' => OrderStatus::SHIPPED,
        ]);
    }
}