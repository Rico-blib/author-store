@extends('layouts.public')

@section('content')
    <section class="bg-blue-50 py-14">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-3xl font-bold text-blue-900 mb-8 text-center">Blog</h1>

            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($posts as $post)
                    <article class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">
                        @if ($post->cover_path)
                            <a href="{{ route('blog.show', $post->slug) }}" class="block">
                                <img src="{{ asset('storage/' . $post->cover_path) }}" alt="{{ $post->title }}"
                                    class="w-full h-48 object-cover">
                            </a>
                        @endif

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2 text-sm text-gray-500">
                                <span>{{ $post->user?->name ?? ($post->author?->name ?? 'Unknown') }}</span> ·
                                <time
                                    class="text-gray-500">{{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}</time>
                            </div>

                            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                                <a href="{{ route('blog.show', $post->slug) }}" class="hover:underline">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            <div class="text-gray-700 mb-4 flex-1">
                                {{-- show excerpt if present, otherwise generate a safe short excerpt from body --}}
                                @php
                                    $excerpt =
                                        $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 240);
                                @endphp
                                <p class="leading-relaxed">{{ $excerpt }}</p>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('blog.show', $post->slug) }}"
                                    class="inline-block bg-sky-700 text-white px-4 py-2 rounded hover:bg-sky-900">
                                    Read more →
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-center text-gray-600">No posts yet. Check back soon.</p>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        </div>
    </section>
@endsection
