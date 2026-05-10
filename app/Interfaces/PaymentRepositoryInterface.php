<?php

namespace App\Interfaces;

use App\Models\Payment;

interface PaymentRepositoryInterface
{
    public function create(array $data): Payment;
    public function findByReference(string $reference): ?Payment;
    public function update(Payment $payment, array $data): bool;
}