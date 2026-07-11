<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MenuItem;
use App\Models\Testimonial;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::where('is_available', true)->get();
        $testimonials = Testimonial::where('is_visible', true)->get();

        $user = auth()->user();
        $orders = [];
        if ($user && $user->role === 'customer') {
            $orders = \App\Models\Order::where('user_id', $user->id)
                ->with('orderItems.menuItem')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $favoriteMenus = MenuItem::select('menu_items.id', 'menu_items.name', \Illuminate\Support\Facades\DB::raw('SUM(order_items.quantity) as total_ordered'))
            ->join('order_items', 'menu_items.id', '=', 'order_items.menu_item_id')
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderBy('total_ordered', 'desc')
            ->take(5)
            ->get();

        return Inertia::render('Welcome', [
            'menuItems' => $menuItems,
            'testimonials' => $testimonials,
            'orders' => $orders,
            'favoriteMenus' => $favoriteMenus,
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
        ]);
    }
}
