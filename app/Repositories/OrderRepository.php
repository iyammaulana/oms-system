<?php

namespace App\Repositories;

use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function findById(int $id): ?Order
    {
        return Order::with([
            'items',
            'payment',
            'shipment',
        ])->find($id);
    }

    public function findByIdempotencyKey(string $key): ?Order
    {
        return Order::where('idempotency_key', $key)->first();
    }

    public function update(Order $order, array $data): bool
    {
        return $order->update($data);
    }

    public function createItems(Order $order, array $items): void
    {
        $order->items()->createMany($items);
    }
}