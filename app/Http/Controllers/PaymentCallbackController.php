<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use App\Http\Controllers\Enum;

class PaymentCallbackController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function handle(Request $request)
    {
        $validated = $request->validate([

            'payment_reference' => 'required|string',
            'status' => 'required|in:SUCCESS,FAILED',
        ]);

        $payment = $this->paymentService
            ->processPaymentCallback($validated['payment_reference'],$validated['status']);

        return response()->json([
            'success' => true,

            'message' => 'Payment updated successfully',

            'data' => $payment,
        ]);

        // return redirect()->back();
    }
}