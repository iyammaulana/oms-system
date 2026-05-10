<?php

namespace App\Interfaces;

use App\Models\Order;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;

    public function findById(int $id): ?Order;

    public function findByIdempotencyKey(string $key): ?Order;

    public function update(Order $order, array $data): bool;

    public function createItems(Order $order, array $items): void;
}