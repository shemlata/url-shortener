<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClientInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $link;
    public $user;

    public function __construct($link, $user)
    {
        $this->link = $link;
        $this->user = $user;
    }

    public function build()
    {


    
        return $this->subject('You are invited')
            ->view('emails.client_invite');
    }
}
