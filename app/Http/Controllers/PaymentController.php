<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class PaymentController extends Controller
{
    // Bắt đầu thanh toán (user chọn payment method)
    // Hiện tại: hỗ trợ 'mock', 'momo', 'vnpay'
    public function start(Request $request, Order $order)
    {
        // validate order belongs to session/user etc (đơn giản skip)
        $method = $request->get('method', 'mock');

        // tạo record payment pending
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $order->total_amount,
            'method' => $method,
            'status' => 'pending',
        ]);

        if ($method === 'mock') {
            // giả lập thanh toán thành công (dùng để test)
            $payment->status = 'success';
            $payment->transaction_id = 'MOCK-' . now()->timestamp;
            $payment->paid_at = now();
            $payment->save();

            // cập nhật order
            $order->status = 'paid';
            $order->payment_method = 'mock';
            $order->payment_reference = $payment->transaction_id;
            $order->save();

            // dispatch tạo ticket + pdf ở listener (ở đây ta tạo ticket ngay và dispatch job)
            // nhưng đơn giản ta redirect về route thành công
            return redirect()->route('orders.success', ['order' => $order->id]);
        }

        if ($method === 'momo') {
            // ------------------------
            // Cụ thể: MoMo cần partnerCode, accessKey, secretKey, endpoint
            // Mình viết template để bạn điền .env
            // ------------------------
            $endpoint = config('services.momo.endpoint'); // ví dụ
            $partnerCode = config('services.momo.partner_code');
            $accessKey = config('services.momo.access_key');
            $secretKey = config('services.momo.secret_key');
            $returnUrl = route('payment.momo_callback'); // redirect user
            $notifyUrl = route('payment.momo_notify'); // webhook

            // tạo request body theo docs MoMo (ví dụ)
            $requestId = Str::uuid()->toString();
            $orderId = $order->id . '-' . time();

            $amount = (string) $order->total_amount;

            // tạo signature (tùy theo docs MoMo)
            $rawHash = "partnerCode={$partnerCode}&accessKey={$accessKey}&requestId={$requestId}&amount={$amount}&orderId={$orderId}&orderInfo=Payment for order {$order->id}&returnUrl={$returnUrl}&notifyUrl={$notifyUrl}";
            $signature = hash_hmac('sha256', $rawHash, $secretKey);

            $body = [
                'partnerCode' => $partnerCode,
                'accessKey' => $accessKey,
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $orderId,
                'orderInfo' => "Payment for order {$order->id}",
                'returnUrl' => $returnUrl,
                'notifyUrl' => $notifyUrl,
                'requestType' => 'captureWallet',
                'signature' => $signature,
            ];

            // gọi API MoMo (thực tế)
            $resp = Http::post($endpoint, $body);
            // log cho debug
            Log::info('momo_start', ['req' => $body, 'resp' => $resp->json()]);

            // MoMo trả về payUrl để redirect user
            $payUrl = $resp->json('payUrl') ?? null;
            if ($payUrl) {
                // lưu transaction id tạm
                $payment->transaction_id = $requestId;
                $payment->payload = json_encode($resp->json());
                $payment->save();

                // redirect user sang payUrl
                return redirect()->away($payUrl);
            } else {
                return back()->with('error', 'Không thể khởi tạo thanh toán MoMo: ' . json_encode($resp->json()));
            }
        }

        if ($method === 'vnpay') {
            // VNPay template: build payment URL và redirect (tham khảo docs VNPay)
            $vnpUrl = config('services.vnpay.url');
            $vnpReturn = route('payment.vnpay_return');
            $vnpTmnCode = config('services.vnpay.tmn_code');
            $vnpHashSecret = config('services.vnpay.hash_secret');

            $vnp_TxnRef = $order->id . time();
            $vnp_OrderInfo = "Payment for order {$order->id}";
            $vnp_Amount = $order->total_amount * 100; // VNPAY amount in VND * 100
            $vnp_CreateDate = date('YmdHis');

            $data = [
                'vnp_Version' => '2.1.0',
                'vnp_TmnCode' => $vnpTmnCode,
                'vnp_Amount' => $vnp_Amount,
                'vnp_Command' => 'pay',
                'vnp_CreateDate' => $vnp_CreateDate,
                'vnp_CurrCode' => 'VND',
                'vnp_IpAddr' => $request->ip(),
                'vnp_Locale' => 'vn',
                'vnp_OrderInfo' => $vnp_OrderInfo,
                'vnp_ReturnUrl' => $vnpReturn,
                'vnp_TxnRef' => $vnp_TxnRef,
            ];

            ksort($data);
            $query = http_build_query($data, '', '&', PHP_QUERY_RFC3986);
            $hashData = $query;
            $vnp_SecureHash = hash_hmac('sha512', $hashData, $vnpHashSecret);
            $paymentUrl = $vnpUrl . '?' . $query . '&vnp_SecureHash=' . $vnp_SecureHash;

            $payment->transaction_id = $vnp_TxnRef;
            $payment->payload = json_encode($data);
            $payment->save();

            return redirect()->away($paymentUrl);
        }

        return back()->with('error', 'Phương thức thanh toán không hỗ trợ');
    }

    // MoMo notify webhook (server-to-server)
    public function momoNotify(Request $request)
    {
        // MoMo sẽ POST dữ liệu khi thanh toán xong
        // Cần validate signature & idempotency
        $payload = $request->all();
        Log::info('momo_notify', $payload);

        // Tìm payment theo orderId hoặc requestId
        // Ở đây phụ thuộc vào cách bạn lưu transaction
        // Giả sử orderId chứa $order->id (như trên)
        $orderIdRaw = $payload['orderId'] ?? null;
        if ($orderIdRaw) {
            $orderIdParts = explode('-', $orderIdRaw);
            $orderId = $orderIdParts[0] ?? null;
            $order = Order::find($orderId);
            if ($order) {
                // idempotency: kiểm tra payment đã success chưa
                $payment = Payment::where('order_id', $order->id)->where('status', 'pending')->first();
                if ($payment) {
                    // kiểm tra resultCode
                    $resultCode = $payload['resultCode'] ?? null;
                    if ($resultCode == 0) {
                        $payment->status = 'success';
                        $payment->transaction_id = $payload['transId'] ?? $payment->transaction_id;
                        $payment->paid_at = now();
                        $payment->payload = json_encode($payload);
                        $payment->save();

                        // mark order paid (idempotent)
                        $order->status = 'paid';
                        $order->payment_method = 'momo';
                        $order->payment_reference = $payment->transaction_id;
                        $order->save();

                        // TODO: tạo ticket, dispatch job gửi email...
                    } else {
                        $payment->status = 'failed';
                        $payment->payload = json_encode($payload);
                        $payment->save();
                    }
                }
            }
        }

        // trả về 200 cho MoMo
        return response('OK', 200);
    }

    // VNPay return (user redirect back)
    public function vnpayReturn(Request $request)
    {
        // VNPay trả dữ liệu via GET
        $params = $request->all();
        Log::info('vnpay_return', $params);

        // Validate secure hash
        // Kiểm tra vnp_ResponseCode == 00 => success
        $txnRef = $params['vnp_TxnRef'] ?? null;
        if ($txnRef) {
            // tìm payment by transaction_id
            $payment = Payment::where('transaction_id', $txnRef)->first();
            if ($payment && $params['vnp_ResponseCode'] == '00') {
                $payment->status = 'success';
                $payment->paid_at = now();
                $payment->payload = json_encode($params);
                $payment->save();

                $order = $payment->order;
                $order->status = 'paid';
                $order->payment_method = 'vnpay';
                $order->payment_reference = $payment->transaction_id;
                $order->save();

                // TODO: dispatch ticket creation job
                return redirect()->route('orders.success', ['order' => $order->id])->with('success', 'Thanh toán thành công');
            }
        }

        return redirect()->route('events.index')->with('error', 'Thanh toán thất bại hoặc bị huỷ');
    }

    // Endpoint để test callback local (optional)
    public function testCallback(Request $request)
    {
        return response()->json(['ok' => true, 'payload' => $request->all()]);
    }
}
