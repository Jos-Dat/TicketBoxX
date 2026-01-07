<?php
namespace App\Http\Controllers;
use App\Models\Event;
use App\Models\EventSeat;
use Illuminate\Http\Request;  
use App\Models\Seat;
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

        return view('events.show', compact('event'));
    }

    public function seatmap($slug)
    {
        $event = Event::where('slug', $slug)->with('seats')
            ->firstOrFail();
            
        abort_if(!$event->has_seatmap, 404);

        return view('events.seatmap', compact('event'));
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
}