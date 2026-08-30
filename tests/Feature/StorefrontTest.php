<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('NEOSHOP');
        $response->assertSee('FEATURED');
    }

    public function test_products_page_loads(): void
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('PRODUCTS');
    }

    public function test_category_browsing_works(): void
    {
        $cat = Category::where('slug', 'electronics')->first();
        $response = $this->get('/categories/' . $cat->slug);
        $response->assertStatus(200);
        $response->assertSee(strtoupper($cat->name));
    }

    public function test_product_detail_page_loads(): void
    {
        $product = Product::first();
        $response = $this->get('/products/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee($product->name);
    }

    public function test_cart_page_loads(): void
    {
        $response = $this->get('/cart');
        $response->assertStatus(200);
    }

    public function test_can_add_item_to_cart(): void
    {
        $product = Product::first();
        $response = $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        // Verify cart session data
        $cart = session()->get('cart');
        $this->assertNotNull($cart);
        $this->assertArrayHasKey($product->id, $cart);
        $this->assertEquals(2, $cart[$product->id]['quantity']);
    }

    public function test_can_update_cart_quantity(): void
    {
        $product = Product::first();
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->post('/cart/update', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $response->assertRedirect(route('cart.index'));
        $cart = session()->get('cart');
        $this->assertEquals(3, $cart[$product->id]['quantity']);
    }

    public function test_can_remove_item_from_cart(): void
    {
        $product = Product::first();
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->post('/cart/remove', [
            'product_id' => $product->id,
        ]);

        $response->assertRedirect(route('cart.index'));
        $cart = session()->get('cart');
        $this->assertArrayNotHasKey($product->id, $cart ?? []);
    }

    public function test_authenticated_user_can_checkout(): void
    {
        $user = User::where('email', 'cenius@cenius.ai')->first();
        $product = Product::where('stock', '>', 2)->first();

        $this->actingAs($user);
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->post('/checkout', [
            'shipping_name' => $user->name,
            'shipping_address' => $user->address ?? '123 Main St',
            'shipping_city' => $user->city ?? 'San Francisco',
            'shipping_state' => $user->state ?? 'CA',
            'shipping_zip' => $user->zip ?? '94102',
            'shipping_country' => $user->country ?? 'US',
            'shipping_phone' => $user->phone ?? '555-0100',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['user_id' => $user->id]);
        $this->assertDatabaseHas('order_items', ['name' => $product->name]);
    }

    public function test_search_works(): void
    {
        $response = $this->get('/search?q=coffee');
        $response->assertStatus(200);
    }

    public function test_login_page_shows_demo_hint(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('DEMO ACCOUNTS');
        $response->assertSee('cenius@cenius.ai');
    }

    public function test_demo_user_can_login(): void
    {
        $response = $this->post('/login', [
            'email' => 'cenius@cenius.ai',
            'password' => 'cenius',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_admin_user_can_access_admin(): void
    {
        $user = User::where('email', 'cenius@cenius.ai')->first();
        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_admin_can_create_product(): void
    {
        $user = User::where('email', 'cenius@cenius.ai')->first();
        $category = Category::first();

        $response = $this->actingAs($user)->post('/admin/products', [
            'name' => 'Test Product Admin',
            'description' => 'Admin-created product',
            'price' => '29.99',
            'stock' => '5',
            'category_id' => $category->id,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Test Product Admin']);
    }

    public function test_admin_can_view_orders(): void
    {
        $user = User::where('email', 'cenius@cenius.ai')->first();
        $response = $this->actingAs($user)->get('/admin/orders');
        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_admin(): void
    {
        $user = User::where('email', 'customer@example.com')->first();
        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(403);
    }

    public function test_unauthenticated_cannot_access_checkout(): void
    {
        $response = $this->get('/checkout');
        $response->assertRedirect('/login');
    }

    public function test_registration_works(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('users', ['email' => 'new@example.com']);
    }

    public function test_authenticated_user_can_view_order_history(): void
    {
        $user = User::where('email', 'cenius@cenius.ai')->first();
        $response = $this->actingAs($user)->get('/orders');
        $response->assertStatus(200);
        $response->assertSee('ORD-');
    }

    public function test_pages_have_viewport_meta_for_responsive(): void
    {
        $response = $this->get('/');
        $response->assertSee('viewport');
        $response->assertSee('width=device-width');
    }
}
