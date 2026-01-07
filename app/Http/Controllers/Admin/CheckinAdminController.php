<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
class CheckinAdminController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('order.event')
            ->where('is_checked_in', true)
            ->orderByDesc('checked_in_at')
            ->paginate(20);

        return view('staff.checkin', compact('tickets'));
    }
}