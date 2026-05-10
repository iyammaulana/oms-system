<x-app-layout>

    <div class="py-12">

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <h1 class="text-2xl font-bold mb-6">
                    Order Draft
                </h1>

                @if(count($cart) > 0)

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

                            @php
                                $grandTotal = 0;
                            @endphp

                            @foreach($cart as $item)

                                @php
                                    $subtotal = $item['price'] * $item['qty'];

                                    $grandTotal += $subtotal;
                                @endphp

                                <tr class="border-b">

                                    <td class="py-4">
                                        {{ $item['title'] }}
                                    </td>

                                    <td class="py-4">
                                        $ {{ $item['price'] }}
                                    </td>

                                    <td class="py-4">
                                        {{ $item['qty'] }}
                                    </td>

                                    <td class="py-4">
                                        $ {{ number_format($subtotal, 2) }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                    <div class="mt-6 text-right">

                        <h2 class="text-xl font-bold">

                            Grand Total:
                            $ {{ number_format($grandTotal, 2) }}

                        </h2>

                    </div>

                    <form
                        action="{{ route('orders.store') }}"
                        method="POST"
                        class="mt-6"
                    >
                        @csrf

                        <input
                            type="hidden"
                            name="idempotency_key"
                            value="{{ uniqid() }}"
                        >

                        <input
                            type="hidden"
                            name="customer_name"
                            value="Iyam"
                        >

                        <input
                            type="hidden"
                            name="customer_email"
                            value="iyam@mail.com"
                        >

                        @foreach($cart as $index => $item)

                            <input
                                type="hidden"
                                name="items[{{ $index }}][product_id]"
                                value="{{ $item['product_id'] }}"
                            >

                            <input
                                type="hidden"
                                name="items[{{ $index }}][qty]"
                                value="{{ $item['qty'] }}"
                            >

                        @endforeach
                        <div class="mt-6">

                            <label class="block text-sm font-medium mb-2">

                                Destination City

                            </label>

                            <select
                                name="destination_city"
                                required
                                class="w-full border rounded px-4 py-3"
                            >

                                <option value="">
                                    Select Destination City
                                </option>

                                <option value="Jakarta">
                                    Jakarta
                                </option>

                                <option value="Bandung">
                                    Bandung
                                </option>

                                <option value="Surabaya">
                                    Surabaya
                                </option>

                                <option value="Yogyakarta">
                                    Yogyakarta
                                </option>

                                <option value="Medan">
                                    Medan
                                </option>

                            </select>

                        </div>
                        <div class="flex justify-end">

                            <button
                                type="submit"
                                class="bg-blue-500 text-white px-6 py-3 rounded"
                            >
                                Create Order
                            </button>

                        </div>

                    </form>

                @else

                    <p>
                        No items in order draft.
                    </p>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>