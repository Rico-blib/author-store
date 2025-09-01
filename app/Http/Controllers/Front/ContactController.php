<?php

// app/Http/Controllers/Front/ContactController.php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact'); // resources/views/contact.blade.php
    }

    public function store(ContactRequest $request)
    {
        // Save
        $contact = ContactMessage::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Email the admin
        $to = config('mail.contact_to') ?: env('CONTACT_TO', config('mail.from.address'));
        if ($to) {
            Mail::to($to)->send(new ContactMessageReceived($contact));
        }

        return back()->with('success', 'Thanks! Your message has been sent.');
    }
}
