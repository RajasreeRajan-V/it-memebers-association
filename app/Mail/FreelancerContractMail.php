<?php

namespace App\Mail;

use App\Models\FreelancerBid;
use App\Models\FreelancerRegistration;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class FreelancerContractMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public FreelancerRegistration $freelancer,
        public Project $project,
        public FreelancerBid $bid,
        public ?string $comment = null,
        public ?string $note = null,
    ) {
        $this->note = $note ?? $comment;
        $this->comment = $comment ?? $note;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Contract for ' . $this->project->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.freelancer.freelancer-contract',
        );
    }

    public function attachments(): array
    {
        if (!$this->bid->contract_document) {
            return [];
        }

        $disk = Storage::disk('public')->exists($this->bid->contract_document) ? 'public' : 'local';
        $extension = pathinfo($this->bid->contract_document, PATHINFO_EXTENSION) ?: 'pdf';
        $filename = 'Contract - ' . $this->project->title . '.' . $extension;

        return [
            Attachment::fromStorageDisk($disk, $this->bid->contract_document)
                ->as($filename),
        ];
    }
}
