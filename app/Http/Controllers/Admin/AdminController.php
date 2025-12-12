<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Event;
use App\Models\OrderItem;
use App\Models\Ticket;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // Lấy ngày cần lọc
        $from = $request->input('from_date');
        $to = $request->input('to_date');

        // Nếu không thì mặc định 30 ngày gần nhất
        if (!$from || !$to) {
            $from = Carbon::now()->subDays(30)->startOfDay();
            $to = Carbon::now()->endOfDay();
        }

        $totalRevenue = Order::whereBetween('created_at', [$from, $to])
            ->sum('total_amount');

        // Tổng đơn hàng
        $totalOrders = Order::whereBetween('created_at', [$from, $to])
            ->count();

        // Tổng vé đã bán (OrderItem)
        $totalTickets = OrderItem::whereBetween('created_at', [$from, $to])
            ->sum('quantity');

        // Tổng check-in
        $totalCheckin = Ticket::whereNotNull('checked_in_at')
            ->count();

        // Top sự kiện bán chạy
        $topEvents = Event::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->take(5)
            ->get();

        // Dữ liệu biểu đồ doanh thu theo ngày
        $chartData = Order::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalTickets',
            'totalCheckin',
            'topEvents',
            'chartData',
            'from',
            'to'
        ));
    }
}
