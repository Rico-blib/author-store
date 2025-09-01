@component('mail::message')
    # Welcome{{ $subscriber->name ? ', ' . $subscriber->name : '' }}!

    Thanks for subscribing. You’ll now receive updates on new releases and posts.

    If you didn’t mean to subscribe, you can unsubscribe anytime:
    @component('mail::button', ['url' => route('unsubscribe', $subscriber->unsubscribe_token)])
        Unsubscribe
    @endcomponent

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
