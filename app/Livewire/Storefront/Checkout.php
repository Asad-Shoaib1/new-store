<?php

namespace App\Livewire\Storefront;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\StripeClient;

#[Layout('layouts.storefront')]
#[Title('Checkout — Vellora')]
class Checkout extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $city = '';

    public string $payment_method = 'cod';

    public bool $purchase_popup_consent = false;

    public function mount()
    {
        if (app(CartService::class)->count() < 1) {
            return $this->redirectRoute('cart');
        }
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'address' => ['required', 'string', 'min:8', 'max:500'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'payment_method' => ['required', 'in:cod,stripe'],
            'purchase_popup_consent' => ['boolean'],
        ];
    }

    public function placeOrder()
    {
        $this->validate();

        $cart = app(CartService::class);
        $items = $cart->items();

        if ($items->isEmpty()) {
            return $this->redirectRoute('cart');
        }

        $order = DB::transaction(function () use ($items) {
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => $this->name,
                'purchase_popup_consent' => $this->purchase_popup_consent,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'city' => $this->city,
                'payment_method' => $this->payment_method,
                'payment_status' => 'pending',
                'status' => 'pending',
                'total' => (int) $items->sum('subtotal'),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'name_snapshot' => $item->product->name,
                    'price_snapshot' => $item->product->display_price,
                    'qty' => $item->qty,
                    'subtotal' => $item->subtotal,
                ]);
            }

            return $order;
        });

        if ($this->payment_method === 'cod') {
            $cart->clear();
            $this->dispatch('cart-updated');

            return $this->redirectRoute('orders.show', ['orderNumber' => $order->order_number]);
        }

        // Card payment via Stripe Checkout.
        try {
            $stripe = new StripeClient(config('services.stripe.secret'));

            $session = $stripe->checkout->sessions->create([
                'mode' => 'payment',
                'customer_email' => $this->email,
                'line_items' => $items->map(fn ($item) => [
                    'quantity' => $item->qty,
                    'price_data' => [
                        'currency' => 'pkr',
                        'unit_amount' => $item->product->display_price * 100,
                        'product_data' => [
                            'name' => $item->product->name,
                        ],
                    ],
                ])->values()->all(),
                'metadata' => [
                    'order_number' => $order->order_number,
                ],
                'success_url' => route('checkout.stripe.success')
                    .'?order='.$order->order_number
                    .'&session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout'),
            ]);

            $order->update(['stripe_session_id' => $session->id]);

            // The cart is intentionally NOT cleared here — only on confirmed payment.
            return redirect()->away($session->url);
        } catch (\Throwable $e) {
            Log::error('Stripe checkout session creation failed', [
                'order_number' => $order->order_number,
                'exception' => $e->getMessage(),
            ]);

            $order->update(['payment_status' => 'failed']);

            $this->addError('payment_method', 'We could not reach the payment provider. Please try again, or choose Cash on Delivery.');
        }
    }

    protected function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    public function render()
    {
        $cart = app(CartService::class);

        return view('livewire.storefront.checkout', [
            'items' => $cart->items(),
            'subtotal' => $cart->subtotal(),
        ]);
    }
}
