<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'required|string',
            'delivery_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            $whatsappUrl = DB::transaction(function () use ($validated) {
                $totalPrice = 0;
                $orderItemsData = [];
                
                // Fetch actual menu items from DB to verify pricing
                $menuItemIds = collect($validated['items'])->pluck('id');
                $menuItems = MenuItem::whereIn('id', $menuItemIds)->get()->keyBy('id');

                foreach ($validated['items'] as $item) {
                    $menuItem = $menuItems->get($item['id']);
                    
                    if (!$menuItem || !$menuItem->is_available) {
                        throw new \Exception("Menu item {$item['id']} is not available.");
                    }

                    $itemPrice = (float) $menuItem->price;
                    $subtotal = $itemPrice * $item['quantity'];
                    $totalPrice += $subtotal;

                    $orderItemsData[] = [
                        'menu_item_id' => $menuItem->id,
                        'quantity' => $item['quantity'],
                        'price' => $itemPrice,
                        'menu_name' => $menuItem->name // for formatting message later
                    ];
                }

                // Create Order
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_address' => $validated['customer_address'],
                    'delivery_date' => $validated['delivery_date'],
                    'notes' => $validated['notes'] ?? null,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                ]);

                // Create Order Items
                foreach ($orderItemsData as $itemData) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_item_id' => $itemData['menu_item_id'],
                        'quantity' => $itemData['quantity'],
                        'price' => $itemData['price'],
                    ]);
                }

                // Format WhatsApp Message
                $whatsappNumber = env('WHATSAPP_NUMBER', '6289529971254');
                
                $message = "*Pesanan Baru - Kateringku*\n";
                $message .= "=============================\n";
                $message .= "*Detail Pelanggan:*\n";
                $message .= "Nama: " . $order->customer_name . "\n";
                $message .= "No. HP: " . $order->customer_phone . "\n";
                $message .= "Tanggal Kirim: " . $order->delivery_date->format('d M Y') . "\n";
                $message .= "Alamat: " . $order->customer_address . "\n";
                if ($order->notes) {
                    $message .= "Catatan: " . $order->notes . "\n";
                }
                $message .= "\n*Daftar Menu:*\n";
                
                foreach ($orderItemsData as $itemData) {
                    $subtotalFormatted = "Rp " . number_format($itemData['price'] * $itemData['quantity'], 0, ',', '.');
                    $priceFormatted = "Rp " . number_format($itemData['price'], 0, ',', '.');
                    $message .= "- " . $itemData['menu_name'] . " (" . $itemData['quantity'] . "x @ " . $priceFormatted . ") = " . $subtotalFormatted . "\n";
                }
                
                $totalFormatted = "Rp " . number_format($totalPrice, 0, ',', '.');
                $message .= "\n*Total Bayar: " . $totalFormatted . "*\n";
                $message .= "=============================\n";
                $message .= "Terima kasih telah memesan di Kateringku!";

                $encodedMessage = urlencode($message);
                $whatsappUrl = "https://api.whatsapp.com/send?phone=" . $whatsappNumber . "&text=" . $encodedMessage;

                return $whatsappUrl;
            });

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil disimpan.',
                'whatsapp_url' => $whatsappUrl,
            ]);

        } catch (\Exception $e) {
            Log::error('Order creation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
