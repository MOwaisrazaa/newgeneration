<?php

namespace App\Mail;

use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportTicketReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public SupportTicket $ticket;
    public string $replyMessage;

    public function __construct(SupportTicket $ticket, string $replyMessage)
    {
        $this->ticket = $ticket;
        $this->replyMessage = $replyMessage;
    }

    public function build()
    {
        $fromAddress = config('mail.from.address', 'info@bawanytradersofficial.com');
        $fromName = 'Bawany Traders Support';

        return $this->from($fromAddress, $fromName)
                    ->subject("Re: {$this->ticket->subject} — Bawany Traders Official [{$this->ticket->ticket_number}]")
                    ->view('emails.support-ticket-reply', [
                        'ticket' => $this->ticket,
                        'replyMessage' => $this->replyMessage,
                    ]);
    }
}