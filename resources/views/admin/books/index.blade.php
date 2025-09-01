<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Books
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6">
            <!-- Add Book Button -->
            <a href="{{ route('admin.books.create') }}"
                class="bg-sky-700 text-white px-4 py-2 rounded shadow hover:bg-sky-900 mb-4 inline-block">
                + Add Book
            </a>

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- ✅ Table (Desktop only) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full bg-white border rounded-lg">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-4 py-2 border">Cover</th>
                            <th class="px-4 py-2 border">Title</th>
                            <th class="px-4 py-2 border">Price</th>
                            <th class="px-4 py-2 border">Stock</th>
                            <th class="px-4 py-2 border">Publication</th>
                            <th class="px-4 py-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border text-center">
                                    @if ($book->cover_path)
                                        <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Cover"
                                            class="w-12 h-16 object-cover mx-auto">
                                    @endif
                                </td>
                                <td class="px-4 py-2 border">{{ $book->title }}</td>
                                <td class="px-4 py-2 border">${{ number_format($book->price, 2) }}</td>
                                <td class="px-4 py-2 border">{{ $book->stock }}</td>
                                <td class="px-4 py-2 border">
                                    @if ($book->is_published)
                                        <span class="text-green-600 font-medium">Published</span>
                                    @else
                                        <span class="text-gray-500">Draft</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 border text-center space-x-2">
                                    <a href="{{ route('admin.books.show', $book) }}"
                                        class="text-blue-600 hover:underline">👁️</a>
                                    <a href="{{ route('admin.books.edit', $book) }}"
                                        class="text-yellow-600 hover:underline">✏️</a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Delete this book?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No books available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- ✅ Cards (Mobile only) -->
            <div class="grid gap-4 md:hidden">
                @forelse ($books as $book)
                    <div class="border rounded-lg p-4 shadow-sm bg-white">
                        <div class="flex items-center space-x-4">
                            @if ($book->cover_path)
                                <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Cover"
                                    class="w-16 h-20 object-cover rounded">
                            @else
                                <div
                                    class="w-16 h-20 bg-gray-200 flex items-center justify-center text-gray-500 text-sm">
                                    N/A
                                </div>
                            @endif
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $book->title }}</h3>
                                <p class="text-sm text-gray-600">Price: ${{ number_format($book->price, 2) }}</p>
                                <p class="text-sm text-gray-600">Stock: {{ $book->stock }}</p>
                                <p class="text-sm">
                                    @if ($book->is_published)
                                        <span class="text-green-600 font-medium">Published</span>
                                    @else
                                        <span class="text-gray-500">Draft</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3 mt-3 text-lg">
                            <a href="{{ route('admin.books.show', $book) }}"
                                class="text-blue-600 hover:text-blue-800">👁️</a>
                            <a href="{{ route('admin.books.edit', $book) }}"
                                class="text-yellow-600 hover:text-yellow-800">✏️</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline"
                                onsubmit="return confirm('Delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">🗑️</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500">No books available.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
