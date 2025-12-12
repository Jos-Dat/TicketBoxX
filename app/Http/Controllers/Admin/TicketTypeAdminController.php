<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\TicketType;

class TicketTypeAdminController extends Controller
{
    public function index(Event $event)
    {
        $ticketTypes = $event->ticketTypes()->get();

        return view('admin.tickettypes.index', compact('event', 'ticketTypes'));
    }

    public function create(Event $event)
    {
        return view('admin.tickettypes.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1'
        ]);

        TicketType::create([
            'event_id' => $event->id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock
        ]);

        return redirect()
            ->route('admin.tickettypes.index', $event->id)
            ->with('success', 'Đã thêm loại vé');
    }

    public function edit(Event $event, TicketType $ticketType)
    {
        return view('admin.tickettypes.edit', compact('event', 'ticketType'));
    }

    public function update(Request $request, Event $event, TicketType $ticketType)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1'
        ]);

        $ticketType->update($request->only(['name', 'description', 'price', 'stock']));

        return redirect()
            ->route('admin.tickettypes.index', $event->id)
            ->with('success', 'Đã cập nhật loại vé');
    }

    public function destroy(Event $event, TicketType $ticketType)
    {
        $ticketType->delete();

        return back()->with('success', 'Đã xóa loại vé');
    }
}
