<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Seat;
use App\Models\Section;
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
        return view('admin.events.form', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'status' => 'required|in:draft,published',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'capacity' => 'nullable|integer|min:1',
            'banner' => 'nullable|image',
        ]);
        $data['slug'] = Str::slug($data['title']) . '-' . time();
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('banners', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Tạo sự kiện thành công');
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
        return view('admin.events.form', compact('event'));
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
        return redirect()->route('admin.events.index')->with('success', 'Sự kiện đã được cập nhật thành công.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        Seat::where('event_id', $event->id)->delete();
        Section::where('event_id', $event->id)->delete();
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Đã xoá sự kiện và seat map');
    }
}