{{-- resources/views/admin/users/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">User Details</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-3">
                <div><span class="font-medium">Name:</span> {{ $user->name }}</div>
                <div><span class="font-medium">Email:</span> {{ $user->email }}</div>
                <div><span class="font-medium">Admin:</span> {{ $user->is_admin ? 'Yes' : 'No' }}</div>
                <div><span class="font-medium">Joined:</span> {{ $user->created_at->toDayDateTimeString() }}</div>

                <div class="pt-4 flex gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}"
                        class="px-4 py-2 rounded bg-yellow-100 text-yellow-800">Edit</a>
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded border">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
