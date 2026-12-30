<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_category_and_product_pages_load(): void
    {
        $child = $this->makeLeafCategory();
        $product = $this->makeProduct($child);

        $this->get(route('category', $child))->assertOk();
        $this->get(route('products.show', $product))->assertOk();
    }

    public function test_guest_can_add_to_cart_and_checkout_with_cod(): void
    {
        $child = $this->makeLeafCategory();
        $product = $this->makeProduct($child, ['stock' => 10, 'price' => 1000]);

        \Livewire\Livewire::test(\App\Livewire\Storefront\ProductDetail::class, ['product' => $product])
            ->call('addToCart')
            ->assertDispatched('cart-updated');

        $this->get(route('cart'))->assertOk();

        \Livewire\Livewire::test(\App\Livewire\Storefront\Checkout::class)
            ->set('name', 'Test Customer')
            ->set('email', 'customer@example.com')
            ->set('phone', '03001234567')
            ->set('address', '123 Test Street')
            ->set('city', 'Lahore')
            ->set('payment_method', 'cod')
            ->call('placeOrder');

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Test Customer',
            'payment_method' => 'cod',
        ]);

        $order = Order::first();
        $this->get(route('orders.show', ['orderNumber' => $order->order_number]))->assertOk();
    }

    public function test_admin_can_access_admin_panel(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders'))->assertOk();
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    private function makeLeafCategory(): Category
    {
        $parent = Category::create(['name' => 'Bags', 'slug' => 'bags-'.uniqid()]);

        return Category::create(['parent_id' => $parent->id, 'name' => 'Tote Bags', 'slug' => 'tote-bags-'.uniqid()]);
    }

    private function makeProduct(Category $category, array $overrides = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Test Tote Bag',
            'slug' => 'test-tote-bag-'.uniqid(),
            'sku' => 'TEST-'.uniqid(),
            'price' => 3500,
            'stock' => 5,
            'image' => 'https://picsum.photos/seed/test/800/800',
        ], $overrides));
    }
}
