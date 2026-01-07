<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\StaffLog;
use App\Events\TicketCheckedIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckinController extends Controller
{
    public function index()
    {
        return view('staff.checkin');
    }
    public function verify(Request $request)
    {
        Log::info('CHECKIN HIT', $request->all());
        Log::info('USER', [
            'auth' => auth()->check(),
            'id' => auth()->id(),
        ]);

        if (!auth()->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Chưa đăng nhập'
            ], 401);
        }
        $request->validate([
            'qr' => 'required|string'
        ]);

        $ticket = Ticket::with('order.event')->where('qr_code', $request->qr)->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Vé không tồn tại'
            ]);
        }

        if ($ticket->is_checked_in) {
            return response()->json([
                'status' => 'duplicate',
                'message' => 'Vé đã check-in'
            ]);
        }

        $ticket->update([
            'is_checked_in' => true,
            'checked_in_at' => now(),
        ]);

        StaffLog::create([
            'staff_id' => auth()->id(),
            'ticket_id' => $ticket->id,
            'scanned_at' => now(),
            'status' => 'success',
            'raw_qr' => $request->qr
        ]);

        event(new TicketCheckedIn($ticket, auth()->user()));
        return response()->json([
            'status' => 'success',
            'event' => $ticket->order->event->title,
            'seat' => optional($ticket->seat)->name
        ]);
    }
}