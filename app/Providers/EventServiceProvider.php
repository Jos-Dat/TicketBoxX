<?php
namespace App\Providers;
use App\Models\Seat;
use Illuminate\Auth\Events\Logout;
use App\Events\SeatStatusChanged;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
class EventServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::listen(Logout::class, function (Logout $event) {
            if (!$event->user) return;
            $owner = 'user:' . $event->user->id;
            Seat::where('status', 'hold')
                ->where('held_by', $owner)
                ->get()
                ->each(function ($seat) {
                    $seat->update([
                        'status'         => 'available',
                        'held_by'        => null,
                        'hold_expire_at' => null,
                        'hold_token'     => null,
                    ]);
                    // broadcast realtime
                    broadcast(new SeatStatusChanged(
                        $seat->event_id,
                        $seat->seat_code,
                        'available'
                    ));
                });
        });
    }
}