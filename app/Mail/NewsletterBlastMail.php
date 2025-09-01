<?php

namespace App\Mail;

use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterBlastMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $subjectLine,
        public string $contentMarkdown,
        public Subscriber $subscriber
    ) {}

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->markdown('emails.newsletters.blast', [
                'content'    => $this->contentMarkdown,
                'subscriber' => $this->subscriber,
            ]);
    }
}
