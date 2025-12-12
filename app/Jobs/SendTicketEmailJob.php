<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Mail\TicketMail;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTicketEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $ticketId;

    public function __construct($ticketId)
    {
        $this->ticketId = $ticketId;
    }

    public function handle()
    {
        $ticket = Ticket::find($this->ticketId);
        if (!$ticket) return;

        // nếu chưa có pdf -> có thể đợi job GenerateTicketPdfJob xử lý trước
        // để đơn giản: nếu chưa có pdf thì vẫn gửi mail có qr text
        Mail::to($ticket->user_email)->send(new TicketMail($ticket));
    }
}
