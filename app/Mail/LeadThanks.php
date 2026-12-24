<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * The automatic reply to somebody who used the contact form. It is only the
 * text from Settings: nothing the visitor typed is repeated, so the form can't
 * be used to send somebody else a message in our name.
 */
class LeadThanks extends Mailable
{
    public function __construct(public string $title, public string $body, public string $answerTo) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->title, replyTo: [new Address($this->answerTo)]);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.lead-thanks');
    }
}
