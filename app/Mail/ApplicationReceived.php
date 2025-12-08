<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public $candidate;
    public $job;
    public $adminLink;

    /**
     * Create a new message instance.
     */
    public function __construct(Application $application, $adminLink)
    {
        $this->candidate = $application->user; // Related user (applicant)
        $this->job = $application->job;        // Related job
        $this->adminLink = $adminLink;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Job Application Received')
                    ->view('emails.application_received');
    }
}
