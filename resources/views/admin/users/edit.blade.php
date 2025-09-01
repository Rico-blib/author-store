{{-- resources/views/admin/users/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit User</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                    @csrf @method('PUT')

                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('name')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('email')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">New Password (leave blank to keep)</label>
                            <input type="password" name="password" class="w-full border rounded px-3 py-2">
                            @error('password')
                                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_admin" value="1" class="rounded border-gray-300"
                            {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                        <span>Admin access</span>
                    </label>

                    <div class="pt-4 flex gap-2">
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded border">Back</a>
                        <button class="px-4 py-2 rounded bg-sky-700 text-white hover:bg-sky-800">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
