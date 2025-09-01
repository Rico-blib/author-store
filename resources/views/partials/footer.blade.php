<footer class="bg-gradient-to-r from-blue-200 via-blue-400 to-blue-600 text-white pt-12 pb-6 relative">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- Contact Info -->
        <div>
            <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
            <p class="mb-2">📍 123 Book Street, Nairobi, Kenya</p>
            <p class="mb-2">📧 info@mybooks.com</p>
            <p class="mb-2">📞 +254 700 000 000</p>
        </div>

        <!-- Useful Links -->
        <div>
            <h3 class="text-lg font-semibold mb-4">Useful Links</h3>
            <ul class="space-y-2">
                <li><a href="{{ url('/') }}" class="hover:underline">Home</a></li>
                <li><a href="{{ url('/books') }}" class="hover:underline">Books</a></li>
                <li><a href="{{ route('testimonials.index') }}" class="hover:underline">Testimonials</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:underline">Contact</a></li>
            </ul>
        </div>

        <!-- Social Media -->
        <div>
            <h3 class="text-lg font-semibold mb-4">Follow Us</h3>
            <div class="flex space-x-4">
                @php
                    $links = $footerAuthor?->social_links ?? [];
                @endphp


                @foreach ($links as $platform => $url)
                    @if ($url)
                        <a href="{{ $url }}" target="_blank" class="hover:text-gray-200 text-2xl">
                            @switch($platform)
                                @case('facebook')
                                    <i class="fab fa-facebook"></i>
                                @break

                                @case('twitter')
                                    <i class="fab fa-twitter"></i>
                                @break

                                @case('instagram')
                                    <i class="fab fa-instagram"></i>
                                @break

                                @case('linkedin')
                                    <i class="fab fa-linkedin"></i>
                                @break

                                @case('youtube')
                                    <i class="fab fa-youtube"></i>
                                @break

                                @default
                                    <i class="fas fa-link"></i>
                            @endswitch
                        </a>
                    @endif
                @endforeach
            </div>
        </div>


        <!-- Bottom strip -->
        <div class="mt-10 border-t border-sky-300 pt-4 text-center text-sm">
            © {{ date('Y') }} My Books. All rights reserved.
        </div>

        <!-- Floating WhatsApp Button -->
        <a href="https://wa.me/254700000000" target="_blank"
            class="fixed bottom-6 right-6 bg-green-500 text-white px-4 py-3 rounded-full shadow-lg flex items-center gap-2 hover:bg-green-600 transition-transform transform hover:scale-105 z-50">
            <i class="fab fa-whatsapp text-2xl"></i>
            <span class="font-medium">Chat with us</span>
        </a>
    </div>

</footer>
