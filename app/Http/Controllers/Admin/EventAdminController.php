<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\SeatMapTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\str;
use Svg\Tag\Rect;

class EventAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Event::orderBy('created_at', 'desc');

        if ($search) {
            $query->where("title", "like", "%$search%");
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }


        $events = $query->paginate(10);
       


        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $event = new Event();
        $templates = SeatmapTemplate::all();
        return view('admin.events.form', compact('event', 'templates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'start_time' => 'required|date',
            'end_time' => 'required|date',
        ]);
        $slug = $request->slug? : Str::slug($request->title). '-'. time();
        $event = Event::create([
            'title' => $request->title,
            'slug' => $slug,
            'description' => $request->description,
            'has_seatmap' => $request->has_seatmap ? true : false,
            'capacity' => $request->capacity,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'status' => $request->status,
            'banner' => $request->banner,
        ]);
        if ($request->hasFile('banner')) {
            $path = $request->file('banner')->store('banners', 'public');
            $event->banner = $path;
            $event->save();
        }
        // Lưu loại vé
        if ($request->tickettypes) {
            foreach ($request->tickettypes as $tt) {
                $event->ticketTypes()->create([
                    'name'  => $tt['name'],
                    'price' => $tt['price'],
                    'stock' => $tt['stock'],
                ]);
            }
        }
        if ($request->seatmap_template_id) {
            return redirect()->route('admin.templates.apply', [
                'template' => $request->seatmap_template_id,
                'event' => $event->id
            ]);
        }



        return redirect()->route('admin.events.index')->with('success', 'Sự kiện đã được tạo thành công.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.show', compact('event'));
        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        $templates = SeatMapTemplate::all();
        return view('admin.events.form', compact('event', 'templates'));;
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event = Event::findOrFail($id);
        $event -> update($request->only([
            'title',
            'slug',
            'description',
            'has_seatmap',
            'capacity',
            'start_time',
            'end_time',
            'location',
            'status',
            'banner',
        ]));
        if ($request->hasFile('banner')) {
            $path = $request->file('banner')->store('banners', 'public');
            $event->banner = $path;
        }
        $event->save();

        // Xóa vé cũ
        $event->ticketTypes()->delete();

        // Tạové mới
        if ($request->tickettypes) {
            foreach ($request->tickettypes as $tt) {
                $event->ticketTypes()->create([
                    'name'  => $tt['name'],
                    'price' => $tt['price'],
                    'stock' => $tt['stock'],
                ]);
            }
        }
        return redirect()->route('admin.events.index')->with('success', 'Sự kiện đã được cập nhật thành công.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Sự kiện đã được xóa thành công.');
    }
}