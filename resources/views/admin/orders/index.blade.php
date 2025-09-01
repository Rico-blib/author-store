<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Orders
        </h2>
    </x-slot>

    <div class="py-6 px-6 space-y-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" class="bg-white shadow rounded-lg p-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2">
                        <option value="">All</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Search (ID, name, email)</label>
                    <input type="text" name="q" value="{{ request('q') }}"
                        class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex items-end">
                    <button class="bg-sky-700 text-white px-4 py-2 rounded hover:bg-sky-900">Filter</button>
                </div>
            </div>
        </form>

        {{-- Desktop Table --}}
        <div class="hidden md:block bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Order #</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Contact</th>
                        <th class="px-4 py-3 text-left">Payment</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Placed</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-semibold">#{{ $order->id }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $order->name }}</div>
                                <div class="text-sm text-gray-500">{{ $order->street_address }}, {{ $order->town }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div>{{ $order->email }}</div>
                                <div class="text-gray-500">{{ $order->phone }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div class="font-medium uppercase">{{ $order->payment_method }}</div>
                                @if ($order->payment_method === 'mpesa' && $order->mpesa_code)
                                    <div class="text-gray-500">Code: {{ $order->mpesa_code }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-semibold">
                                Ksh{{ number_format($order->total, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match ($order->status) {
                                        'paid' => 'bg-green-100 text-green-800',
                                        'failed' => 'bg-red-100 text-red-800',
                                        default => 'bg-yellow-100 text-yellow-800',
                                    };
                                @endphp
                                <span
                                    class="text-xs px-2 py-1 rounded {{ $badge }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $order->created_at->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        class="text-sky-700 hover:underline">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    {{-- Status buttons --}}
                                    @foreach (['paid' => 'green', 'failed' => 'red', 'pending' => 'yellow'] as $status => $color)
                                        @if ($order->status !== $status)
                                            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $status }}">
                                                <button class="text-{{ $color }}-700 hover:underline"
                                                    title="Set {{ $status }}">
                                                    <i
                                                        class="fa-solid {{ $status === 'paid' ? 'fa-check' : ($status === 'failed' ? 'fa-xmark' : 'fa-rotate-left') }}"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach
                                    {{-- Delete --}}
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                        onsubmit="return confirm('Delete this order?')">
                                        @csrf @method('DELETE')
                                        <button class="text-gray-600 hover:text-red-700" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="grid gap-4 md:hidden">
            @forelse ($orders as $order)
                <div class="bg-white shadow rounded-lg p-4 space-y-2">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold">Order #{{ $order->id }}</h3>
                        <span
                            class="text-xs px-2 py-1 rounded 
                            {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : ($order->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="font-medium">{{ $order->name }}</p>
                        <p class="text-sm text-gray-500">{{ $order->street_address }}, {{ $order->town }}</p>
                        <p class="text-sm">{{ $order->email }}</p>
                        <p class="text-sm text-gray-500">{{ $order->phone }}</p>
                    </div>
                    <div>
                        <p class="uppercase font-medium">{{ $order->payment_method }}</p>
                        @if ($order->payment_method === 'mpesa' && $order->mpesa_code)
                            <p class="text-sm text-gray-500">Code: {{ $order->mpesa_code }}</p>
                        @endif
                    </div>
                    <div class="font-semibold">Ksh{{ number_format($order->total, 2) }}</div>
                    <div class="text-sm text-gray-600">Placed: {{ $order->created_at->format('Y-m-d H:i') }}</div>

                    <div class="flex gap-3 pt-2 border-t mt-2">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-sky-700 hover:underline">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        {{-- Status buttons --}}
                        @foreach (['paid' => 'green', 'failed' => 'red', 'pending' => 'yellow'] as $status => $color)
                            @if ($order->status !== $status)
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                    <button class="text-{{ $color }}-700 hover:underline"
                                        title="Set {{ $status }}">
                                        <i
                                            class="fa-solid {{ $status === 'paid' ? 'fa-check' : ($status === 'failed' ? 'fa-xmark' : 'fa-rotate-left') }}"></i>
                                    </button>
                                </form>
                            @endif
                        @endforeach
                        {{-- Delete --}}
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                            onsubmit="return confirm('Delete this order?')">
                            @csrf @method('DELETE')
                            <button class="text-gray-600 hover:text-red-700" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">No orders found.</p>
            @endforelse
        </div>

        <div>
            {{ $orders->links() }}
        </div>
    </div>

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</x-app-layout>
