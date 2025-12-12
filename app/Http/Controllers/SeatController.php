<?php

namespace App\Http\Controllers;

use App\Models\EventSeat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SeatController extends Controller
{
    // LOCK seat
    public function lock(Request $request)
    {
        $request->validate([
            'event_id' => 'required|integer',
            'seat_code' => 'required|string',
        ]);

        $eventId = $request->event_id;
        $seatCode = $request->seat_code;

        $seat = EventSeat::where('event_id', $eventId)
            ->where('seat_code', $seatCode)->first();

        if (!$seat) {
            return response()->json(['status' => 'failed', 'message' => 'Ghế không tồn tại'], 404);
        }

        if ($seat->status !== 'available') {
            return response()->json(['status' => 'failed', 'message' => 'Ghế đã được đặt'], 409);
        }


        // owner = session + userId để tránh unlock nhầm
        $key = "seat:{$eventId}:{$seatCode}";
        $owner = session()->getId() . '-' . (Auth::id() ?? 'guest');

        $locked = Redis::set($key, $owner, 'NX', 'EX', 600); // 10minus

        if (!$locked) {
            return response()->json(['status' => 'failed', 'message' => 'Ghế đang được người khác giữ'], 409);
        }

        // update DB status to locked
        $seat->status = 'locked';
        $seat->locked_until = Carbon::now()->addMinutes(10);
        $seat->save();

        return response()->json(['status' => 'success', 'message' => 'Đã giữ ghế', 'expires_in' => 600]);
    }

    // UNLOCK seat
    public function unlock(Request $request)
    {
        $request->validate([
            'event_id' => 'required|integer',
            'seat_code' => 'required|string',
        ]);

        $eventId = $request->event_id;
        $seatCode = $request->seat_code;
        $key = "seat:{$eventId}:{$seatCode}";

        Redis::del($key);

        $seat = EventSeat::where('event_id', $eventId)->where('seat_code', $seatCode)->first();
        if ($seat) {
            $seat->status = 'available';
            $seat->locked_until = null;
            $seat->save();
        }

        return response()->json(['status' => 'success', 'message' => 'Đã mở giữ ghế']);
    }
}
