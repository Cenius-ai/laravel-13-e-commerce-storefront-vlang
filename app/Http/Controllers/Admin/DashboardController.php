<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $revenueTotal = Order::where('payment_status', 'paid')->sum('total');

        return view('admin.dashboard', compact(
            'totalProducts', 'totalCategories', 'totalOrders', 'totalUsers',
            'recentOrders', 'revenueTotal'
        ));
    }
}
