{{-- resources/views/admin/users/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Users</h2>
            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center gap-2 bg-sky-700 text-white px-4 py-2 rounded hover:bg-sky-800">
                <i class="fa-solid fa-user-plus"></i> New User
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-900 px-4 py-2 rounded">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-900 px-4 py-2 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-4">
                {{-- Search --}}
                <form method="GET" class="mb-4">
                    <div class="flex gap-2">
                        <input type="text" name="q" value="{{ $q }}"
                            placeholder="Search name or email" class="w-full border rounded px-3 py-2">
                        <button class="bg-gray-800 text-white px-4 py-2 rounded">Search</button>
                    </div>
                </form>

                {{-- Desktop Table --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left">Name</th>
                                <th class="px-4 py-3 text-left">Email</th>
                                <th class="px-4 py-3 text-center">Admin</th>
                                <th class="px-4 py-3 text-center">Joined</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $user->name }}</td>
                                    <td class="px-4 py-3">{{ $user->email }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($user->is_admin)
                                            <span class="inline-flex items-center gap-1 text-green-700">
                                                <i class="fa-solid fa-shield-halved"></i> Yes
                                            </span>
                                        @else
                                            <span class="text-gray-500">No</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">{{ $user->created_at->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.users.show', $user) }}"
                                                class="px-3 py-1 bg-blue-50 text-blue-700 rounded hover:bg-blue-100">View</a>
                                            <a href="{{ route('admin.users.edit', $user) }}"
                                                class="px-3 py-1 bg-yellow-50 text-yellow-700 rounded hover:bg-yellow-100">Edit</a>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                onsubmit="return confirm('Delete this user?')">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="px-3 py-1 bg-red-50 text-red-700 rounded hover:bg-red-100">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="md:hidden space-y-4">
                    @forelse ($users as $user)
                        <div class="bg-white shadow rounded-lg p-4 space-y-2 border">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-800">{{ $user->name }}</h3>
                                <span class="text-xs text-gray-500">{{ $user->created_at->format('Y-m-d') }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            <p class="text-sm">
                                @if ($user->is_admin)
                                    <span
                                        class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded inline-flex items-center gap-1">
                                        <i class="fa-solid fa-shield-halved"></i> Admin
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded">User</span>
                                @endif
                            </p>
                            <div class="flex justify-end gap-2 pt-2 border-t">
                                <a href="{{ route('admin.users.show', $user) }}"
                                    class="text-blue-700 hover:text-blue-900">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $user) }}"
                                    class="text-yellow-600 hover:text-yellow-800">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                    onsubmit="return confirm('Delete this user?')" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">No users found.</p>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</x-app-layout>
