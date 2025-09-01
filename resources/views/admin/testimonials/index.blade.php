<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Testimonials</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="mb-4 flex flex-col md:flex-row justify-between md:items-center gap-3">
            <a href="{{ route('admin.testimonials.create') }}"
                class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700 w-full md:w-auto text-center">
                + New Testimonial
            </a>
            <div class="text-sm text-gray-600 text-center md:text-right">
                Total: {{ $testimonials->total() }}
            </div>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block bg-white shadow rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium text-gray-700">#</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700">Reviewer</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700">Role</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700">Visible</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700">Message</th>
                            <th class="px-6 py-3 text-center font-medium text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        @forelse($testimonials as $t)
                            <tr>
                                <td class="px-6 py-3">{{ $t->id }}</td>
                                <td class="px-6 py-3">{{ $t->name }}</td>
                                <td class="px-6 py-3">{{ $t->role ?? '-' }}</td>
                                <td class="px-6 py-3">
                                    @if ($t->is_visible)
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Yes</span>
                                    @else
                                        <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">No</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-700 line-clamp-2 max-w-md">
                                    {{ $t->message }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <a href="{{ route('admin.testimonials.show', $t) }}" class="text-sky-700 mx-1">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.testimonials.edit', $t) }}" class="text-yellow-600 mx-1">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Delete testimonial?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 mx-1">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-6 text-center text-gray-500">No testimonials yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Card View --}}
        <div class="md:hidden space-y-4">
            @forelse($testimonials as $t)
                <div class="bg-white shadow rounded-lg p-4 space-y-2">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800">{{ $t->name }}</h3>
                        <span class="text-xs text-gray-500">#{{ $t->id }}</span>
                    </div>
                    <p class="text-sm text-gray-600">Role: {{ $t->role ?? '-' }}</p>
                    <p class="text-sm">
                        @if ($t->is_visible)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Visible</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">Hidden</span>
                        @endif
                    </p>
                    <p class="text-sm text-gray-700">
                        {{ Str::limit($t->message, 120) }}
                    </p>
                    <div class="flex justify-end gap-3 pt-2 border-t">
                        <a href="{{ route('admin.testimonials.show', $t) }}" class="text-sky-700 hover:text-sky-900">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.testimonials.edit', $t) }}"
                            class="text-yellow-600 hover:text-yellow-800">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST"
                            onsubmit="return confirm('Delete testimonial?')" class="inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">No testimonials yet.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $testimonials->links() }}</div>
    </div>

    <!-- Load FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</x-app-layout>
