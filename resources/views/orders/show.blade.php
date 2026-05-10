<x-app-layout>

    <div class="py-12">

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">

                    <div>

                        <h1 class="text-2xl font-bold">
                            Order Detail
                        </h1>

                        <p class="text-gray-500 mt-1">
                            {{ $order->order_number }}
                        </p>

                    </div>

                    <div>

                        <span class="px-4 py-2 rounded text-white text-sm
                        
                            @if($order->status->value === 'CREATED')
                                bg-gray-500
                            @elseif($order->status->value === 'PENDING_PAYMENT')
                                bg-yellow-500
                            @elseif($order->status->value === 'PAID')
                                bg-green-500
                            @elseif($order->status->value === 'PROCESSING')
                                bg-blue-500
                            @elseif($order->status->value === 'SHIPPED')
                                bg-indigo-500
                            @elseif($order->status->value === 'COMPLETED')
                                bg-green-700
                            @else
                                bg-red-500
                            @endif
                        ">
                            {{ $order->status->value }}
                        </span>

                    </div>

                </div>

                <hr class="mb-6">

                <h2 class="text-xl font-bold mb-4">
                    Items
                </h2>

                <table class="w-full border-collapse">

                    <thead>

                        <tr class="border-b">

                            <th class="text-left py-3">
                                Product
                            </th>

                            <th class="text-left py-3">
                                Price
                            </th>

                            <th class="text-left py-3">
                                Qty
                            </th>

                            <th class="text-left py-3">
                                Subtotal
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($order->items as $item)

                            <tr class="border-b">

                                <td class="py-4">
                                    {{ $item->product_title }}
                                </td>

                                <td class="py-4">
                                    $ {{ number_format($item->product_price, 2) }}
                                </td>

                                <td class="py-4">
                                    {{ $item->qty }}
                                </td>

                                <td class="py-4">
                                    $ {{ number_format($item->subtotal, 2) }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

                <div class="mt-6 text-right">

                    <p class="text-lg">
                        Shipping Cost:
                        <strong>
                            $ {{ number_format($order->shipping_cost, 2) }}
                        </strong>
                    </p>

                    <h2 class="text-2xl font-bold mt-2">

                        Grand Total:
                        $ {{ number_format($order->grand_total, 2) }}

                    </h2>

                </div>

                @if(!$order->payment)

                    <div class="mt-8 flex justify-end">

                        <form
                            action="{{ route('orders.checkout', $order->id) }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="bg-green-500 text-white px-6 py-3 rounded"
                            >
                                Checkout
                            </button>

                        </form>

                    </div>

                @endif

                @if($order->payment)

                    <hr class="my-8">

                    <h2 class="text-xl font-bold mb-4">
                        Payment
                    </h2>

                    <div class="space-y-3">

                        <p>

                            <strong>Payment Reference:</strong>

                            {{ $order->payment->payment_reference }}

                        </p>

                        <p>

                            <strong>Payment Status:</strong>

                            <span class="px-3 py-1 rounded text-white text-sm

                                @if($order->payment->status->value === 'PENDING')
                                    bg-yellow-500
                                @elseif($order->payment->status->value === 'SUCCESS')
                                    bg-green-500
                                @else
                                    bg-red-500
                                @endif
                            ">

                                {{ $order->payment->status->value }}

                            </span>

                        </p>

                    </div>

                @endif

                @if($order->shipment)

                    <hr class="my-8">

                    <h2 class="text-xl font-bold mb-4">
                        Shipment
                    </h2>

                    <div class="space-y-3">

                        <p>

                            <strong>Courier:</strong>

                            {{ $order->shipment->courier }}

                        </p>

                        <p>

                            <strong>Service:</strong>

                            {{ $order->shipment->service }}

                        </p>

                        <p>

                            <strong>Tracking Number:</strong>

                            {{ $order->shipment->tracking_number }}

                        </p>

                        <p>

                            <strong>Shipment Status:</strong>

                            <span class="px-3 py-1 rounded text-white text-sm bg-blue-500">

                                {{ $order->shipment->status->value }}

                            </span>

                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>