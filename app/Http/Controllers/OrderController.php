<?php 
namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Seat;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller
{
    public function pay(Order $order)
    {
        // bảo mật: chỉ chủ đơn mới được trả tiền
        abort_if($order->user_id !== auth()->id(), 403);
        // không cho trả tiền đơn hết hạn / đã trả
        abort_if(
            $order->status !== 'pending' ||
                ($order->expires_at && $order->expires_at->isPast()),
            410,
            'Order expired or invalid'
        );

        return view('orders.pay', compact('order'));
    }

    public function placeOrder(Request $request, Event $event)
    {
        $request->validate([
            'seats' => 'required|array|min:1',
            'seats.*' => 'string',
        ]);

        DB::transaction(function () use ($request, $event, &$order) {

            // LẤY GHẾ TỪ DB
            $seats = Seat::where('event_id', $event->id)
                ->whereIn('seat_code', $request->seats)
                ->where('status', 'available')
                ->lockForUpdate()
                ->get();

            if ($seats->count() !== count($request->seats)) {
                abort(400, 'Ghế không hợp lệ');
            }
            // TÍNH TỔNG TIỀN 
            $totalAmount = $seats->sum('price');
            // TẠO ORDER
            $order = Order::create([
                'user_id' => auth()->id(),
                'event_id' => $event->id,
                'buyer_name' => $request->name,
                'buyer_email' => $request->email,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'expires_at' => now()->addMinutes(15),
            ]);

            // TẠO ORDER ITEMS
            foreach ($seats as $seat) {
                $order->items()->create([
                    'seat_id' => $seat->id,
                    'price' => $seat->price,
                ]);

                // giữ ghế
                $seat->update(['status' => 'reserved']);
            }
        });

        return redirect()->route('payment.start', $order);
    }
    public function confirm(Order $order)
    {
        // bảo mật
        abort_if($order->user_id !== auth()->id(), 403);

        // load event + items + seat
        $order->load(['event', 'items.seat']);

        return view('orders.confirm', [
            'order' => $order,
            'event' => $order->event,
            'items' => $order->items,
            'total' => $order->total_amount,
        ]);
    }


    public function confirmSubmit(Request $request, Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        abort_if($order->status !== 'pending', 409);

        $request->validate([
            'buyer_name'  => 'required|string|max:255',
            'buyer_email' => 'required|email',
        ]);

        $order->update([
            'buyer_name'  => $request->buyer_name,
            'buyer_email' => $request->buyer_email,
        ]);

        return redirect()->route('payment.start', $order);
    }

    public function success(Order $order)
    {
        abort_if($order->status !== 'paid', 404);
        return view('orders.success', compact('order'));
    }
    public function show(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        return view('orders.show', compact('order'));
    }
}