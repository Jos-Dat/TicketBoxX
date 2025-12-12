<?php
namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\EventSeat;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketMail;

use function Symfony\Component\Clock\now;

class RegistrationController extends Controller
{
    public function create($eventId) // hiển thị form đăng ký
    {
        $event = Event::findOrFail($eventId);
        return view('registrations.create', compact('event'));
    }

    public function store(Request $request, $eventId)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'seat_id' => 'nullable|integer'
        ]);

        $event = Event::findOrFail($eventId);

        DB::beginTransaction();
        try {
            // Xử lý ghế (nếu có)
            $seat = null;
            if ($request->seat_id) {
                $seat = EventSeat::lockForUpdate()->findOrFail($request->seat_id);

                if ($seat->status !== 'locked') {
                    DB::rollBack();
                    return back()->with('error', 'Ghế đã được đặt.');
                }

                $seat->status = 'booked';
                $seat->lock_until = null;
                $seat->save();
            }

            // Tạo Order
            $order = Order::create([
                'event_id' => $event->id,
                'user_id'  => auth()->id(),
                'total_amount' => $seat ? $seat->price : 0,
                'status'   => 'paid',
                'payment_method' => 'mock',
            ]);

            // Order item
            $item = $order->items()->create([
                'ticket_type_id' => null,
                'quantity' => 1,
                'seat_id' => $seat?->id,
                'price' => $seat ? $seat->price : 0,
            ]);

            // Tạo ticket
            $ticket = Ticket::create([
                'order_id' => $order->id,
                'seat_id'  => $seat?->id,
                'code' => 'TKT-' . strtoupper(uniqid()),
                'user_name' => $request->name,
                'user_email' => $request->email,
            ]);

            // Tạo QR code
            $qr = base64_encode(QrCode::format('png')->size(200)->generate($ticket->code));

            // Tạo PDF
            $pdf = PDF::loadView('pdf.ticket', [
                'event' => $event,
                'ticket' => $ticket,
                'qr' => $qr
            ]);

            $fileName = "tickets/ticket_{$ticket->code}.pdf";

            Storage::put($fileName, $pdf->output());

            $ticket->pdf_path = $fileName;
            $ticket->qr_code = $ticket->code;
            $ticket->save();

            // Gửi email
            Mail::to($request->email)->send(new TicketMail($ticket));

            DB::commit();

            return redirect()->route('registrations.success', $ticket->id)
                ->with('success', 'Đặt vé thành công! Vé đã được gửi vào email.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }


    public function success($ticketId) // trang thành công
    {
        $ticket = Ticket::with('order.event')->findOrFail($ticketId);
        return view('registrations.success', compact('ticket'));
    }
}