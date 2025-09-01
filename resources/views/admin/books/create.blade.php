<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Add Book
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-medium">Title</label>
                    <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium">Description</label>
                    <textarea name="description" rows="4" class="w-full border rounded px-3 py-2"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Price</label>
                        <input type="number" step="0.01" name="price" class="w-full border rounded px-3 py-2"
                            required>
                    </div>
                    <div>
                        <label class="block font-medium">Sale Price</label>
                        <input type="number" step="0.01" name="sale_price" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block font-medium">Stock</label>
                    <input type="number" name="stock" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium">Cover Image</label>
                    <input type="file" name="cover" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block font-medium">Sample File</label>
                    <input type="file" name="sample_file" class="w-full border rounded px-3 py-2">
                </div>
                
                <div>
                    <label for="ebook" class="block font-medium">Ebook File (PDF/EPUB)</label>
                    <input type="file" name="ebook" id="ebook" class="mt-1 block w-full">
                </div>

                <div class="mb-4">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_published" value="1" class="rounded">
                        <span>Publish this book</span>
                    </label>
                </div>

                <div class="flex space-x-3">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Save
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
