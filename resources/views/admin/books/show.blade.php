<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Book Details
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex space-x-6">
                @if ($book->cover_path)
                    <img src="{{ asset('storage/' . $book->cover_path) }}" alt="{{ $book->title }}"
                        class="w-40 h-56 object-cover shadow rounded">
                @else
                    <div class="w-40 h-56 flex items-center justify-center bg-gray-200 rounded">
                        <i class="fa-solid fa-book text-4xl text-gray-500"></i>
                    </div>
                @endif

                <div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h3>
                    <p class="text-gray-600 mt-2">{{ $book->description }}</p>

                    <p class="mt-4"><strong>Price:</strong> ${{ number_format($book->price, 2) }}</p>
                    @if ($book->sale_price)
                        <p><strong>Sale Price:</strong> ${{ number_format($book->sale_price, 2) }}</p>
                    @endif
                    <p><strong>Stock:</strong> {{ $book->stock }}</p>

                    @if ($book->sample_path)
                        <p class="mt-4">
                            <a href="{{ asset('storage/' . $book->sample_path) }}" target="_blank"
                                class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700">
                                📖 View Sample
                            </a>
                        </p>
                    @endif
                </div>
            </div>

            <div class="mt-8 flex space-x-3">
                <a href="{{ route('admin.books.edit', $book) }}"
                    class="bg-sky-700 text-white px-4 py-2 rounded hover:bg-sky-900">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="{{ route('admin.books.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
