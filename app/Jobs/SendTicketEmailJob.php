<?php

namespace App\Jobs;
use App\Models\Ticket;
use App\Mail\TicketMail;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SendTicketEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $ticketId;

    public function __construct(int $ticketId)
    {
        $this->ticketId = $ticketId;
    }

    public function handle(): void
    {
        $ticket = Ticket::with('order')->findOrFail($this->ticketId);

        if (!$ticket->order || !$ticket->order->buyer_email) {
            Log::error('ORDER OR EMAIL MISSING', [
                'ticket_id' => $ticket->id
            ]);
            return;
        }

        if (
            !$ticket->pdf_path ||
            !Storage::disk('public')->exists($ticket->pdf_path)
        ) {
            return;
        }
        

        Log::info('SEND MAIL', [
            'to' => $ticket->order->buyer_email
        ]);

        Mail::to($ticket->order->buyer_email)
            ->send(new TicketMail($ticket));
    }
}