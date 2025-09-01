{{-- resources/views/admin/messages/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Contact Messages') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                {{-- Desktop Table --}}
                <div class="hidden md:block">
                    <table class="w-full border-collapse bg-white rounded-lg overflow-hidden text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Name</th>
                                <th class="px-4 py-2 text-left">Email</th>
                                <th class="px-4 py-2 text-left">Message</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($messages as $msg)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $msg->name }}</td>
                                    <td class="px-4 py-2">{{ $msg->email }}</td>
                                    <td class="px-4 py-2 truncate max-w-xs">{{ Str::limit($msg->message, 50) }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @if ($msg->is_read)
                                            <span
                                                class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Read</span>
                                        @else
                                            <span
                                                class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Unread</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('admin.messages.show', $msg) }}"
                                            class="text-blue-600 hover:underline">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No messages yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="md:hidden space-y-4">
                    @forelse ($messages as $msg)
                        <div class="bg-white border rounded-lg shadow p-4 space-y-2">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-800">{{ $msg->name }}</h3>
                                <span class="text-xs text-gray-500">{{ $msg->created_at->format('Y-m-d') }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $msg->email }}</p>
                            <p class="text-sm text-gray-700">
                                {{ Str::limit($msg->message, 80) }}
                            </p>
                            <p>
                                @if ($msg->is_read)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded">Read</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded">Unread</span>
                                @endif
                            </p>
                            <div class="flex justify-end pt-2 border-t">
                                <a href="{{ route('admin.messages.show', $msg) }}"
                                    class="text-blue-600 hover:text-blue-800 flex items-center gap-1 text-sm">
                                    <i class="fa-solid fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">No messages yet.</p>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $messages->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</x-app-layout>
