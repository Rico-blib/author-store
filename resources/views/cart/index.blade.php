@extends('layouts.public')

@section('content')
    <section class="relative bg-gradient-to-br from-indigo-50 to-blue-100 py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-3xl font-bold mb-6">Your Cart</h1>

            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($items->isEmpty())
                <p>Your cart is empty.</p>
            @else
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <!-- Make table horizontally scrollable on small screens -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left">Item</th>
                                    <th class="px-4 py-3 text-center">Qty</th>
                                    <th class="px-4 py-3 text-center">Price</th>
                                    <th class="px-4 py-3 text-center">Total</th>
                                    <th class="px-4 py-3 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $row)
                                    <tr class="border-t">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center space-x-4">
                                                @if ($row['book']->cover_path)
                                                    <img src="{{ asset('storage/' . $row['book']->cover_path) }}"
                                                        class="w-12 h-16 object-cover rounded flex-shrink-0">
                                                @endif
                                                <a href="{{ route('books.show', $row['book']->slug) }}"
                                                    class="font-medium hover:underline">
                                                    {{ $row['book']->title }}
                                                </a>
                                            </div>
                                        </td>

                                        <!-- Qty -->
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center space-x-2">
                                                <form action="{{ route('cart.decrement', $row['book']->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button
                                                        class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">-</button>
                                                </form>

                                                <span class="font-medium">{{ $row['qty'] }}</span>

                                                <form action="{{ route('cart.increment', $row['book']->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button
                                                        class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
                                                </form>
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-center">Ksh {{ number_format($row['price'], 2) }}</td>
                                        <td class="px-4 py-3 text-center">Ksh {{ number_format($row['line_total'], 2) }}</td>

                                        <!-- Remove -->
                                        <td class="px-4 py-3 text-center">
                                            <form action="{{ route('cart.remove', $row['book']->id) }}" method="POST"
                                                onsubmit="return confirm('Remove this item?')">
                                                @csrf
                                                <button class="text-red-600 hover:underline">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="border-t bg-gray-50">
                                    <td colspan="3" class="px-4 py-3 text-right font-semibold">Total:</td>
                                    <td class="px-4 py-3 text-center font-bold">Ksh {{ number_format($total, 2) }}</td>
                                    <td class="px-4 py-3"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="mt-6 flex items-center space-x-3">
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear cart?')">
                        @csrf
                        <button class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Clear Cart
                        </button>
                    </form>

                    <a href="{{ route('checkout.index') }}"
                        class="bg-sky-700 text-white px-4 py-2 rounded hover:bg-sky-900">
                        Proceed to Checkout
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
