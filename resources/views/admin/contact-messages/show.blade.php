<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View Message') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <h1 class="text-2xl font-bold mb-4">Message from {{ $message->name }}</h1>

                <p><strong>Email:</strong> {{ $message->email }}</p>
                <p class="mt-4 whitespace-pre-line">{{ $message->message }}</p>

                <div class="mt-6 flex gap-4">
                    @if (!$message->is_read)
                        <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Mark as Read
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.messages.index') }}"
                        class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                        Back
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
