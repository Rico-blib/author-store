@php use Illuminate\Support\Str; @endphp

<section class="bg-gradient-to-br from-indigo-50 to-blue-100 py-16">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">What Readers Are Saying ✨</h2>

        @if ($testimonials->isEmpty())
            <p class="text-center text-gray-500">No testimonials yet — check back soon.</p>
        @else
            <!-- Swiper Container -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($testimonials as $t)
                        <div class="swiper-slide flex justify-center">
                            <article
                                class="bg-sky-900 text-white rounded-2xl shadow-lg p-8 max-w-lg w-full flex flex-col items-center text-center mx-auto">

                                <!-- Avatar -->
                                @if ($t->photo_path)
                                    <img src="{{ asset('storage/' . $t->photo_path) }}" alt="{{ $t->name }}"
                                        class="w-20 h-20 rounded-full object-cover shadow-md border-4 border-sky-700 mx-auto">
                                @else
                                    <div
                                        class="w-20 h-20 rounded-full bg-sky-700 flex items-center justify-center shadow-md border-4 border-sky-600 mx-auto">
                                        <i class="fa-solid fa-user text-white text-2xl"></i>
                                    </div>
                                @endif

                                <!-- Name & Role -->
                                <div class="mt-4">
                                    <h3 class="text-lg font-semibold">{{ $t->name }}</h3>
                                    @if ($t->role)
                                        <p class="text-sm text-sky-200">{{ $t->role }}</p>
                                    @endif
                                </div>

                                <!-- Message -->
                                <p class="mt-6 text-sky-100 leading-relaxed italic">
                                    “{{ Str::limit($t->message, 200) }}”
                                </p>

                                <!-- Footer -->
                                <div class="mt-6 flex justify-between items-center w-full text-sm text-sky-300">
                                    <span>{{ $t->created_at->format('M j, Y') }}</span>
                                    <a href="{{ route('testimonials.index') }}" class="hover:underline">
                                        Read all →
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination Dots -->
                <div class="swiper-pagination mt-6"></div>
            </div>
        @endif
    </div>
</section>
