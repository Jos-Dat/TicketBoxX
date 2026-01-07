<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
class ReleaseExpiredOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:release-expired-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orders = Order::where('status', 'pending')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($orders as $order) {
            DB::transaction(function () use ($order) {
                $order->update(['status' => 'expired']);

                foreach ($order->items as $item) {
                    $item->seat->update(['status' => 'available']);
                }
            });
        }
    }
}