@component('mail::message')
    {!! nl2br(e($content)) !!}

    ---

    If you no longer want these emails:
    @component('mail::button', ['url' => route('unsubscribe', $subscriber->unsubscribe_token)])
        Unsubscribe
    @endcomponent
@endcomponent
