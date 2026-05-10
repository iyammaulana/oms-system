<?php

namespace App\Listeners;

use App\Events\PaymentPaid;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPaymentEmailListener implements ShouldQueue
{
    public function handle(PaymentPaid $event): void
    {
        Log::info('Send payment email simulation', [

            'order_number' => $event->payment->order->order_number,

            'customer_email' => $event->payment->order->customer_email,

            'status' => $event->payment->order->status,
        ]);
    }
}