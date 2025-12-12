<?php
namespace App\Http\Controllers;
use App\Models\Event;
use App\Models\EventSeat;
use Illuminate\Http\Request;  
class EventController extends Controller
{
    public function index(Request $request) // hiển thị danh sách sự kiện
    {
        $search = $request->input('search');
        $query = Event::orderBy('created_at', 'desc');
        if ($search) {
            $query->where("title", "like", "%$search%");
        }
        if ($request->location) {
            $query->where("location", "like", "%{$request->location}%");
        }
        if ($request->date) {
            $query->whereDate('start_time', $request->date);
        }
        $events = $query->paginate(10);

        return view('events.index', compact('events'));
    }

    public function show($slug) // hiển thị chi tiết sự kiện
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $seats = $event->has_seatmap
            ? $event->seats()->orderBy('seat_code')->get()
            : collect();

        return view('events.show', compact('event','seats'));
    }

    public function seatmap($eventId) // hiển thị sơ đồ chỗ ngồi
    {
        $event = EventSeat::findOrFail($eventId);
        // Lấy toàn bộ ghế của sự kiện
        $seats = \App\Models\EventSeat::where('event_id', $eventId)
            ->with('ticketType')
            ->orderBy('row')
            ->orderBy('col')
            ->get();
        // gom ghế theo từng hàng
        $rows = [];
        foreach ($seats as $seat) {
            $rows[$seat->row][] = $seat;
        }

        return view('events.seatmap', compact('event', 'rows'));
    }

    public function checkout(Request $request, $id) // trang thanh toán
    {
        $event = Event::findOrFail($id);
        $seat = null;
        if($request ->has('seat_id')) {
            $seat = $event->seats()->find($request->seat_id);
        
        }

        return view('events.checkout', compact('event', 'seat'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Event::create($validatedData);
        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $event = Event::findOrFail($id);
        $event->update($validatedData);
        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }
}