<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Events\OrderCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateOrderCompletedListener
{
    public function handle(
        OrderCompleted $event
    ): void
    {
        $event->order->update([

            'status' => OrderStatus::COMPLETED,
        ]);

        $event->order->shipment?->update([

            'status' => ShipmentStatus::DELIVERED,
        ]);
    }
}