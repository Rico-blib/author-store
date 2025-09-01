<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Admin Dashboard</h2>
    </x-slot>

    <div class="py-6 px-6">
        {{-- Top cards --}}
        <div class="max-w-7xl mx-auto grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            <a href="{{ route('admin.users.index') }}"
                class="group block bg-white rounded-lg shadow p-5 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-orange-500">Users</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($usersCount) }}</p>
                    </div>
                    <div class="text-3xl text-sky-600">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400 group-hover:text-gray-600">Manage user accounts</p>
            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="group block bg-white rounded-lg shadow p-5 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-500">Orders</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($ordersCount) }}</p>
                    </div>
                    <div class="text-3xl text-emerald-600">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400 group-hover:text-gray-600">View recent orders & manage status</p>
            </a>

            <a href="{{ route('admin.authors.index') }}"
                class="group block bg-white rounded-lg shadow p-5 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-purple-500">Authors</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($authorsCount) }}</p>
                    </div>
                    <div class="text-3xl text-indigo-600">
                        <i class="fa-solid fa-pen-fancy"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400 group-hover:text-gray-600">Manage author profile</p>
            </a>

            <a href="{{ route('admin.books.index') }}"
                class="group block bg-white rounded-lg shadow p-5 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-red-500">Books</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($booksCount) }}</p>
                    </div>
                    <div class="text-3xl text-yellow-600">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400 group-hover:text-gray-600">Add / edit / stock</p>
            </a>

            <a href="{{ route('admin.posts.index') }}"
                class="group block bg-white rounded-lg shadow p-5 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-500">Posts</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($postsCount) }}</p>
                    </div>
                    <div class="text-3xl text-pink-600">
                        <i class="fa-solid fa-blog"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400 group-hover:text-gray-600">Blog & announcements</p>
            </a>
        </div>

        {{-- Recent orders + useful links --}}
        <div class="max-w-7xl mx-auto grid gap-6 mt-8 grid-cols-1 lg:grid-cols-3">
            {{-- Recent Orders (take 2 columns on large screens) --}}
            <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Recent Orders</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm text-sky-600 hover:underline">View all
                        orders</a>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">#</th>
                                <th class="px-4 py-2 text-left">Customer</th>
                                <th class="px-4 py-2 text-left">Method</th>
                                <th class="px-4 py-2 text-right">Total</th>
                                <th class="px-4 py-2 text-left">Status</th>
                                <th class="px-4 py-2 text-left">When</th>
                                <th class="px-4 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $order->id }}</td>
                                    <td class="px-4 py-3">{{ $order->name }}</td>
                                    <td class="px-4 py-3">{{ strtoupper($order->payment_method) }}</td>
                                    <td class="px-4 py-3 text-right font-semibold">
                                        Ksh{{ number_format($order->total, 2) }}</td>
                                    <td class="px-4 py-3">
                                        @if ($order->status === 'paid')
                                            <span
                                                class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Paid</span>
                                        @elseif($order->status === 'pending')
                                            <span
                                                class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded">Pending</span>
                                        @else
                                            <span
                                                class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">Failed</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $order->created_at->diffForHumans() }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="inline-block px-3 py-1 rounded bg-sky-50 text-sky-700 hover:bg-sky-100">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">No recent orders.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Useful Links & Quick Actions --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold">Quick Links</h3>

                <ul class="mt-4 space-y-3">
                    <li><a href="{{ route('admin.authors.index') }}" class="flex items-center gap-3 hover:underline">
                            <i class="fa-solid fa-pen-fancy text-sky-600"></i> Manage Authors</a></li>

                    <li><a href="{{ route('admin.books.index') }}" class="flex items-center gap-3 hover:underline">
                            <i class="fa-solid fa-book-open text-yellow-600"></i> Manage Books</a></li>

                    <li><a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 hover:underline">
                            <i class="fa-solid fa-receipt text-emerald-600"></i> Manage Orders</a></li>

                    <li><a href="{{ route('admin.posts.index') }}" class="flex items-center gap-3 hover:underline">
                            <i class="fa-solid fa-blog text-pink-600"></i> Blog Posts</a></li>

                    <li><a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 hover:underline">
                            <i class="fa-solid fa-users text-indigo-600"></i> Users</a></li>

                    <li><a href="{{ route('admin.testimonials.index') }}"
                            class="flex items-center gap-3 hover:underline">
                            <i class="fa-solid fa-star text-yellow-500"></i> Testimonials</a></li>
                </ul>

                <div class="mt-6 border-t pt-4 text-sm text-gray-500">
                    <p>Tip: Use the quick links to jump straight to the most used admin pages.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
