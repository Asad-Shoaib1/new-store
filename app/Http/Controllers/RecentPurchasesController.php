<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;

class RecentPurchasesController extends Controller
{
    public function __invoke()
    {
        $orders = Order::query()
            ->where('purchase_popup_consent', true)
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subDays(7))
            ->whereHas('items.product')
            ->with('items.product')
            ->latest()->limit(10)->get();

        $purchases = $orders->map(function (Order $order) {
            $item = $order->items->first(fn ($item) => $item->product !== null);

            return [
                'type' => 'purchase',
                'key' => hash_hmac('sha256', (string) $order->id, config('app.key')),
                'firstName' => Str::limit(preg_split('/\s+/u', trim($order->customer_name))[0] ?: 'A customer', 30),
                'city' => Str::limit(trim($order->city), 60),
                'product' => $item->product->name,
                'image' => $item->product->image,
                'url' => route('products.show', $item->product),
            ];
        })->values();

        $featured = Product::query()
            ->where('is_featured', true)
            ->where('stock', '>', 0)
            ->latest()->limit(10)->get()
            ->map(fn (Product $product) => [
                'type' => 'featured',
                'key' => 'featured-'.$product->id,
                'product' => $product->name,
                'image' => $product->image,
                'url' => route('products.show', $product),
            ])->values();

        return response()->json(['purchases' => $purchases, 'featured' => $featured])->header('Cache-Control', 'no-store');
    }
}
