<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Section;
use App\Models\Seat;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use DOMDocument;
use DOMXPath;

class SeatMapController extends Controller
{
    // show upload form
    public function uploadForm(Event $event)
    {
        return view('admin.seatmap.upload', compact('event'));
    }

    // save uploaded SVG in storage/app/public/svgs/
    public function upload(Request $request, Event $event)
    {
        $request->validate(['svg' => 'required|file|mimes:svg,xml,txt']);
        $path = $request->file('svg')->store('svgs', 'public');
        $event->svg_path = $path;
        $event->has_seatmap = true;
        $event->save();

        return redirect()->route('admin.seatmap.index', $event->id)
            ->with('success', 'Upload SVG thành công. Bạn có thể parse để tạo ghế.');
    }

    // index: show seatmap viewer + controls
    public function index(Event $event)
    {
        // load existing sections & seats info
        $sections = $event->sections()->get();
        $seats = $event->seats()->with('section')->orderBy('seat_code')->get();
        return view('admin.seatmap.index', compact('event', 'sections', 'seats'));
    }

    // parse SVG: find elements with id attributes => create seats (admin imports)
    public function parse(Request $request, Event $event)
    {
        Seat::where('event_id', $event->id)->delete();
        Section::where('event_id', $event->id)->delete();

        if (!$event->svg_path || !Storage::disk('public')->exists($event->svg_path)) {
            return back()->with('error', 'Chưa upload SVG');
        }

        $svg = Storage::disk('public')->get($event->svg_path);

        libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $doc->loadXML($svg);

        $xpath = new DOMXPath($doc);
        $xpath->registerNamespace('svg', 'http://www.w3.org/2000/svg');

        // LẤY GROUP SECTION (CÓ namespace)
        $groups = $xpath->query('//svg:g[@data-section]');
        $created = 0;

        foreach ($groups as $group) {
            $sectionName = trim($group->getAttribute('data-section'));
            if (!$sectionName) continue;

            $section = Section::create([
                'event_id' => $event->id,
                'name' => $sectionName,
                'svg_group_id' => $sectionName,
            ]);

            // LẤY GHẾ
            $seats = $xpath->query('.//svg:*[@id]', $group);

            foreach ($seats as $node) {
                $seatCode = strtoupper(trim($node->getAttribute('id')));
                if (!preg_match('/^[A-Z]+\d+$/', $seatCode)) continue;

                Seat::create([
                    'event_id' => $event->id,
                    'seat_code' => $seatCode,
                    'row' => preg_match('/^([A-Z]+)/', $seatCode, $m) ? $m[1] : null,
                    'number' => preg_match('/(\d+)$/', $seatCode, $m2) ? (int)$m2[1] : null,
                    'section_id' => $section->id,
                    'price' => 0,
                    'status' => 'available',
                ]);

                $created++;
            }
        }

        return back()->with('success', "Đã tạo $created ghế và section từ SVG");
    }

    public function updateSectionPrice(Request $request, Event $event,Section $section) {
        $price = (float) $request->price;

        // optional: check section thuộc event
        if ($section->event_id !== $event->id) {
            abort(403, 'Section không thuộc event');
        }

        $section->update([
            'price' => $price
        ]);

        Seat::where('section_id', $section->id)
            ->update(['price' => $price]);

        return back()->with('success', 'Đã cập nhật giá khu vực');
    }
}