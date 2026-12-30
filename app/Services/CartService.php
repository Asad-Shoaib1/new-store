<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session-based shopping cart for guest checkout.
 *
 * The cart is stored in the session as [product_id => qty].
 */
class CartService
{
    protected const SESSION_KEY = 'cart';

    public function add(int $productId, int $qty = 1): void
    {
        $cart = $this->raw();
        $cart[$productId] = ($cart[$productId] ?? 0) + max(1, $qty);
        $this->clampToStock($cart, $productId);
        $this->persist($cart);
    }

    public function updateQty(int $productId, int $qty): void
    {
        $cart = $this->raw();

        if ($qty < 1) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
            $this->clampToStock($cart, $productId);
        }

        $this->persist($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->persist($cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Cart line items hydrated with products.
     *
     * @return Collection<int, object{product: Product, qty: int, subtotal: int}>
     */
    public function items(): Collection
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return collect();
        }

        $products = Product::with('category')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->map(function (int $qty, int $productId) use ($products) {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                return (object) [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $product->display_price * $qty,
                ];
            })
            ->filter()
            ->values();
    }

    public function subtotal(): int
    {
        return (int) $this->items()->sum('subtotal');
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    /**
     * @return array<int, int>
     */
    protected function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    /**
     * @param  array<int, int>  $cart
     */
    protected function persist(array $cart): void
    {
        session([self::SESSION_KEY => $cart]);
    }

    /**
     * @param  array<int, int>  $cart
     */
    protected function clampToStock(array &$cart, int $productId): void
    {
        $stock = (int) Product::whereKey($productId)->value('stock');

        if ($stock < 1) {
            unset($cart[$productId]);

            return;
        }

        $cart[$productId] = min($cart[$productId], $stock);
    }
}
