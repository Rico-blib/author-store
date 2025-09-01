// resources/views/emails/contact/received.blade.php
@component('mail::message')
    # New Contact Message

    **Name:** {{ $contact->name }}
    **Email:** {{ $contact->email }}
    **Subject:** {{ $contact->subject ?: '—' }}

    **Message:**

    {{ $contact->message }}

    ---

    _IP:_ {{ $contact->ip_address ?? '—' }}
    _Agent:_ {{ $contact->user_agent ? Str::limit($contact->user_agent, 120) : '—' }}

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
