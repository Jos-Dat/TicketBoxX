<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use App\Models\Ticket;

class TicketMail extends Mailable
{
    public Ticket $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function build()
    {
        return $this
            ->subject('Vé tham dự sự kiện')
            ->view('emails.ticket')
            ->attach(
                storage_path('app/public/' . $this->ticket->pdf_path)
            );
    }
}