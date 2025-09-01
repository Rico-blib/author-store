@extends('layouts.public')

@section('content')
    <section class="relative bg-gradient-to-br from-indigo-50 to-blue-100 py-16">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center px-6">

            <!-- Author Photo -->
            @if ($author && $author->photo_path)
                <div
                    class="w-56 h-72 md:w-72 md:h-96 rounded-[40%] overflow-hidden shadow-2xl mb-6 md:mb-0 md:mr-12 border-4 border-white">
                    <img src="{{ asset('storage/' . $author->photo_path) }}" alt="{{ $author->name }}"
                        class="w-full h-full object-cover">
                </div>
            @endif

            <!-- Author Bio -->
            <div class="flex-1 text-center md:text-left">
                @if ($author)
                    <h1 class="text-5xl font-extrabold text-gray-900 leading-tight">
                        {{ $author->name }}
                    </h1>

                    <p class="mt-4 text-lg text-gray-700 leading-relaxed max-w-2xl">
                        {{ $author->bio }}
                    </p>

                    <h2 class="mt-6 text-2xl font-semibold text-blue-900 italic">
                        Writing Journey
                    </h2>
                    <p class="mt-2 text-gray-600 italic max-w-2xl">
                        {{ $author->writing_journey ?? 'Writing journey coming soon...' }}
                    </p>

                    <!-- Socials -->
                    <div class="mt-6 flex justify-center md:justify-start space-x-6">
                        @foreach ($author->social_links ?? [] as $platform => $url)
                            <a href="{{ $url }}" target="_blank"
                                class="text-gray-600 hover:text-blue-600 hover:scale-110 transform transition">
                                <i class="fab fa-{{ $platform }} text-3xl"></i>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No author profile yet. Please check back later.</p>
                @endif
            </div>
        </div>
    </section>

    <!-- Latest Releases -->
    <section class="bg-blue-800 py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-white mb-10 text-center">
                Latest Releases
            </h2>

            <div class="grid gap-10 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @forelse($latestBooks as $book)
                    <a href="{{ route('books.show', $book->slug) }}"
                        class="bg-blue-50 border border-blue-100 rounded-xl shadow-md overflow-hidden hover:shadow-xl transform hover:scale-105 transition duration-300 block">

                        <!-- Book Cover -->
                        @if ($book->cover_path)
                            <img src="{{ asset('storage/' . $book->cover_path) }}" alt="{{ $book->title }}"
                                class="w-full h-72 object-cover">
                        @else
                            <div class="w-full h-72 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500">No Cover</span>
                            </div>
                        @endif

                        <!-- Book Info -->
                        <div class="p-5 text-center">
                            <h3 class="text-lg font-semibold text-gray-800">
                                {{ $book->title }}
                            </h3>
                            <span class="text-xl font-bold text-green-700">
                                Ksh{{ number_format($book->sale_price, 2) }}
                            </span>
                            <span class="text-sm line-through text-gray-500">
                                Ksh{{ number_format($book->price, 2) }}
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-center text-gray-500">
                        No books available yet. Please check back soon!
                    </p>
                @endforelse
            </div>

            <!-- View All Books Button -->
            <div class="mt-12 text-center">
                <a href="{{ route('books.index') }}"
                    class="inline-block bg-sky-700 text-white px-8 py-3 rounded-lg shadow-md hover:bg-sky-800 transition">
                    View All Books
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials Carousel -->
    @include('partials.testimonials')

    <!-- Newsletter + Contact -->
    <section class="relative bg-gradient-to-br from-indigo-50 to-blue-100 py-16 shadow-lg">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10">

            <!-- Newsletter Signup -->
            <div class="bg-black text-white rounded-2xl shadow-lg p-10">
                <h2 class="text-3xl font-bold text-blue-200 mb-4">
                    Stay Updated 📩
                </h2>
                <p class="text-gray-300 mb-8">
                    Subscribe to get the latest news, releases, and updates straight to your inbox.
                </p>

                <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Enter your name"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg text-black focus:outline-none focus:ring-2 focus:ring-sky-500"
                        required>

                    <input type="email" name="email" placeholder="Enter your email"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg text-black focus:outline-none focus:ring-2 focus:ring-sky-500"
                        required>

                    <button type="submit"
                        class="bg-sky-700 text-white px-6 py-3 rounded-lg shadow-md hover:bg-sky-800 transition w-full">
                        Subscribe
                    </button>
                </form>
            </div>

            <!-- Contact Form -->
            @include('partials.contact-form')

        </div>
    </section>

@endsection

@push('styles')
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endpush

@push('scripts')
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new Swiper(".mySwiper", {
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                slidesPerView: 1,
                spaceBetween: 30,
                centeredSlides: true,
            });
        });
    </script>
@endpush
