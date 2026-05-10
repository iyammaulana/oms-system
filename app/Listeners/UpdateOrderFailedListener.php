<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Events\PaymentFailed;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateOrderFailedListener 
{
    public function handle(PaymentFailed $event): void
    {
        $event->payment->order->update([

            'status' => OrderStatus::FAILED,
        ]);
    }
}