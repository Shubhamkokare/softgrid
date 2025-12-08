<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;

use Illuminate\Mail\Mailable;
use App\Models\Application;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Support\Facades\Storage;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SelectedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $documents;

     public function __construct(Application $application)
    {
        $this->application = $application;

        
        $this->documents = collect($application->documents ?? [])->map(function ($doc) {
            return [
                'name' => $doc['name'],
                'link' => \Storage::url($doc['path']),
            ];
        });
    }

    public function build()
    {
        return $this->subject('Selected Notification')
            ->view('emails.selected')
            ->with([
                'name' => $this->application->user->name,
                'documents' => $this->documents,
                'upload_link' => route('selected.documents', $this->application->id),
            ]);
    }
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Selected Notification',
        );
    }


    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'emails.selected',
    //         with: ['name' => $this->application->user->name],
    //     );
    // }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
