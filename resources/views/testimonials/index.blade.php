@extends('layouts.public')

@section('content')
    <section class="py-14 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-3xl font-bold text-center mb-8">Testimonials</h1>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($testimonials as $t)
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-start gap-4">
                            @if ($t->photo_path)
                                <img src="{{ asset('storage/' . $t->photo_path) }}" class="w-16 h-16 rounded-full object-cover">
                            @else
                                <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center">
                                    <i class="fa-solid fa-user text-gray-500"></i>
                                </div>
                            @endif

                            <div>
                                <h3 class="font-semibold">{{ $t->name }}</h3>
                                @if ($t->role)
                                    <p class="text-sm text-gray-500">{{ $t->role }}</p>
                                @endif
                            </div>
                        </div>

                        <p class="mt-4 text-gray-700 whitespace-pre-line">{!! nl2br(e($t->message)) !!}</p>

                        <div class="mt-4 text-sm text-gray-500">{{ $t->created_at->format('M j, Y') }}</div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $testimonials->links() }}
            </div>
        </div>
    </section>
@endsection
