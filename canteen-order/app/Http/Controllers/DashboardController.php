<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = Order::whereDate('created_at', today());

        return view('dashboard', [
            'todayOrders'  => (clone $today)->count(),
            'todaySales'   => (clone $today)
                ->where('status', '!=', 'Cancelled')->sum('total_amount'),
            'pendingCount' => Order::whereIn('status',
                ['Pending', 'Preparing'])->count(),
            'menuCount'    => MenuItem::count(),
            'customerCount' => Customer::count(),
            'lowStock'     => MenuItem::with('category')
                ->where('stock_qty', '<=', 5)
                ->orderBy('stock_qty')->limit(5)->get(),
            'recentOrders' => Order::with('customer')
                ->latest()->limit(5)->get(),
        ]);
    }
}
