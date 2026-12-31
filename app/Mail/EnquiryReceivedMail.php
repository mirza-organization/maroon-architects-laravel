<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class EnquiryReceivedMail extends Mailable
{
    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $envelope = new Envelope(
            subject: 'New enquiry from '.$this->enquiry->name.' - MARC Maroon Architects',
        );

        if ($this->enquiry->email) {
            $envelope->replyTo(new Address($this->enquiry->email, $this->enquiry->name));
        }

        return $envelope;
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.enquiry-received-mail',
        );
    }
}
