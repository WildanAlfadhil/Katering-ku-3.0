<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use Inertia\Inertia;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems.menuItem')
            ->orderBy('created_at', 'desc')
            ->get();

        $favoriteMenus = \App\Models\MenuItem::select('menu_items.id', 'menu_items.name', \Illuminate\Support\Facades\DB::raw('SUM(order_items.quantity) as total_ordered'))
            ->join('order_items', 'menu_items.id', '=', 'order_items.menu_item_id')
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderBy('total_ordered', 'desc')
            ->take(5)
            ->get();

        return Inertia::render('Admin/Orders', [
            'orders' => $orders,
            'favoriteMenus' => $favoriteMenus,
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,processing,completed,cancelled',
        ]);

        $order->update([
            'status' => $validated['status']
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
