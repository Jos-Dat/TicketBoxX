<?php

namespace App\Jobs;

use App\Models\Seat;
use App\Events\SeatStatusChanged;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ReleaseSeatIfExpired implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $seatId
    ) {}

    public function handle(): void
    {
        $seat = Seat::find($this->seatId);

        if (!$seat) return;

        // đã bán / đã nhả rồi thì bỏ
        if ($seat->status !== 'hold') return;

        // chưa hết hạn → bỏ
        if (!$seat->hold_expire_at || $seat->hold_expire_at->isFuture()) {
            return;
        }
        $seat->update([
            'status'         => 'available',
            'held_by'        => null,
            'hold_expire_at' => null,
            'hold_token'     => null,
        ]);
        broadcast(new SeatStatusChanged(
            $seat->event_id,
            $seat->seat_code,
            'available'
        ));
    }
}