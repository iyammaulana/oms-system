<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Events\PaymentPaid;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateOrderPaidListener
{
    public function handle(PaymentPaid $event): void
    {
        $event->payment->order->update([

            'status' => OrderStatus::PAID,
        ]);
    }
}