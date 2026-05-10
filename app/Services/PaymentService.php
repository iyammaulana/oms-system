<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;
use App\Enums\OrderStatus;
use Carbon\Carbon;
use App\Events\PaymentPaid;

class PaymentService
{
    public function __construct(
        protected PaymentRepositoryInterface $paymentRepository
    ) {}

    // public function create(Order $order): Payment
    // {
    //     return $this->paymentRepository->create([

    //         'order_id' => $order->id,

    //         'payment_reference' => $this->generatePaymentReference(),

    //         'status' => PaymentStatus::PENDING,

    //         'amount' => $order->grand_total,

    //         'payload' => [
    //             'note' => 'Mock payment gateway response'
    //         ],
    //     ]);
    // }

    private function generatePaymentReference(): string
    {
        return 'PAY-' . now()->format('YmdHis') . '-' . Str::random(5);
    }

    // public function markAsPaid(string $paymentReference): Payment
    // {
    //     $payment = $this->paymentRepository
    //         ->findByReference($paymentReference);

    //     if (!$payment) {
    //         throw new \Exception('Payment not found');
    //     }

    //     $this->paymentRepository->update($payment, [
    //         'status' => PaymentStatus::SUCCESS,

    //         'paid_at' => Carbon::now(),
    //     ]);

    //     $payment->order->update([
    //         'status' => OrderStatus::PAID,
    //     ]);

    //     event(new PaymentPaid($payment));
    //     return $payment->fresh();
    // }

    public function generatePaymentRequest(Order $order): Payment
    {
        $payment = $this->paymentRepository->create([

            'order_id' => $order->id,

            'payment_reference' =>  $this->generatePaymentReference(),

            'amount' => $order->grand_total,

            'status' => PaymentStatus::PENDING,

            'payload' => [

                'note' => 'Mock PG payment request generated',

            ],
        ]);

        $order->update([
            'status' => OrderStatus::PENDING_PAYMENT,
        ]);

        return $payment;
    }

    public function processPaymentCallback(
        string $paymentReference,
        string $status
    ): Payment
    {
        $payment = $this->paymentRepository
            ->findByReference($paymentReference);

        if (!$payment) {
            throw new \Exception('Payment not found');
        }
       if (
            in_array(

                $payment->status,

                [
                    PaymentStatus::SUCCESS,
                    PaymentStatus::FAILED,
                ]
            )
        ) {
            return $payment;
        }

        switch ($status) {

            case 'SUCCESS':

                $this->paymentRepository->update($payment, [

                    'status' => PaymentStatus::SUCCESS,

                    'paid_at' => Carbon::now(),
                ]);

                event(new PaymentPaid($payment));

                break;

            case 'FAILED':

                $this->paymentRepository->update($payment, [

                    'status' => PaymentStatus::FAILED,

                    'paid_at' => Carbon::now(),
                ]);

                event(new PaymentFailed($payment));

                break;

            default:

                throw new \Exception('Invalid payment status');
        }

        return $payment->fresh();
    }
}