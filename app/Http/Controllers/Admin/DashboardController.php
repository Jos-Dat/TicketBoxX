<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Xử lý khoảng ngày lọc
        $from = $request->from ? Carbon::parse($request->from)->startOfDay() : Carbon::now()->subDays(6)->startOfDay();
        $to   = $request->to   ? Carbon::parse($request->to)->endOfDay()   : Carbon::now()->endOfDay();


        $totalEvents = Event::count();

        // Tổng đơn trong khoảng ngày
        $totalOrders = Order::whereBetween('created_at', [$from, $to])->count();

        $totalRevenue = Order::whereBetween('created_at', [$from, $to])->sum('total_amount');

        // Tổng số vé bán ra
        $totalTickets = Ticket::whereBetween('created_at', [$from, $to])->count();

        // Số check-in trong khoảng ngày
        $totalCheckins = Ticket::where('is_checked_in', true)
            ->whereBetween('checked_in_at', [$from, $to])
            ->count();
        // dữ liệu theo ngày để render biểu đồ
        $labels = [];
        $revenueData = [];
        $ordersData = [];

        $start = $from->copy();
        while ($start->lte($to)) {
            $day = $start->format('Y-m-d');
            $labels[] = $day;

            $revenueData[] = (float) Order::whereDate('created_at', $day)->sum('total_amount');
            $ordersData[]  = Order::whereDate('created_at', $day)->count();

            $start->addDay();
        }

        // Top sự kiện theo doanh thu 
        $events = Event::select('events.id', 'events.title')
            ->selectRaw('COALESCE(SUM(orders.total_amount), 0) as revenue')
            ->leftJoin('orders', 'orders.event_id', '=', 'events.id')
            ->groupBy('events.id', 'events.title')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();


        return view('admin.dashboard', compact(
            'from',
            'to',
            'totalEvents',
            'totalOrders',
            'totalRevenue',
            'totalTickets',
            'totalCheckins',
            'labels',
            'revenueData',
            'ordersData',
            'events'
        ));
    }
    public function event(Event $event)
    {
        $totalRevenue = $event->orders()->sum('total_amount');

        $totalTickets = Ticket::whereHas('order', function ($q) use ($event) {
            $q->where('event_id', $event->id);
        })->count();

        $checkedIn = Ticket::whereHas('order', function ($q) use ($event) {
            $q->where('event_id', $event->id);
        })->where('is_checked_in', true)->count();

        $recentCheckins = Ticket::with('order')
            ->whereHas('order', fn($q) => $q->where('event_id', $event->id))
            ->where('is_checked_in', true)
            ->latest('checked_in_at')
            ->take(10)
            ->get();

        return view('admin.events.dashboard', compact(
            'event',
            'totalRevenue',
            'totalTickets',
            'checkedIn',
            'recentCheckins'
        ));
    }
}