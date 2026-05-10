<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;
use App\Services\PaymentService;
use App\Models\Order;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function store(Request $request)
    {
       $validated = $request->validate([

            'idempotency_key' => 'required|string',

            'customer_name' => 'required|string',

            'customer_email' => 'required|email',

            'destination_city' => 'required|string',

            'items' => 'required|array|min:1',

            'items.*.product_id' => 'required|integer',

            'items.*.qty' => 'required|integer|min:1',
        ]);

        $order = $this->orderService->create($validated);
        session()->forget('cart');

        return redirect()->route(
            'orders.show',
            $order->id
        );
        // return response()->json([
        //     'success' => true,
        //     'message' => 'Order created successfully',
        //     'data' => $order,
        // ]);
    }

   public function show(string $id)
    {
        $order = $this->orderService->findById($id);

        return view('orders.show', compact('order'));
    }

    public function checkout(
        string $id,
        PaymentService $paymentService
    )
    {
        $order = $this->orderService->findById($id);

        $paymentService->generatePaymentRequest($order);

        return redirect()->back();
    }

    public function updateOrder(Request $request)
    {
        $validated = $request->validate([

            'payment_reference' => 'required|string',

            'status' => 'required|in:PROCESSING,SHIPPED,COMPLETED',
        ]);

        $this->orderService->updateLifecycleStatus(

            $validated['payment_reference'],
            $validated['status']
        );

        return response()->json([

            'success' => true,
        ]);
    }

}