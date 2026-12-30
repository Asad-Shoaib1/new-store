<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class StripeCheckoutController extends Controller
{
    public function success(Request $request): RedirectResponse
    {
        $order = Order::where('order_number', $request->query('order'))->firstOrFail();

        $stripe = new StripeClient(config('services.stripe.secret'));
        $session = $stripe->checkout->sessions->retrieve($request->query('session_id'));

        if ($session->payment_status === 'paid' && $session->id === $order->stripe_session_id) {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);

            app(CartService::class)->clear();
        }

        return redirect()->route('orders.show', ['orderNumber' => $order->order_number]);
    }
}
