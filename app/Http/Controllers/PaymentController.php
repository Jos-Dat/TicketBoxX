<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\VnpayService;
use App\Jobs\GenerateTicketPdfJob;
use App\Jobs\SendTicketEmailJob;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Events\SeatStatusChanged;
use App\Models\Ticket;

class PaymentController extends Controller
{
    /**
     * Bắt đầu thanh toán (redirect VNPAY)
     */
    public function start(Order $order, VnpayService $vnpay)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        abort_if($order->expires_at->isPast(), 410);
        abort_if($order->status !== 'pending', 409);

        $payment = Payment::create([
            'order_id' => $order->id,
            'amount'   => $order->total_amount,
            'method'   => 'vnpay',
            'status'   => 'pending',
        ]);

        $url = $vnpay->createPaymentUrl($order, $payment);

        $order->update(['status' => 'paying']);
        return redirect()->away($url);
    }
    /**
     * VNPay return
     */
    public function vnpayReturn(Request $request, VnpayService $vnpay)
    {
        if (!$vnpay->verifyReturn($request->all())) {
            abort(400, 'Invalid VNPay signature');
        }

        $txnRef = $request->vnp_TxnRef;
        [$orderId] = explode('_', $txnRef);

        $order = Order::findOrFail($orderId);

        if ($request->vnp_ResponseCode === '00') {

            DB::transaction(function () use ($order) {
                $order->update(['status' => 'paid']);

                foreach ($order->items as $item) {
                    $seat = $item->seat;

                    // cập nhật ghế đã bán
                    $seat->update([
                        'status'         => 'sold',
                        'held_by'        => null,
                        'hold_token'     => null,
                        'hold_expire_at' => null,
                    ]);
                    // dd($order->buyer_email);
                    // TẠO TICKET THEO GHẾ
                    $ticket = Ticket::create([
                        
                        'order_id'   => $order->id,
                        'seat_id'    => $seat->id,
                        'qr_code'    => Str::uuid(), // TOKEN QUÉT QR
                    ]);
                    // dd($ticket);
                    // TẠO PDF + GỬI MAIL CHO TỪNG TICKET
                    GenerateTicketPdfJob::dispatch($ticket->id)
                        ->chain([
                            new SendTicketEmailJob($ticket->id),
                        ]);
                    broadcast(new SeatStatusChanged(
                        $seat->event_id,
                        $seat->seat_code,
                        'sold'
                    ));
                }
            });
            return redirect()->route('orders.success', $order);
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'failed']);

            foreach ($order->items as $item) {
                $seat = $item->seat;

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
        });
        return redirect('/')
            ->with('error', 'Thanh toán bị huỷ hoặc thất bại');
    }

    /**
     * Build URL VNPay
     */

}