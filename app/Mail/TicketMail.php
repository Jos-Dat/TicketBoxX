<?php

namespace App\Mail;
use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function build()
    {
        return $this->subject('Vé sự kiện của bạn từ TicketBoxX')
            ->view('emails.ticket')
            ->attach(storage_path('app/' . $this->ticket->pdf_path));
    }
}
