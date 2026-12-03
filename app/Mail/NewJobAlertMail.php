<?php

namespace App\Mail;

use App\Models\JobPost;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewJobAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public JobPost $job) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New job: ' . $this->job->title);
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.new-job-alert');
    }
}