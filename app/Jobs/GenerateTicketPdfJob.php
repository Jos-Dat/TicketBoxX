<?php

namespace App\Jobs;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class GenerateTicketPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $ticketId;

    public function __construct(int $ticketId)
    {
        $this->ticketId = $ticketId;
    }

    public function handle(): void
    {
        $ticket = Ticket::with(['order.event', 'seat'])
            ->findOrFail($this->ticketId);

        $checkinUrl = config('services.checkin_url')
            . '/checkin/' . $ticket->qr_code;

        $renderer = new ImageRenderer(
            new RendererStyle(250),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        $qrSvg = $writer->writeString($checkinUrl);

        $qrSvgBase64 = base64_encode($qrSvg);

        $pdf = Pdf::loadView('pdf.ticket', [
            'ticket' => $ticket,
            'qrSvg'  => $qrSvgBase64,
        ]);

        $path = 'tickets/ticket_' . $ticket->id . '.pdf';

        Storage::disk('public')->put($path, $pdf->output());

        $ticket->update([
            'pdf_path' => $path,
        ]);
    }
}