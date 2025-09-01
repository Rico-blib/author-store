<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Send Newsletter</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.newsletters.send') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-medium text-gray-700">Subject</label>
                    <input type="text" name="subject" class="w-full border-gray-300 rounded mt-1 px-3 py-2"
                        value="{{ old('subject') }}" required>
                    @error('subject')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Content (plain text / short Markdown)</label>
                    <textarea name="content" rows="8" class="w-full border-gray-300 rounded mt-1 px-3 py-2" required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center space-x-3">
                    <button class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700">
                        Send
                    </button>
                    <a href="{{ route('admin.dashboard') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
