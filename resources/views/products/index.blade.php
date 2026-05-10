<x-app-layout>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6 flex justify-end">

                <a
                    href="{{ route('cart.index') }}"
                    class="bg-green-500 text-white px-4 py-2 rounded"
                >
                    View Order
                    ({{ count(session('cart', [])) }})
                </a>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @foreach($products as $product)

                    <div class="border rounded-lg p-4 bg-white shadow flex flex-col">

                        <img
                            src="{{ $product['image'] }}"
                            class="h-40 mx-auto object-contain"
                        >

                        <h2 class="font-bold mt-4 min-h-[48px]">
                            {{ $product['title'] }}
                        </h2>

                        <p class="text-green-600 font-bold mt-2">
                            $ {{ $product['price'] }}
                        </p>

                        <form
                            class="mt-auto pt-4"
                            action="{{ route('cart.add') }}"
                            method="POST"
                            class="mt-4"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="product_id"
                                value="{{ $product['id'] }}"
                            >

                            <div class="mb-3">

                                <label class="block text-sm mb-1">
                                    Qty
                                </label>

                                <input
                                    type="number"
                                    name="qty"
                                    value="1"
                                    min="1"
                                    class="w-full border rounded px-3 py-2"
                                >

                            </div>

                            <button
                                type="submit"
                                class="bg-blue-500 text-white px-4 py-2 rounded w-full"
                            >
                                Add To Order
                            </button>

                        </form>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</x-app-layout>