<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\SubscriberWelcomeMail;
use Illuminate\Support\Facades\Mail;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'name'  => 'nullable|string|max:255',
        ]);

        // find existing
        $subscriber = Subscriber::where('email', $data['email'])->first();

        if ($subscriber) {
            // reactivate if previously unsubscribed
            if ($subscriber->unsubscribed_at) {
                $subscriber->unsubscribed_at = null;
                $subscriber->save();
            }
        } else {
            $data['unsubscribe_token'] = Str::uuid()->toString();
            $subscriber = Subscriber::create($data);
        }

        // optional: send welcome email (safe to wrap in try/catch)
        try {
            Mail::to($subscriber->email)->send(new SubscriberWelcomeMail($subscriber));
        } catch (\Throwable $e) {
            // log or ignore in dev
        }

        return back()->with('success', 'Thanks for subscribing!');
    }

    public function unsubscribe(string $token)
    {
        $subscriber = Subscriber::where('unsubscribe_token', $token)->firstOrFail();
        $subscriber->unsubscribed_at = now();
        $subscriber->save();

        return redirect()->route('home')->with('success', 'You have been unsubscribed.');
    }
}
