<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\PaymentService;
use App\Services\ShipmentService;
use App\Events\OrderProcessingStarted;
use App\Events\OrderShipped;
use App\Events\OrderCompleted;
use App\Interfaces\PaymentRepositoryInterface;


class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository,
        protected ProductService $productService,
        protected PaymentService $paymentService,
        protected ShipmentService $shipmentService,
        protected PaymentRepositoryInterface $paymentRepository,
    ) {}

    public function create(array $data): Order
    {
        $existingOrder = $this->orderRepository
            ->findByIdempotencyKey($data['idempotency_key']);

        if ($existingOrder) {
            return $existingOrder;
        }

        return DB::transaction(function () use ($data) {

            $items = collect($data['items'])->map(function ($item) {

                $product = $this->productService
                    ->getProductById($item['product_id']);

                return [
                    'product_id' => $product['id'],

                    'product_title' => $product['title'],

                    'product_price' => $product['price'],

                    'qty' => $item['qty'],

                    'subtotal' => $product['price'] * $item['qty'],
                ];
            })->toArray();

            $subtotal = collect($items)->sum('subtotal');

            $weight       = rand(500, 2000);
            $shippingCost = $this->shipmentService
            ->calculateShippingCost($data['destination_city'],$weight);

            $grandTotal = $subtotal + $shippingCost;

            $order = $this->orderRepository->create([
                'order_number' => $this->generateOrderNumber(),

                'idempotency_key' => $data['idempotency_key'],

                'status' => OrderStatus::CREATED,

                'subtotal' => $subtotal,

                'destination_city' => $data['destination_city'],

                'shipping_cost' => $shippingCost,

                'grand_total' => $grandTotal,

                'customer_name' => $data['customer_name'],

                'customer_email' => $data['customer_email'],
            ]);

            $this->orderRepository->createItems($order, $items);

            return $order->load('items', 'payment');
        });
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('YmdHis') . '-' . Str::random(5);
    }

    public function findById(string $id): ?Order
    {
        return $this->orderRepository->findById($id);
    }

  
    public function updateLifecycleStatus(
        string $paymentReference,
        string $status
    ): void
    {
        $payment = $this->paymentRepository
            ->findByReference($paymentReference);

        if (!$payment) {
            throw new \Exception('Payment not found');
        }

        $order = $payment->order;

        $this->validateLifecycleTransition(
            $order,
            $status
        );

        switch ($status) {

            case 'PROCESSING':

                event(new OrderProcessingStarted($order));

                break;

           case 'SHIPPED':

            if (!$order->shipment) {

                throw new \Exception(
                    'Shipment not found'
                );
            }

            event(new OrderShipped($order));

            break;

            case 'COMPLETED':

                event(new OrderCompleted($order));

                break;
        }
    }

    private function validateLifecycleTransition(
        Order $order,
        string $nextStatus
    ): void
    {
        $allowedTransitions = [

            OrderStatus::PAID->value => [

                OrderStatus::PROCESSING->value,
            ],

            OrderStatus::PROCESSING->value => [

                OrderStatus::SHIPPED->value,
            ],

            OrderStatus::SHIPPED->value => [

                OrderStatus::COMPLETED->value,
            ],
        ];

        $currentStatus = $order->status->value;

        $allowed = $allowedTransitions[
            $currentStatus
        ] ?? [];

        if (!in_array($nextStatus, $allowed)) {

            throw new \Exception(

                "Invalid lifecycle transition from {$currentStatus} to {$nextStatus}"
            );
        }
    }


}