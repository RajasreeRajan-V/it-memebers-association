<?php

namespace App\Mail;

use App\Models\Project;
use App\Models\StudentProjectApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentContractMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $student,
        public Project $project,
        public StudentProjectApplication $application,
        public ?string $note = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Contract for ' . $this->project->title,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.student.student-contract');
    }

    public function attachments(): array
    {
        return [
            Attachment::fromStorageDisk('public', $this->application->contract_path)
                ->as('Contract.pdf')
                ->withMime('application/pdf'),
        ];
    }
}