<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * A contact form message, emailed to the site owner.
 * Reply-To is the visitor's address, so pressing "Reply" answers them directly.
 *
 * The body is called $messageBody, not $message: inside mail views Laravel reserves $message.
 */
class ContactMessageMail extends Mailable
{
    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $messageBody,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->senderEmail, $this->senderName)],
            subject: 'Portfolio contact from '.$this->senderName,
        );
    }

    /**
     * Plain text only: the message is shown exactly as the visitor typed it, with no HTML to escape.
     */
    public function content(): Content
    {
        return new Content(
            text: 'mail.contact-message',
        );
    }
}
