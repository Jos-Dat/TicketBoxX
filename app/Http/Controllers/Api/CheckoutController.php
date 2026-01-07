<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Seat;
use App\Models\Order;
use App\Models\Event;

class CheckoutController extends Controller
{
    public function checkout(Request $request, Event $event)
    {
        $request->validate([
            'seats' => 'required|array|min:1',
            'seats.*.seat_code' => 'required|string',
            'seats.*.hold_token' => 'required|string',
        ]);

        return DB::transaction(function () use ($request, $event) {

            $total = 0;
            $lockedSeats = [];

            foreach ($request->seats as $item) {

                $seat = Seat::where('event_id', $event->id)
                    ->where('seat_code', $item['seat_code'])
                    ->where('status', 'hold')
                    ->where('hold_token', $item['hold_token'])
                    ->lockForUpdate()
                    ->first();

                abort_if(!$seat, 422, 'Seat invalid');
                abort_if(
                    $seat->hold_expire_at && $seat->hold_expire_at->isPast(), 422, 'Seat hold expired');

                $lockedSeats[] = $seat;
                $total += $seat->price;
            }

            // VNPay yêu cầu >= 5,000
            abort_if($total < 5000, 422, 'Order amount must be at least 5,000 VND');

            $order = Order::create([
                'user_id'      => auth()->id(),
                'event_id'     => $event->id,
                'total_amount' => $total,
                'status'       => 'pending',
                'expires_at'   => now()->addMinutes(10),
            ]);

            foreach ($lockedSeats as $seat) {
                $order->items()->create([
                    'seat_id' => $seat->id,
                    'price'   => $seat->price,
                ]);

                // (chờ thanh toán)
                $seat->update([
                    'status' => 'hold',
                ]);
            }

            return response()->json([
                'redirect'  => route('orders.confirm', $order),
            ]);
        });
    }
}