@extends('layouts.public')

@section('content')
    <section class="relative bg-gradient-to-br from-indigo-50 to-blue-100 py-16">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                @if ($book->cover_path)
                    <img src="{{ asset('storage/' . $book->cover_path) }}" alt="{{ $book->title }}"
                        class="w-full h-[32rem] object-cover rounded-xl shadow">
                @else
                    <div class="w-full h-[32rem] bg-gray-200 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-book text-5xl text-gray-500"></i>
                    </div>
                @endif
            </div>

            <div>
                <h1 class="text-3xl font-bold">{{ $book->title }}</h1>

                <div class="mt-2 flex items-center space-x-3">
                    @if ($book->sale_price)
                        <span class="text-2xl font-bold text-green-700">Ksh{{ number_format($book->sale_price, 2) }}</span>
                        <span class="text-base line-through text-gray-500">ksh{{ number_format($book->price, 2) }}</span>
                    @else
                        <span class="text-2xl font-bold text-gray-900">Ksh{{ number_format($book->price, 2) }}</span>
                    @endif
                </div>

                <p class="mt-4 text-gray-700 leading-relaxed">{{ $book->description }}</p>

                @if ($book->sample_path)
                    <a href="{{ asset('storage/' . $book->sample_path) }}" target="_blank"
                        class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        📖 Read Sample
                    </a>
                @endif

                @if ($book->ebook_path)
                    @auth
                        @php
                            $hasPurchased = auth()
                                ->user()
                                ->orders()
                                ->where('status', 'paid')
                                ->whereHas('items', fn($q) => $q->where('book_id', $book->id))
                                ->exists();
                        @endphp

                        @if ($hasPurchased)
                            <a href="{{ $book->download_url }}"
                                class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                📥 Download Ebook
                            </a>
                        @else
                            <p class="mt-4 text-gray-600">Ebook available — purchase to unlock download.</p>
                            <form action="{{ route('cart.add', $book->id) }}" method="POST" class="mt-2">
                                @csrf
                                <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                                    Buy Ebook
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="mt-4 text-gray-600">
                            Ebook available. <a href="{{ route('login') }}" class="underline">Log in</a> to purchase.
                        </p>
                    @endauth
                @endif


                <form action="{{ route('cart.add', $book->id) }}" method="POST" class="mt-6">
                    @csrf
                    <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
