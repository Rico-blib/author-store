<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Post</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
            <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div>
                    <label class="block font-medium text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}"
                        class="w-full border-gray-300 rounded mt-1 px-3 py-2 focus:ring-sky-500 focus:border-sky-500"
                        required>
                    @error('title')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label class="block font-medium text-gray-700">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}"
                        class="w-full border-gray-300 rounded mt-1 px-3 py-2 focus:ring-sky-500 focus:border-sky-500">
                    @error('slug')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Excerpt -->
                <div>
                    <label class="block font-medium text-gray-700">Excerpt (short intro)</label>
                    <textarea name="excerpt" rows="3"
                        class="w-full border-gray-300 rounded mt-1 px-3 py-2 focus:ring-sky-500 focus:border-sky-500">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Body -->
                <div>
                    <label class="block font-medium text-gray-700">Body</label>
                    <textarea name="body" rows="8" required
                        class="w-full border-gray-300 rounded mt-1 px-3 py-2 focus:ring-sky-500 focus:border-sky-500">{{ old('body', $post->body) }}</textarea>
                    @error('body')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cover -->
                <div>
                    <label class="block font-medium text-gray-700">Cover Image</label>
                    @if ($post->cover_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $post->cover_path) }}" class="h-32 rounded shadow">
                        </div>
                    @endif
                    <input type="file" name="cover" class="mt-1">
                    @error('cover')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Publish controls -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_published" value="1" class="rounded text-sky-600"
                                {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                            <span class="ml-2">Publish</span>
                        </label>
                        <p class="text-sm text-gray-500 mt-1">
                            If checked without a date → published immediately.<br>
                            If date is set → scheduled publish.<br>
                            If unchecked → stays as draft.
                        </p>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700">Publish Date / Time</label>
                        <input type="datetime-local" name="published_at"
                            value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                            class="w-full border-gray-300 rounded mt-1 px-3 py-2 focus:ring-sky-500 focus:border-sky-500">
                        @error('published_at')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center space-x-3 mt-4">
                    <button type="submit" class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700">
                        <i class="fa-solid fa-save mr-2"></i> Update
                    </button>
                    <a href="{{ route('admin.posts.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
