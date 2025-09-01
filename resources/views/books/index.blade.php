@extends('layouts.public')

@section('content')
    {{-- Books Section with same background as hero --}}
    <section  class="relative bg-gradient-to-br from-indigo-50 to-blue-100 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-3xl font-bold mb-6">Books</h1>

            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($books as $book)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col text-gray-900">
                        <a href="{{ route('books.show', $book->slug) }}" class="block">
                            @if ($book->cover_path)
                                <img src="{{ asset('storage/' . $book->cover_path) }}" alt="{{ $book->title }}"
                                    class="w-full h-64 object-cover rounded-md">
                            @else
                                <div class="w-full h-64 bg-gray-200 rounded-md flex items-center justify-center">
                                    <i class="fa-solid fa-book text-3xl text-gray-500"></i>
                                </div>
                            @endif
                        </a>

                        <div class="mt-3 flex-1">
                            <a href="{{ route('books.show', $book->slug) }}"
                                class="text-lg font-semibold text-gray-900 hover:underline">
                                {{ $book->title }}
                            </a>

                            <div class="mt-1 flex items-center space-x-2">
                                @if ($book->sale_price)
                                    <span class="text-xl font-bold text-green-700">
                                        Ksh{{ number_format($book->sale_price, 2) }}
                                    </span>
                                    <span class="text-sm line-through text-gray-500">
                                        Ksh{{ number_format($book->price, 2) }}
                                    </span>
                                @else
                                    <span class="text-xl font-bold text-gray-900">
                                        Ksh{{ number_format($book->price, 2) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <form action="{{ route('cart.add', $book->id) }}" method="POST" class="mt-4">
                            @csrf
                            <button class="w-full bg-sky-700 text-white py-2 rounded hover:bg-blue-700">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                @empty
                    <p>No books available yet.</p>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $books->links() }}
            </div>
        </div>
    </section>
@endsection
