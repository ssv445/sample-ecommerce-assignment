<?php

namespace App\Jobs;

use App\Mail\DailySalesReport;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        $today = Carbon::today();

        $orders = Order::whereDate('created_at', $today)
            ->with('items.product')
            ->get();

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();

        $productsSold = OrderItem::whereHas('order', function ($query) use ($today) {
            $query->whereDate('created_at', $today);
        })
        ->with('product')
        ->get()
        ->groupBy('product_id')
        ->map(function ($items) {
            return [
                'product' => $items->first()->product,
                'quantity' => $items->sum('quantity'),
                'revenue' => $items->sum(function ($item) {
                    return $item->price * $item->quantity;
                }),
            ];
        })
        ->values();

        $adminEmail = config('mail.admin_email', 'admin@example.com');

        Mail::to($adminEmail)->send(new DailySalesReport(
            $today,
            $totalSales,
            $totalOrders,
            $productsSold
        ));
    }
}
