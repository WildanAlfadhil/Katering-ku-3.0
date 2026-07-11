<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Inertia\Inertia;

class CustomerDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        // Get total orders for this user
        $totalOrders = \App\Models\Order::where('user_id', $user->id)->count();

        // Get Top 5 Favorite Menus (Global)
        $favoriteMenus = MenuItem::select('menu_items.id', 'menu_items.name', 'menu_items.price', \DB::raw('SUM(order_items.quantity) as total_sold'))
            ->join('order_items', 'menu_items.id', '=', 'order_items.menu_item_id')
            ->groupBy('menu_items.id', 'menu_items.name', 'menu_items.price')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Get Recent Testimonials
        $testimonials = \App\Models\Testimonial::where('is_visible', true)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return Inertia::render('Customer/DashboardReal', [
            'totalOrders' => $totalOrders,
            'favoriteMenus' => $favoriteMenus,
            'testimonials' => $testimonials,
        ]);
    }

    public function menu()
    {
        $menuItems = MenuItem::where('is_available', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('Customer/Menu', [
            'menuItems' => $menuItems,
        ]);
    }

    public function cart()
    {
        return Inertia::render('Customer/Cart');
    }
}
