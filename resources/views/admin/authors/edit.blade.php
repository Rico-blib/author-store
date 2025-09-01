<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Author
        </h2>
    </x-slot>

    <div class="py-8 px-6 flex justify-center">
        <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-3xl">
            <!-- Heading -->
            <h3 class="text-lg font-semibold text-gray-700 mb-6 border-b pb-3">Update Author Details</h3>

            <form action="{{ route('admin.authors.update', $author) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $author->name) }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring focus:ring-sky-300 focus:border-sky-400">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700">Slug (optional)</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $author->slug) }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring focus:ring-sky-300 focus:border-sky-400">
                    <p class="text-xs text-gray-500 mt-1">Leave blank to auto-generate from name</p>
                    @error('slug')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bio -->
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                    <textarea name="bio" id="bio" rows="4"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring focus:ring-sky-300 focus:border-sky-400">{{ old('bio', $author->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- writing journey -->
                <div class="mb-4">
                    <label class="block text-gray-700">Writing Journey</label>
                    <textarea name="writing_journey"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" rows="4">{{ old('writing_journey', $author->writing_journey) }}</textarea>
                </div>

                <!-- Photo -->
                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700">Photo</label>

                    @if ($author->photo_path)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $author->photo_path) }}" alt="Author Photo"
                                class="h-24 w-24 rounded-full object-cover border">
                        </div>
                    @endif

                    <input type="file" name="photo" id="photo"
                        class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0 file:text-sm
                                  file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                    @error('photo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Social Links -->
                <h3 class="text-md font-semibold text-gray-700 mt-6">Social Links</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="twitter" class="block text-sm font-medium text-gray-700">Twitter</label>
                        <input type="url" name="twitter" id="twitter"
                            value="{{ old('twitter', $author->social_links['twitter'] ?? '') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring focus:ring-sky-300 focus:border-sky-400">
                    </div>

                    <div>
                        <label for="instagram" class="block text-sm font-medium text-gray-700">Instagram</label>
                        <input type="url" name="instagram" id="instagram"
                            value="{{ old('instagram', $author->social_links['instagram'] ?? '') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring focus:ring-sky-300 focus:border-sky-400">
                    </div>

                    <div>
                        <label for="goodreads" class="block text-sm font-medium text-gray-700">Goodreads</label>
                        <input type="url" name="goodreads" id="goodreads"
                            value="{{ old('goodreads', $author->social_links['goodreads'] ?? '') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring focus:ring-sky-300 focus:border-sky-400">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end pt-6 border-t">
                    <a href="{{ route('admin.authors.index') }}"
                        class="mr-3 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-sky-700 text-white font-semibold rounded-lg shadow hover:bg-sky-800 focus:ring focus:ring-sky-300">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
