<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterBlastMail;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    // show compose form
    public function create()
    {
        return view('admin.newsletters.create');
    }

    // send to active subscribers
    public function send(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Subscriber::active()->chunkById(100, function ($chunk) use ($data) {
            foreach ($chunk as $subscriber) {
                try {
                    Mail::to($subscriber->email)
                        ->queue(new NewsletterBlastMail($data['subject'], $data['content'], $subscriber));
                } catch (\Throwable $e) {
                    // log and continue
                }
            }
        });

        return back()->with('success', 'Newsletter queued for delivery.');
    }
}
