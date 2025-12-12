<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventSeat;
use App\Models\TicketType;


class SeatAdminController extends Controller
{
    public function index(Event $event)
        {
            $seats = $event->seats()->orderBy('seat_code')->get();
            return view('admin.seats.index', compact('event', 'seats'));
        }
        public function create(Event $event)
        {
            $ticketTypes = $event -> ticketTypes;
            return view('admin.seats.create', compact('event', 'ticketTypes'));
        }
        // Hàm xử lý import ghế từ file CSV
        public function import(Request $request, Event $event)
        {
            $request->validate([
                'file' => 'required|file|mimes:csv,txt',
            ]);
            $path = $request->file('file')->getRealPath();
            $rows = array_map('str_getcsv', file($path));
        // sample import loop
        foreach ($rows as $i => $row) {
            if ($i === 0) continue; // nếu header
            [$seatCode, $area, $rowName, $col] = array_pad($row, 4, null);
            // tìm ticket_type for area (optionally create default)
            $ticketType = TicketType::firstOrCreate(['event_id' => $event->id, 'name' => ($area ?: 'BASE')], ['price' => ($defaultPrice ?? 0), 'stock' => 1000]);
            EventSeat::updateOrCreate(
                ['event_id' => $event->id, 'seat_code' => trim($seatCode)],
                ['ticket_type_id' => $ticketType->id, 'row' => $rowName, 'col' => $col, 'status' => 'available']
            );
        }

        return back()->with('success', 'Import ghế thành công.');
    }
}
