<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $post->title }}</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
            <!-- Post Info -->
            <p class="text-gray-600 mb-4">
                By <span class="font-semibold">{{ $post->user?->name ?? 'Unknown' }}</span>
                · {{ $post->created_at->format('M d, Y') }}
            </p>

            <!-- Cover -->
            @if ($post->cover_path)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $post->cover_path) }}"
                        class="rounded-lg max-h-80 w-full object-cover">
                </div>
            @endif

            <!-- Body -->
            <div class="prose max-w-none mb-6">
                {!! nl2br(e($post->body)) !!}
            </div>

            <!-- Status -->
            <div class="mb-6">
                @if ($post->is_published)
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded">Published</span>
                @else
                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded">Draft</span>
                @endif
            </div>

            <!-- Actions -->
            <div class="flex space-x-4">
                <a href="{{ route('admin.posts.edit', $post) }}"
                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                    Edit
                </a>
                <a href="{{ route('admin.posts.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
