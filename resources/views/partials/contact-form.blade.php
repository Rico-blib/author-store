<div class="bg-white rounded-2xl shadow-lg p-8 w-full">
    <h2 class="text-2xl font-bold text-blue-800 mb-4">Get in Touch ✨</h2>
    <p class="text-gray-600 mb-6">We’d love to hear from you! Send us a message below.</p>

    @if (session('contact_success'))
        <div class="mb-6 p-3 bg-green-100 text-green-900 rounded-lg">
            {{ session('contact_success') }}
        </div>
    @endif

    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Your Name"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            required>

        <input type="email" name="email" placeholder="Your Email"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            required>

        <textarea name="message" rows="4" placeholder="Your Message"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            required></textarea>

        <button type="submit"
            class="w-full bg-sky-700 text-white px-6 py-3 rounded-lg shadow-md hover:bg-sky-800 transition">
            Send Message
        </button>
    </form>
</div>
