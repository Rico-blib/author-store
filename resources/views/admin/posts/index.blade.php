<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Posts</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="mb-4 flex flex-col md:flex-row justify-between md:items-center gap-3">
            <a href="{{ route('admin.posts.create') }}"
                class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700 w-full md:w-auto text-center">
                + New Post
            </a>
            <div class="text-sm text-gray-600 text-center md:text-right">
                Total: {{ $posts->total() }}
            </div>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block bg-white shadow rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">#</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Title</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Slug</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Author</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Published</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Published At
                            </th>
                            <th class="px-6 py-3 text-center font-medium text-gray-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        @forelse($posts as $post)
                            <tr>
                                <td class="px-6 py-3">{{ $post->id }}</td>
                                <td class="px-6 py-3">{{ $post->title }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $post->slug }}</td>
                                <td class="px-6 py-3">{{ $post->user?->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3">
                                    @if ($post->is_published)
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Yes</span>
                                    @else
                                        <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">No</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-gray-600">
                                    {{ $post->published_at ? $post->published_at->format('Y-m-d H:i') : '-' }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.posts.show', $post) }}"
                                            class="text-sky-700 hover:text-sky-900">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.posts.edit', $post) }}"
                                            class="text-yellow-600 hover:text-yellow-800">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                                            onsubmit="return confirm('Delete this post?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-gray-500">No posts yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Card View --}}
        <div class="md:hidden space-y-4">
            @forelse($posts as $post)
                <div class="bg-white shadow rounded-lg p-4 space-y-2">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800">{{ $post->title }}</h3>
                        <span class="text-xs text-gray-500">#{{ $post->id }}</span>
                    </div>
                    <p class="text-sm text-gray-600">Slug: {{ $post->slug }}</p>
                    <p class="text-sm text-gray-700">Author: {{ $post->user?->name ?? 'N/A' }}</p>
                    <p class="text-sm">
                        @if ($post->is_published)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Published</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">Draft</span>
                        @endif
                    </p>
                    <p class="text-sm text-gray-600">
                        {{ $post->published_at ? $post->published_at->format('Y-m-d H:i') : '-' }}
                    </p>
                    <div class="flex justify-end gap-3 pt-2 border-t">
                        <a href="{{ route('admin.posts.show', $post) }}" class="text-sky-700 hover:text-sky-900">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-yellow-600 hover:text-yellow-800">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                            onsubmit="return confirm('Delete this post?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">No posts yet.</p>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>

    <!-- Load FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Posts</h2>
    </x-slot>

    <div class="py-6 px-6">
        <div class="mb-4 flex flex-col md:flex-row justify-between md:items-center gap-3">
            <a href="{{ route('admin.posts.create') }}"
                class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700 w-full md:w-auto text-center">
                + New Post
            </a>
            <div class="text-sm text-gray-600 text-center md:text-right">
                Total: {{ $posts->total() }}
            </div>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block bg-white shadow rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">#</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Title</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Slug</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Author</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Published</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-700 whitespace-nowrap">Published At
                            </th>
                            <th class="px-6 py-3 text-center font-medium text-gray-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        @forelse($posts as $post)
                            <tr>
                                <td class="px-6 py-3">{{ $post->id }}</td>
                                <td class="px-6 py-3">{{ $post->title }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $post->slug }}</td>
                                <td class="px-6 py-3">{{ $post->user?->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3">
                                    @if ($post->is_published)
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Yes</span>
                                    @else
                                        <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">No</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-gray-600">
                                    {{ $post->published_at ? $post->published_at->format('Y-m-d H:i') : '-' }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.posts.show', $post) }}"
                                            class="text-sky-700 hover:text-sky-900">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.posts.edit', $post) }}"
                                            class="text-yellow-600 hover:text-yellow-800">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                                            onsubmit="return confirm('Delete this post?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-gray-500">No posts yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Card View --}}
        <div class="md:hidden space-y-4">
            @forelse($posts as $post)
                <div class="bg-white shadow rounded-lg p-4 space-y-2">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800">{{ $post->title }}</h3>
                        <span class="text-xs text-gray-500">#{{ $post->id }}</span>
                    </div>
                    <p class="text-sm text-gray-600">Slug: {{ $post->slug }}</p>
                    <p class="text-sm text-gray-700">Author: {{ $post->user?->name ?? 'N/A' }}</p>
                    <p class="text-sm">
                        @if ($post->is_published)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Published</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">Draft</span>
                        @endif
                    </p>
                    <p class="text-sm text-gray-600">
                        {{ $post->published_at ? $post->published_at->format('Y-m-d H:i') : '-' }}
                    </p>
                    <div class="flex justify-end gap-3 pt-2 border-t">
                        <a href="{{ route('admin.posts.show', $post) }}" class="text-sky-700 hover:text-sky-900">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.posts.edit', $post) }}"
                            class="text-yellow-600 hover:text-yellow-800">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                            onsubmit="return confirm('Delete this post?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">No posts yet.</p>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>

    <!-- Load FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</x-app-layout>
