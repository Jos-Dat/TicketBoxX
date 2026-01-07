<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventApiController extends Controller
{
    public function show(Event $event)
    {
        $sections = $event->sections()->get(['id', 'name', 'svg_group_id']);
        return response()->json([
            'id' => $event->id,
            'title' => $event->title,
            'start_time' => $event->start_time,
            'end_time' => $event->end_time,
            'svg' => $event->svg_path ? asset('storage/' . $event->svg_path) : null,
            'sections' => $sections,
        ]);
    }
}