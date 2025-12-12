<?php 
namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\EventSeat;
use App\Jobs\GenerateTicketPdfJob;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class OrderController extends Controller
{
    public function checkout(Request $request, $eventId)
    {
        // Xử lý logic checkout ở đây
        $event = Event::findOrFail($eventId);
        $seatIds = $request->input('seat_ids', []);
        if (is_string($seatIds)) {
            $seatIds = json_decode($seatIds, true) ?? [];
        }

        $items = [];
        foreach ($seatIds as $seatId) {
            $seat = EventSeat::where('event_id', $eventId)
                ->where('id', $seatId)
                ->where('status', 'available')
                ->first();
            if (!$seat) continue;

            $price = optional($seat->ticketType)->price ?? $seat->price ?? 0;
            $items[] = [
                'seat_id' => $seat->id,
                'ticket_type_id' => $seat->ticket_type_id,
                'price' => $price,
                'seat_code' => $seat->seat_code,
            ];
        }
        if (empty($items)) {
            return back()->with('error', 'Không có ghế hợp lệ');
        }

        $total = array_sum(array_column($items, 'price'));
        return view('orders.checkout', compact('event', 'items', 'total'));
    }

    public function create(Request $request)
    {
        // Xử lý logic tạo đơn hàng ở đây
        $request->validate([
            'event_id' => 'required|integer',
            'user_name' => 'required|string|max:191',
            'user_email' => 'required|email',
            'payment_method' => 'required|string',
            
        ]);

        $items = $request->input('items', []); // mảng các item
        if (empty($items)) {
            return back()->with('error', 'Không có vé nào được chọn');
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'event_id' => $request->event_id,
                'user_id' => Auth::id() ?? null,
                'total_amount' => floatval($request->total_amount),
                'status' => 'pending',
                'payment_method' => $request->payment_method,
            ]);

            foreach ($items as $it) {

                // khoá ghế nếu có
                EventSeat::where('id', $it['seat_id'])->update(['status' => 'booked']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_type_id' => $it['ticket_type_id'],
                    'seat_id' => $it['seat_id'] ?? null,
                    'price' => floatval($it['price']),
                    'quantity' => 1,
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Không thể tạo đơn hàng: ' . $e->getMessage());
        }

        // nếu phương thức thanh toán là mock (thử nghiệm) thì đánh dấu đơn hàng là đã thanh toán ngay
        if ($request->payment_method === 'mock') {
            $order->status = 'paid';
            $order->payment_method = 'mock';
            $order->payment_reference = 'MOCK-' . now()->timestamp;
            $order->save();
            // Tạo vé và gửi email 
            GenerateTicketPdfJob::dispatch($order);

            return redirect()->route('orders.success', ['order' => $order->id])
                ->with('success', 'Thanh toán mock thành công. Vé đang được tạo và gửi qua email.');
        }

        // Chuyển đến trang thanh toán
        return redirect()->route('payment.start', ['order' => $order->id, 'method' => $request->payment_method]);
    }
    

    public function success(Order $orderId)
    {
        // Xử lý logic sau khi đơn hàng thành công ở đây
        $order = Order::with('tickets')->findOrFail($orderId);

        return view('orders.success', compact('order'));
    }
}