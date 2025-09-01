<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Author Details
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center space-x-6">
                @if ($author->photo_path)
                    <img src="{{ asset('storage/' . $author->photo_path) }}" alt="{{ $author->name }}"
                        class="w-32 h-32 rounded-full object-cover shadow">
                @else
                    <div class="w-32 h-32 flex items-center justify-center bg-gray-200 rounded-full">
                        <i class="fa-solid fa-user text-4xl text-gray-500"></i>
                    </div>
                @endif

                <div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $author->name }}</h3>
                    <p class="text-gray-600">Slug: {{ $author->slug }}</p>
                </div>
            </div>

            <div class="mt-6">
                <h4 class="text-lg font-semibold">Biography</h4>
                <p class="mt-2 text-gray-700">
                    {{ $author->bio ?? 'No bio provided.' }}
                </p>
            </div>

            <div class="mt-6">
                <h4 class="text-lg font-semibold">writing Journey</h4>
                <p class="mt-2 text-gray-700">
                    {{ $author->writing_journey ?? 'No writing provided.' }}
                </p>
            </div>

            <div class="mt-6">
                <h4 class="text-lg font-semibold">Social Links</h4>
                <ul class="mt-2 space-y-2">
                    @php $links = $author->social_links ?? []; @endphp

                    @if (!empty($links['twitter']))
                        <li><a href="{{ $links['twitter'] }}" target="_blank" class="text-sky-600 hover:underline">
                                <i class="fab fa-twitter"></i> Twitter
                            </a></li>
                    @endif

                    @if (!empty($links['instagram']))
                        <li><a href="{{ $links['instagram'] }}" target="_blank" class="text-pink-600 hover:underline">
                                <i class="fab fa-instagram"></i> Instagram
                            </a></li>
                    @endif

                    @if (!empty($links['goodreads']))
                        <li><a href="{{ $links['goodreads'] }}" target="_blank" class="text-green-600 hover:underline">
                                <i class="fab fa-goodreads"></i> Goodreads
                            </a></li>
                    @endif
                </ul>
            </div>

            <div class="mt-8 flex space-x-3">
                <a href="{{ route('admin.authors.edit', $author) }}"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="{{ route('admin.authors.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
