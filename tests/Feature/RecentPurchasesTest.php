<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecentPurchasesTest extends TestCase
{
    use RefreshDatabase;

    private function purchase(array $overrides = []): Order
    {
        $category = Category::firstOrCreate(['slug' => 'bags'], ['name' => 'Bags']);
        $product = Product::firstOrCreate(['slug' => 'tote'], [
            'name' => 'Everyday Tote', 'category_id' => $category->id, 'sku' => 'TOTE',
            'price' => 3500, 'stock' => 5, 'image' => '/media/catalog/handbag-tan.jpg',
        ]);
        $order = Order::create(array_merge([
            'order_number' => 'ORD-'.uniqid(), 'customer_name' => 'Ayesha Khan',
            'email' => 'private@example.com', 'phone' => '03001234567',
            'address' => 'Private address', 'city' => 'Lahore', 'payment_method' => 'stripe',
            'payment_status' => 'paid', 'status' => 'processing', 'total' => 3500,
            'purchase_popup_consent' => true,
        ], $overrides));
        $order->items()->create(['product_id' => $product->id, 'name_snapshot' => $product->name,
            'price_snapshot' => 3500, 'qty' => 1, 'subtotal' => 3500]);

        return $order;
    }

    public function test_feed_only_exposes_consented_public_fields(): void
    {
        $order = $this->purchase();
        $response = $this->getJson('/recent-purchases')->assertOk()
            ->assertJsonCount(1, 'purchases')->assertJsonPath('purchases.0.firstName', 'Ayesha')
            ->assertJsonPath('purchases.0.city', 'Lahore')->assertJsonPath('purchases.0.product', 'Everyday Tote');
        foreach (['Khan', $order->email, $order->phone, $order->address, $order->order_number] as $private) {
            $response->assertDontSee($private);
        }
    }

    public function test_unpaid_cancelled_old_and_unconsented_orders_are_hidden(): void
    {
        $this->purchase(['payment_status' => 'pending']);
        $this->purchase(['payment_status' => 'failed']);
        $this->purchase(['status' => 'cancelled']);
        $this->purchase(['purchase_popup_consent' => false]);
        $old = $this->purchase();
        $old->created_at = now()->subDays(8);
        $old->save();
        $this->getJson('/recent-purchases')->assertOk()->assertJsonCount(0, 'purchases');
    }

    public function test_orders_for_deleted_products_are_hidden(): void
    {
        $this->purchase()->items->first()->product->delete();
        $this->getJson('/recent-purchases')->assertOk()->assertJsonCount(0, 'purchases');
    }
    public function test_featured_picks_are_in_stock_and_have_no_customer_claims(): void
    {
        $product = $this->purchase(['purchase_popup_consent' => false])->items->first()->product;
        $product->update(['is_featured' => true]);
        $this->getJson('/recent-purchases')->assertOk()
            ->assertJsonCount(0, 'purchases')->assertJsonCount(1, 'featured')
            ->assertJsonPath('featured.0.type', 'featured')
            ->assertJsonPath('featured.0.product', 'Everyday Tote')
            ->assertDontSee('Ayesha')->assertDontSee('Lahore');
        $product->update(['stock' => 0]);
        $this->getJson('/recent-purchases')->assertJsonCount(0, 'featured');
        $product->update(['stock' => 5, 'is_featured' => false]);
        $this->getJson('/recent-purchases')->assertJsonCount(0, 'featured');
    }
}
