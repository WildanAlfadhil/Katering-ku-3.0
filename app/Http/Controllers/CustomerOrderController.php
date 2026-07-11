<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('orderItems.menuItem')
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:30',
            'customer_address' => 'required|string',
            'delivery_date'    => 'required|date|after:today',
            'notes'            => 'nullable|string|max:1000',
            'items'            => 'required|array|min:1',
            'items.*.id'       => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $totalPrice = 0;
            $orderLines = [];

            foreach ($validated['items'] as $item) {
                $menu = MenuItem::findOrFail($item['id']);
                $subtotal = $menu->price * $item['quantity'];
                $totalPrice += $subtotal;
                $orderLines[] = [
                    'menu_item_id' => $menu->id,
                    'quantity'     => $item['quantity'],
                    'price'        => $menu->price,
                ];
            }

            $order = Order::create([
                'user_id'          => Auth::id(),
                'customer_name'    => $validated['customer_name'],
                'customer_phone'   => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'delivery_date'    => $validated['delivery_date'],
                'notes'            => $validated['notes'] ?? null,
                'total_price'      => $totalPrice,
                'status'           => 'pending',
            ]);

            foreach ($orderLines as $line) {
                $order->orderItems()->create($line);
            }
        });

        return redirect()->route('customer.orders')
            ->with('success', 'Pesanan Anda berhasil dibuat! Kami akan segera memprosesnya.');
    }
}
