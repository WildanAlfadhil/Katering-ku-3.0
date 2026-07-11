<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        // Get total orders and total revenue
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');

        // Get Top 5 Favorite Menus (Global)
        $favoriteMenus = MenuItem::select('menu_items.id', 'menu_items.name', 'menu_items.price', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->join('order_items', 'menu_items.id', '=', 'order_items.menu_item_id')
            ->groupBy('menu_items.id', 'menu_items.name', 'menu_items.price')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Get Recent Testimonials
        $testimonials = Testimonial::orderByDesc('created_at')->limit(3)->get();

        return Inertia::render('Admin/Dashboard', [
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'favoriteMenus' => $favoriteMenus,
            'testimonials' => $testimonials,
        ]);
    }
}
