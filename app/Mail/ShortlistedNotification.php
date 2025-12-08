<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Application;

class ShortlistedNotification extends Mailable 
{
    use Queueable, SerializesModels;

    public $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

     public function build()
    {
        return $this->subject('You have been shortlisted!')
                    ->view('emails.shortlisted'); // Check this view exists
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Shortlisted Notification',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.shortlisted',
            with: [
                'application' => $this->application,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
