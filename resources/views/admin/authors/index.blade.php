<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Authors
        </h2>
    </x-slot>

    <!-- Authors Table (Desktop Only) -->
    <div class="hidden md:block bg-white shadow-lg rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Photo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Slug</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($authors as $author)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Photo -->
                            <td class="px-6 py-4">
                                @if ($author->photo_path)
                                    <img src="{{ asset('storage/' . $author->photo_path) }}" alt="Author Photo"
                                        class="h-12 w-12 rounded-full object-cover border shadow-sm">
                                @else
                                    <div
                                        class="h-12 w-12 flex items-center justify-center rounded-full bg-gray-200 text-gray-500 text-sm">
                                        N/A
                                    </div>
                                @endif
                            </td>

                            <!-- Name -->
                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $author->name }}
                            </td>

                            <!-- Slug -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $author->slug }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-center flex justify-center space-x-3">
                                <a href="{{ route('admin.authors.show', $author) }}"
                                    class="text-sky-600 hover:text-sky-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.authors.edit', $author) }}"
                                    class="text-green-600 hover:text-green-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.authors.destroy', $author) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this author?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                No authors found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:hidden">
        @forelse ($authors as $author)
            <div class="bg-white shadow-md rounded-xl p-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    @if ($author->photo_path)
                        <img src="{{ asset('storage/' . $author->photo_path) }}" alt="Author Photo"
                            class="h-12 w-12 rounded-full object-cover border shadow-sm">
                    @else
                        <div
                            class="h-12 w-12 flex items-center justify-center rounded-full bg-gray-200 text-gray-500 text-sm">
                            N/A
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-800">{{ $author->name }}</p>
                        <p class="text-gray-500 text-sm">{{ $author->slug }}</p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.authors.show', $author) }}" class="text-sky-600 hover:text-sky-800">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('admin.authors.edit', $author) }}" class="text-green-600 hover:text-green-800">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.authors.destroy', $author) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this author?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center col-span-2">No authors found.</p>
        @endforelse
    </div>


    <!-- Load FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

</x-app-layout>
