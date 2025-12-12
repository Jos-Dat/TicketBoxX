<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Support\Str;
use App\Jobs\GenerateTicketPdfJob;
use App\Jobs\SendTicketEmailJob;

class TicketService
{
    // Tạo ticket(s) cho order
    public static function createTicketsForOrder(Order $order)
    {
        // nếu tickets đã tạo thì return
        if ($order->tickets()->count() > 0) {
            return;
        }

        foreach ($order->items as $item) {
            // tạo theo quantity
            for ($i = 0; $i < max(1, $item->quantity); $i++) {
                $qr = Str::uuid()->toString();
                $ticket = Ticket::create([
                    'order_id' => $order->id,
                    'ticket_type_id' => $item->ticket_type_id,
                    'seat_id' => $item->seat_id,
                    'user_name' => $order->user_id ? $order->user->name : 'Khách mời',
                    'user_email' => $order->user_id ? $order->user->email : 'guest@example.com',
                    'qr_code' => $qr,
                ]);

                // dispatch job tạo PDF + gửi email
                GenerateTicketPdfJob::dispatch($ticket->id);
                SendTicketEmailJob::dispatch($ticket->id);
            }
        }
    }
}
