<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Book
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
            <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium">Title</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium">Description</label>
                    <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $book->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $book->price) }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block font-medium">Sale Price</label>
                        <input type="number" step="0.01" name="sale_price"
                            value="{{ old('sale_price', $book->sale_price) }}" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block font-medium">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $book->stock) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium">Current Cover</label><br>
                    @if ($book->cover_path)
                        <img src="{{ asset('storage/' . $book->cover_path) }}" class="w-32 h-48 object-cover mb-2">
                    @endif
                    <input type="file" name="cover" class="w-full border rounded px-3 py-2">
                </div>
                
                <div>
                    <label for="ebook" class="block font-medium">Ebook File (PDF/EPUB)</label>
                    <input type="file" name="ebook" id="ebook" class="mt-1 block w-full">
                </div>


                <div>
                    <label class="block font-medium">Sample File</label><br>
                    @if ($book->sample_path)
                        <a href="{{ asset('storage/' . $book->sample_path) }}" target="_blank"
                            class="text-blue-600 underline">View Current Sample</a>
                    @endif
                    <input type="file" name="sample_file" class="w-full border rounded px-3 py-2 mt-2">
                </div>

                <div class="mb-4">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_published" value="1" class="rounded"
                            {{ $book->is_published ? 'checked' : '' }}>
                        <span>Publish this book</span>
                    </label>
                </div>


                <div class="flex space-x-3">
                    <button type="submit" class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Update
                    </button>
                    <a href="{{ route('admin.books.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
