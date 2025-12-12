<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SeatMapTemplate;
use App\Models\SeatMapTemplateSeat;
use App\Models\Event;
use App\Models\EventSeat;
use App\Models\TicketType;
use Illuminate\Support\Facades\DB;

class SeatTemplateController extends Controller
{
    // danh sách template
    public function index()
    {
        $templates = SeatMapTemplate::orderBy('name')->get();
        return view('admin.templates.index', compact('templates'));
    }

    // form tạo/import
    public function create()
    {
        return view('admin.templates.create');
    }

    // lưu template + import CSV (hoặc lưu layout_data tiện lợi)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $template = SeatMapTemplate::create([
            'name' => $request->name,
            'description' => $request->description,
            'note' => $request->note,
        ]);

        // CSV expected: seat_code,area_code,row,col
        $path = $request->file('file')->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        foreach ($rows as $i => $r) {
            // nếu có header (ví dụ A1,... ), 
            $seatCode = trim($r[0] ?? '');
            if (!$seatCode) continue;
            $area = trim($r[1] ?? 'BASE');
            $row = $r[2] ?? null;
            $col = isset($r[3]) ? (int)$r[3] : null;

            SeatMapTemplateSeat::create([
                'template_id' => $template->id,
                'seat_code' => $seatCode,
                'area_code' => $area,
                'row' => $row,
                'col' => $col,
            ]);
        }

        return redirect()->route('admin.templates.index')->with('success', 'Tạo template thành công');
    }

    // show template detail
    public function show(SeatMapTemplate $template)
    {
        $seats = $template->seats()->orderBy('seat_code')->get();
        return view('admin.templates.show', compact('template', 'seats'));
    }

    // trả về danh sách area code có trong template (JSON) để frontend render input prices
    public function areas(SeatMapTemplate $template)
    {
        // Nếu bạn lưu layout_data JSON (mảng 'areas' hay 'segments'), chúng ta tìm tất cả tên area
        $areas = [];

        if ($template->layout_data && is_array($template->layout_data)) {
            $data = $template->layout_data;
            if (isset($data['areas']) && is_array($data['areas'])) {
                foreach ($data['areas'] as $a) $areas[] = $a['name'];
            }
            if (isset($data['segments']) && is_array($data['segments'])) {
                foreach ($data['segments'] as $s) $areas[] = $s['name'];
            }
            if (isset($data['sections']) && is_array($data['sections'])) {
                foreach ($data['sections'] as $s) $areas[] = $s['name'];
            }
        }

        // fallback: if seats exist for template, collect from seat rows
        if (empty($areas)) {
            $areas = $template->seats()->pluck('area_code')->unique()->values()->all();
        }

        // ensure unique & return array
        $areas = array_values(array_unique($areas));
        return response()->json($areas);
    }


    /**
     * Áp template vào event
     * Request expected:
     * - prices: array area_code => price
     * - option overwrite: replace existing seats (we delete then create)
     */
    public function applyToEvent(Request $request, SeatMapTemplate $template, Event $event)
    {
        $prices = $request->input('prices', []); // hoặc 'prices' key
        if (empty($prices)) {
            return back()->with('error', 'Bạn phải nhập giá cho ít nhất 1 khu vực');
        }

        DB::beginTransaction();
        try {
            $areaToTicketType = [];
            foreach ($prices as $area => $price) {
                $tt = \App\Models\TicketType::firstOrCreate(
                    ['event_id' => $event->id, 'name' => $area],
                    ['price' => $price, 'stock' => 9999]
                );
                // cập nhật price nếu khác
                if ((float)$tt->price != (float)$price) {
                    $tt->price = (float)$price;
                    $tt->save();
                }
                $areaToTicketType[$area] = $tt->id;
            }

            // xoá ghế cũ & tạo lại
            EventSeat::where('event_id', $event->id)->delete();

            foreach ($template->seats as $s) {
                $ticketTypeId = $areaToTicketType[$s->area_code] ?? null;
                EventSeat::create([
                    'event_id' => $event->id,
                    'ticket_type_id' => $ticketTypeId,
                    'seat_code' => $s->seat_code,
                    'row' => $s->row,
                    'col' => $s->col,
                    'status' => 'available',
                ]);
            }

            DB::commit();
            return redirect()->route('admin.seats.index', $event->id)->with('success', 'Áp template thành công');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }
}