<?php
namespace App\Services;
use App\Models\Order;
use App\Models\Payment;
class VnpayService
{
    public function createPaymentUrl(Order $order, Payment $payment): string
    {
        $vnp_Url        = config('services.vnpay.url');
        $vnp_Returnurl  = config('services.vnpay.return_url');
        $vnp_TmnCode    = config('services.vnpay.tmn_code');
        $vnp_HashSecret = config('services.vnpay.hash_secret');

        $vnp_TxnRef = $order->id . '_' . time();

        $inputData = [
            "vnp_Version"    => "2.1.0",
            "vnp_TmnCode"    => $vnp_TmnCode,
            "vnp_Amount"     => (int)($order->total_amount * 100),
            "vnp_Command"    => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode"   => "VND",
            "vnp_IpAddr"     => request()->ip(),
            "vnp_Locale"     => "vn",
            "vnp_OrderInfo"  => "Thanh toan don hang " . $order->id,
            "vnp_OrderType"  => "billpayment",
            "vnp_ReturnUrl"  => $vnp_Returnurl,
            "vnp_TxnRef"     => $vnp_TxnRef,
        ];
        ksort($inputData);
        $hashData = '';
        $query = '';
        foreach ($inputData as $key => $value) {
            $hashData .= ($hashData ? '&' : '')
                . urlencode($key) . '=' . urlencode($value);
        
            $query .= ($query ? '&' : '')
                . urlencode($key) . '=' . urlencode($value);
        }
        
        $vnp_SecureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);        
        $payment->update([
            'txn_ref' => $vnp_TxnRef
        ]);
        logger()->info('VNP_HASH_DATA', [$hashData]);
        logger()->info('VNP_HASH', [$vnp_SecureHash]);
        logger()->info('VNP_FULL_URL', [
            $vnp_Url . '?' . $query . '&vnp_SecureHashType=SHA512&vnp_SecureHash=' . $vnp_SecureHash
        ]);
        return $vnp_Url 
            . "?" . $query  
            . "&vnp_SecureHashType=SHA512"
            . "&vnp_SecureHash=" . $vnp_SecureHash;
    }
    /**
     * Verify chữ ký VNPay trả về
     */
    public function verifyReturn(array $data): bool
    {
        $vnp_HashSecret = config('services.vnpay.hash_secret');

        $secureHash = $data['vnp_SecureHash'] ?? '';
        unset($data['vnp_SecureHash'], $data['vnp_SecureHashType']);
        ksort($data);
        $hashData = '';
        $i = 0;
        foreach ($data as $key => $value) {
            if ($i == 1) {
                $hashData .= '&';
            }
            $hashData .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
        $calculatedHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        return hash_equals($calculatedHash, $secureHash);
    }
}