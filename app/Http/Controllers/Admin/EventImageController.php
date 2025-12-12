<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventImageController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'images.*' => 'image|max:5120'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->images as $file) {
                $path = $file->store("events/{$event->id}", 'public');

                EventImage::create([
                    'event_id' => $event->id,
                    'path' => $path
                ]);
            }
        }
        return back()->with('success', 'Upload ảnh thành công');
    }
    public function destroy(Event $event, EventImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Đã xóa ảnh');
    }
}
