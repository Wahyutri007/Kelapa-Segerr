<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_requires_login_after_guest_adds_product(): void
    {
        $this->seed();

        $product = Product::firstOrFail();

        $this->post(route('cart.add', $product), [
            'quantity' => 2,
            'checkout' => 1,
        ])->assertRedirect(route('checkout.show'));

        $this->get(route('checkout.show'))->assertRedirect(route('login'));
    }

    public function test_customer_checkout_creates_order_and_redirects_to_whatsapp(): void
    {
        $this->seed();

        $product = Product::firstOrFail();
        $user = User::where('is_admin', false)->firstOrFail();

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Pelanggan Uji',
                'customer_phone' => '081234567891',
                'customer_address' => 'Kampus 3',
                'fulfillment_method' => 'pickup',
                'payment_method' => 'qris',
                'notes' => 'Tanpa es terlalu banyak',
            ]);

        $response->assertRedirectContains('https://wa.me/6285263000915');
        $this->assertSame(1, Order::count());
        $this->assertDatabaseHas('order_items', [
            'product_name' => $product->name,
            'quantity' => 2,
        ]);
    }

    public function test_admin_can_open_dashboard(): void
    {
        $this->seed();

        $admin = User::where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Kelapa Seger');
    }
}
