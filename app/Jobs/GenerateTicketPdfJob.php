<?php

namespace App\Jobs;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketMail;

class GenerateTicketPdfJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;
    protected Order $order;
    /**
     * Create a new job instance.
     */
        public function __construct(Order $order)
        {
            $this->order = $order;
        }

        /**
         * Execute the job.
         */
    public function handle()
    {
        $order = Order::with('items.ticketType', 'items')->find($this->order->id);

        foreach ($order->items as $item) {
            // tạo vé theo số lượng
            for ($i = 0; $i < $item->quantity; $i++) {
                $qrCodeString = 'TKT-' . strtoupper(Str::random(10)) . '-' . $order->id . '-' . time();

                $ticket = Ticket::create([
                    'order_id' => $order->id,
                    'ticket_type_id' => $item->ticket_type_id,
                    'seat_id' => $item->seat_id ?? null,
                    'user_name' => $order->user->name ?? $order->user_name ?? 'Khách',
                    'user_email' => $order->user->email ?? $order->user_email ?? '',
                    'qr_code' => $qrCodeString,
                ]);

                $qr = base64_encode(QrCode::format('png')->size(300)->generate($qrCodeString));
                // tạo PDF
                $pdf = PDF::loadView('pdf.ticket', [
                    'event' => $order->event,
                    'ticket' => $ticket,
                    'qr' => $qr,
                ]);

                $path = "tickets/{$ticket->id}_{$ticket->qr_code}.pdf";
                Storage::put($path, $pdf->output());

                // cập nhật đường dẫn file pdf
                $ticket->pdf_path = $path;
                $ticket->save();

                // gửi email
                Mail::to($ticket->user_email)->send(new TicketMail($ticket));
            }
        }

        return true;
    }
}