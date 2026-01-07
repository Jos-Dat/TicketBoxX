<?php
namespace App\Http\Controllers\Api;
use App\Events\SeatStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Jobs\ReleaseSeatIfExpired;

class SeatApiController extends Controller
{
    public function index(Event $event)
    {
        $seats = Seat::where('event_id', $event->id)
            ->with('section')
            ->get();

        return response()->json(
            $seats->map(fn($s) => [
                'seatId'         => $s->seat_code,
                'row'            => $s->row,
                'number'         => $s->number,
                'section'        => $s->section?->name,
                'price'          => (float) $s->price,
                'status'         => $s->status,
                'held_by'        => $s->held_by,
                'hold_expire_at' => optional($s->hold_expire_at)->toIso8601String(),
                'hold_token'     => $s->hold_token,
            ])
        );
    }

    public function hold(Request $request, Event $event, string $seatId)
    {
        $userId = auth()->id();
        abort_unless($userId, 401);

        $ttl = 600; // 10 phút
        $owner = 'user:' . $userId;

        return DB::transaction(function () use ($event, $seatId, $ttl, $owner) {

            $seat = Seat::where('event_id', $event->id)
                ->where('seat_code', $seatId)
                ->lockForUpdate()
                ->firstOrFail();

            // GHẾ ĐANG HOLD
            if ($seat->status === 'hold') {

                // ĐÃ HẾT HẠN → NHẢ NGAY
                if ($seat->hold_expire_at && $seat->hold_expire_at->isPast()) {

                    $seat->update([
                        'status'         => 'available',
                        'held_by'        => null,
                        'hold_expire_at' => null,
                        'hold_token'     => null,
                    ]);

                    // broadcast ghế rảnh NGAY
                    DB::afterCommit(function () use ($event, $seat) {
                        broadcast(new SeatStatusChanged(
                            $event->id,
                            $seat->seat_code,
                            'available'
                        ));
                    });
                } else {
                    //CÒN HẠN → CHẶN
                    return response()->json([
                        'msg' => 'Ghế đang được giữ'
                    ], 409);
                }
            }

            // GIỮ GHẾ
            $expiresAt = now()->addSeconds($ttl);

            $seat->update([
                'status'         => 'hold',
                'held_by'        => $owner,
                'hold_expire_at' => $expiresAt,
                'hold_token'     => Str::uuid(),
            ]);
            dispatch(
                new ReleaseSeatIfExpired($seat->id)
            )->delay($expiresAt);

            // broadcast ghế đang giữ
            DB::afterCommit(function () use ($event, $seat, $owner, $expiresAt) {
                broadcast(new SeatStatusChanged(
                    $event->id,
                    $seat->seat_code,'hold',
                    $owner,
                    $expiresAt->toIso8601String()
                ));
            });

            return response()->json([
                'expires_at' => $expiresAt->toIso8601String(),
                'hold_token' => $seat->hold_token,
            ]);
        });
    }

    public function release(Request $request, Event $event, string $seatId)
    {
        $userId = auth()->id();
        abort_unless($userId, 401);
        $owner = 'user:' . $userId;
        
        return DB::transaction(function () use ($event, $seatId, $owner) {
            $seat = Seat::where('event_id', $event->id)
                ->where('seat_code', $seatId)
                ->lockForUpdate()
                ->firstOrFail();
            if ($seat->status !== 'hold' || $seat->held_by !== $owner) {
                return response()->json(['msg' => 'Forbidden'], 403);
            }
            $seat->update([
                'status'         => 'available',
                'held_by'        => null,
                'hold_expire_at' => null,
                'hold_token'     => null,
            ]);
            DB::afterCommit(function () use ($event, $seat) {
                broadcast(new SeatStatusChanged(
                    $event->id,
                    $seat->seat_code,
                    'available'
                ));
            });

            return response()->json(['ok' => true]);
        });
    }
}