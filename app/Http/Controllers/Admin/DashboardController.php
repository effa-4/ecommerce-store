<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Order;


class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products'=>Product::count(),
            'total_orders'=>Order::count(),
            'total_users'=>User::where('is_admin', false)->count(),
            'total_categories'=>Category::count(),
            'total_revenue'=>Order::sum('total'),
            'recent_orders'=>Order::with('user')->latest()->take(5)->get(),
        ];

        return view('admin.dashboard', $stats);
    }
}
