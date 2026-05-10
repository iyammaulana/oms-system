<?php

namespace App\Repositories;

use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Payment;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function findByReference(string $reference): ?Payment
    {
        return Payment::where(
            'payment_reference',
            $reference
        )->first();
    }

    public function update(Payment $payment, array $data): bool
    {
        return $payment->update($data);
    }
}