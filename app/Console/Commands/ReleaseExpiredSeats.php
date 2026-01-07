<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Seat;
use App\Events\SeatStatusChanged;

class ReleaseExpiredSeats extends Command
{
    protected $signature = 'seats:release-expired';
    protected $description = 'Release expired seat holds and broadcast realtime';

    public function handle()
    {
        $expiredSeats = Seat::where('status', 'hold')
            ->whereNotNull('hold_expire_at')
            ->where('hold_expire_at', '<', now())
            ->get();

        foreach ($expiredSeats as $seat) {
            $seat->update([
                'status'         => 'available',
                'held_by'        => null,
                'hold_token'     => null,
                'hold_expire_at' => null,
            ]);

            broadcast(new SeatStatusChanged(
                $seat->event_id,
                $seat->seat_code,
                'available'
            ));
        }

        $this->info("Released {$expiredSeats->count()} expired seats.");
    }
}