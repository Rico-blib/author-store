<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Order #{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-6 px-6 space-y-6">

        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Summary --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white shadow rounded-lg p-4">
                <h3 class="font-semibold mb-2">Customer</h3>
                <div class="text-sm">
                    <div class="font-medium">{{ $order->name }}</div>
                    <div>{{ $order->email }}</div>
                    <div>{{ $order->phone }}</div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-4">
                <h3 class="font-semibold mb-2">Shipping Address</h3>
                <div class="text-sm">
                    <div>{{ $order->street_address }}</div>
                    <div>{{ $order->town }}, {{ $order->county }}</div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-4">
                <h3 class="font-semibold mb-2">Payment</h3>
                <div class="text-sm">
                    <div>Method: <span class="font-medium uppercase">{{ $order->payment_method }}</span></div>
                    @if ($order->payment_method === 'mpesa' && $order->mpesa_code)
                        <div>MPESA Code: <span class="font-mono">{{ $order->mpesa_code }}</span></div>
                    @endif
                    <div class="mt-2">Status:
                        @php
                            $badge = match ($order->status) {
                                'paid' => 'bg-green-100 text-green-800',
                                'failed' => 'bg-red-100 text-red-800',
                                default => 'bg-yellow-100 text-yellow-800',
                            };
                        @endphp
                        <span
                            class="text-xs px-2 py-1 rounded {{ $badge }}">{{ ucfirst($order->status) }}</span>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    @if ($order->status !== 'paid')
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="paid">
                            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                <i class="fa-solid fa-check"></i> Mark Paid
                            </button>
                        </form>
                    @endif
                    @if ($order->status !== 'failed')
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="failed">
                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                <i class="fa-solid fa-xmark"></i> Mark Failed
                            </button>
                        </form>
                    @endif
                    @if ($order->status !== 'pending')
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="pending">
                            <button class="bg-yellow-600 text-white px-3 py-1 rounded hover:bg-yellow-700">
                                <i class="fa-solid fa-rotate-left"></i> Set Pending
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                        onsubmit="return confirm('Delete this order?')">
                        @csrf @method('DELETE')
                        <button class="bg-gray-600 text-white px-3 py-1 rounded hover:bg-gray-700">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Item</th>
                        <th class="px-4 py-3 text-right">Unit Price</th>
                        <th class="px-4 py-3 text-center">Qty</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $item->title }}</div>
                            </td>
                            <td class="px-4 py-3 text-right">Ksh{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-center">{{ $item->qty }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Ksh{{ number_format($item->subtotal, 2) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr class="bg-gray-50">
                        <td colspan="3" class="px-4 py-3 text-right font-semibold">Total</td>
                        <td class="px-4 py-3 text-right font-bold">Ksh{{ number_format($order->total, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div>
            <a href="{{ route('admin.orders.index') }}"
                class="inline-block bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back to Orders
            </a>
        </div>
    </div>
</x-app-layout>
