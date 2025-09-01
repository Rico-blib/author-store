<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Add Testimonial</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
            <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf

                <div>
                    <label class="block font-medium text-gray-700">Reviewer Name</label>
                    <input name="name" class="w-full border-gray-300 rounded mt-1 px-3 py-2"
                        value="{{ old('name') }}" required>
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Role (optional)</label>
                    <input name="role" class="w-full border-gray-300 rounded mt-1 px-3 py-2"
                        value="{{ old('role') }}">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Message</label>
                    <textarea name="message" rows="4" class="w-full border-gray-300 rounded mt-1 px-3 py-2" required>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Photo (optional)</label>
                    <input type="file" name="photo" class="mt-1">
                    @error('photo')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="inline-flex items-center">
                            <input type="hidden" name="is_visible" value="0">
                            <input type="checkbox" name="is_visible" value="1" class="rounded"
                                {{ old('is_visible', true) ? 'checked' : '' }}>
                            <span class="ml-2">Visible</span>
                        </label>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700">Position (higher shows first)</label>
                        <input type="number" name="position" value="{{ old('position', 0) }}"
                            class="w-full border-gray-300 rounded mt-1 px-3 py-2">
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <button class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700"><i
                            class="fa-solid fa-save mr-2"></i> Save</button>
                    <a href="{{ route('admin.testimonials.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
