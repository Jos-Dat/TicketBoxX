<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function process(Request $request, $registrationId)
    {
        // Xử lý thanh toán và xác nhận đăng ký
        return "Processing checkout for registration ID: " . $registrationId;
    }
}