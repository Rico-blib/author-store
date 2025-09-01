<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $testimonial->name }}</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
            @if ($testimonial->photo_path)
                <img src="{{ asset('storage/' . $testimonial->photo_path) }}" class="h-32 rounded mb-4">
            @endif

            <div class="mb-4">
                <h3 class="text-xl font-semibold">{{ $testimonial->name }}</h3>
                <p class="text-gray-500">{{ $testimonial->role }}</p>
            </div>

            <div class="mb-6 text-gray-700">
                {!! nl2br(e($testimonial->message)) !!}
            </div>

            <div class="flex gap-3">
                <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</a>
                <a href="{{ route('admin.testimonials.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back</a>
            </div>
        </div>
    </div>
</x-app-layout>
