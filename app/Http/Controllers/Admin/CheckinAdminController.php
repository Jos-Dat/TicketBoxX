<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Request;
use App\Models\Ticket;

use function Symfony\Component\Clock\now;

class CheckinAdminController extends Controller
{
    public function index(Request $request)
    {
        $tickets = Ticket::with('order.event')
            ->whereNotNull('checked_in_at')
            ->orderBy('checked_in_at', 'desc')
            ->paginate(20);

        return view('admin.checkin.index', compact('tickets'));
    }

    public function xacnhanCheckin(Ticket $ticket)
    {
        $ticket -> update([ 'checked_in_at' => now()]);

        return back()-> with('success', 'Checkin thành công.');
    }
}