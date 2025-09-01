@extends('layouts.public')

@section('content')
    <section class="bg-white py-14">
        <div class="max-w-3xl mx-auto px-6">
            <a href="{{ route('blog.index') }}" class="text-blue-700 hover:underline">&larr; Back to Blog</a>

            <h1 class="mt-4 text-4xl font-bold text-gray-900">{{ $post->title }}</h1>

            <div class="mt-2 text-sm text-gray-500">
                By <span class="font-semibold">{{ $post->user?->name ?? ($post->author?->name ?? 'Unknown') }}</span>
                · {{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
            </div>

            @if ($post->cover_path)
                <img src="{{ asset('storage/' . $post->cover_path) }}" alt="{{ $post->title }}"
                    class="w-full h-72 object-cover rounded-lg mt-6 shadow">
            @endif

            <article class="prose max-w-none mt-8">
                {{-- Use {!! !!} only if you trust the content (admins). Otherwise sanitize with a package like HTMLPurifier --}}
                {!! $post->body !!}
            </article>

            {{-- Optional: comments, sharing buttons, related posts, etc. --}}
        </div>
    </section>
@endsection
