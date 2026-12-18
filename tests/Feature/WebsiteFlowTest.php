<?php

namespace Tests\Feature;

use App\Models\Chef;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Users;
use App\Models\menu as Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class WebsiteFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_runs_without_errors(): void
    {
        $this->seed();
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_auth_register_login_and_password_reset_flows(): void
    {
        Mail::fake();

        $this->get('/')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/forgot')->assertStatus(200);

        // Supports non-.com email domains
        $this->post('/regstore', [
            'name' => 'Alice',
            'email' => 'alice@example.in',
            'password' => 'secret123',
            'role' => 'customer',
        ])->assertRedirect(route('login'));

        $this->post('/logstore', [
            'email' => 'alice@example.in',
            'password' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->post('/forgot', ['email' => 'alice@example.in'])
            ->assertSessionHas('success');

        $tokenRow = DB::table('password_resets')->where('email', 'alice@example.in')->first();
        $this->assertNotNull($tokenRow);

        $this->get('/reset/' . $tokenRow->token)->assertStatus(200);

        $this->post('/reset', [
            'email' => 'alice@example.in',
            'token' => $tokenRow->token,
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('login'));

        $user = Users::where('email', 'alice@example.in')->first();
        $this->assertTrue(Hash::check('newpass123', $user->password));
    }

    public function test_deleted_session_user_is_redirected_cleanly(): void
    {
        $user = Users::create([
            'name' => 'Temp',
            'email' => 'temp@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $session = [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => 'customer',
        ];

        $user->delete();

        $this->withSession($session)
            ->get('/home')
            ->assertRedirect(route('login'));
    }

    public function test_customer_full_shopping_checkout_and_tracking_flow(): void
    {
        $customer = Users::create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $menu = Menu::create([
            'name' => 'Masala Dosa',
            'category' => 'Starters',
            'price' => 120.00,
            'image' => null,
        ]);

        $session = [
            'user_id' => $customer->id,
            'user_name' => $customer->name,
            'user_role' => 'customer',
        ];

        $this->withSession($session)->get('/home')->assertStatus(200);
        $this->withSession($session)->get('/menu')->assertStatus(200);
        $this->withSession($session)->get('/menu/search?query=Dosa')->assertStatus(200);
        $this->withSession($session)->get('/about')->assertStatus(200);
        $this->withSession($session)->get('/contact')->assertStatus(200);
        $this->withSession($session)->get('/ourchefs')->assertStatus(200);
        $this->withSession($session)->get('/random-game')->assertStatus(200);

        $this->withSession($session)->post('/contact', [
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'message' => 'Great food!',
        ])->assertSessionHas('success');

        $this->withSession($session)->postJson('/chatbot/message', [
            'message' => 'menu',
        ])->assertOk()->assertJsonStructure(['message']);

        // Add and update cart via menuUpdate, liveUpdate, and form cartupdate
        $this->withSession($session)->postJson('/cart/menu-update', [
            'menu_id' => $menu->id,
            'quantity' => 2,
        ])->assertOk()->assertJson(['quantity' => 2, 'cart_count' => 1]);

        $cart = DB::table('carts')->where('user_id', $customer->id)->first();
        $this->assertNotNull($cart);

        $this->withSession($session)->postJson('/cart/live-update', [
            'id' => $cart->id,
            'quantity' => 3,
        ])->assertOk()->assertJson(['quantity' => 3]);

        $this->withSession($session)->post('/update', [
            'quantities' => [$cart->id => 4],
        ])->assertRedirect(route('cart'));

        $this->assertDatabaseHas('carts', ['id' => $cart->id, 'quantity' => 4]);

        $this->withSession($session)->get('/cart')->assertStatus(200);
        $this->withSession($session)->get('/checkout')->assertStatus(200);

        $this->withSession($session)->post('/complete')->assertRedirect(route('menu'));
        $this->assertDatabaseCount('carts', 0);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('order_items', ['menu_id' => $menu->id, 'quantity' => 4]);

        $order = Order::first();
        $this->withSession($session)->get('/track-orders')->assertStatus(200);
        $this->withSession($session)->get('/track-orders/' . $order->id)->assertStatus(200);
        $this->withSession($session)->getJson('/customer/orders/fetch')->assertOk();
    }

    public function test_admin_and_chef_flows_including_updates_without_new_images(): void
    {
        Mail::fake();

        $admin = Users::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $chefUser = Users::create([
            'name' => 'Chef User',
            'email' => 'chef@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'chef',
        ]);

        $customer = Users::create([
            'name' => 'Customer',
            'email' => 'cust@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $adminSession = [
            'user_id' => $admin->id,
            'user_name' => $admin->name,
            'user_role' => 'admin',
        ];

        $chefSession = [
            'user_id' => $chefUser->id,
            'user_name' => $chefUser->name,
            'user_role' => 'chef',
        ];

        // Admin pages
        $this->withSession($adminSession)->get('/admin')->assertStatus(200);
        $this->withSession($adminSession)->get('/search')->assertStatus(200);
        $this->withSession($adminSession)->get('/menulist')->assertStatus(200);
        $this->withSession($adminSession)->get('/add')->assertStatus(200);
        $this->withSession($adminSession)->get('/admin/orders')->assertStatus(200);
        $this->withSession($adminSession)->get('/chefs')->assertStatus(200);
        $this->withSession($adminSession)->get('/cchefs')->assertStatus(200);
        $this->withSession($adminSession)->get('/chefs/create')->assertStatus(200);
        $this->withSession($adminSession)->get('/admin/messages')->assertStatus(200);
        $this->withSession($adminSession)->get('/admin/regusers')->assertStatus(200);
        $this->withSession($adminSession)->get('/chart')->assertStatus(200);
        $this->withSession($adminSession)->get('/admin/send-mail')->assertStatus(200);

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        // Create & update menu
        $this->withSession($adminSession)->post('/store', [
            'name' => 'Paneer Tikka',
            'category' => 'Starters',
            'price' => 199,
            'image' => UploadedFile::fake()->createWithContent('paneer.png', $tinyPng),
        ])->assertRedirect(route('menulist'));

        $menu = Menu::where('name', 'Paneer Tikka')->firstOrFail();
        $this->withSession($adminSession)->get('/edit/' . $menu->id)->assertStatus(200);
        $this->withSession($adminSession)->post('/update/' . $menu->id, [
            'name' => 'Paneer Tikka Masala',
            'category' => 'Main Course',
            'price' => 249,
        ])->assertRedirect(route('menulist'));

        // Create & update chef without uploading a new image
        $this->withSession($adminSession)->post('/chefs/store', [
            'name' => 'Chef Gordon',
            'role' => 'Head Chef',
            'image' => UploadedFile::fake()->createWithContent('chef.png', $tinyPng),
        ])->assertRedirect(route('admin.chefs.index'));

        $chef = Chef::where('name', 'Chef Gordon')->firstOrFail();
        $this->withSession($adminSession)->get('/chefs/edit/' . $chef->id)->assertStatus(200);
        $this->withSession($adminSession)->post('/chefs/update/' . $chef->id, [
            'name' => 'Chef Gordon R',
            'role' => 'Executive Chef',
        ])->assertRedirect(route('admin.chefs.index'));

        $this->assertDatabaseHas('chefs', ['id' => $chef->id, 'name' => 'Chef Gordon R']);

        // Admin cannot delete themselves
        $this->withSession($adminSession)->delete('/admin/regusers/' . $admin->id)
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Send mail
        $this->withSession($adminSession)->post('/admin/send-mail', [
            'email' => $customer->email,
            'subject' => 'Hello',
            'message' => 'Test announcement',
        ])->assertSessionHas('success');

        // Chef dashboard + order status updates
        $order = Order::create(['user_id' => $customer->id, 'status' => 'pending']);
        $order->items()->create(['menu_id' => $menu->id, 'quantity' => 2]);

        $this->withSession($chefSession)->get('/chef')->assertStatus(200);
        $this->withSession($chefSession)->get('/chefmenu')->assertStatus(200);
        $this->withSession($chefSession)->getJson('/chef/orders/json')->assertOk();
        $this->withSession($chefSession)->getJson('/chef/todays-orders')->assertOk();

        $this->withSession($chefSession)->postJson('/chef/order/' . $order->id . '/status', [
            'status' => 'preparing',
        ])->assertOk()->assertJson(['success' => true]);

        $this->withSession($chefSession)->postJson('/chef/order/' . $order->id . '/status', [
            'status' => 'invalid_status',
        ])->assertStatus(422);

        $this->withSession($chefSession)->postJson('/admin/orders/' . $order->id . '/update', [
            'status' => 'ready',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'ready']);

        // Clean up uploaded fake images created during test
        $this->withSession($adminSession)->get('/delete/' . $menu->id)->assertRedirect(route('menulist'));
        $this->withSession($adminSession)->delete('/chefs/delete/' . $chef->id)->assertRedirect(route('admin.chefs.index'));

        ContactMessage::create(['name' => 'Test', 'email' => 't@example.com', 'message' => 'Hi']);
        $msg = ContactMessage::firstOrFail();
        $this->withSession($adminSession)->delete('/admin/messages/' . $msg->id)->assertRedirect(route('messages'));
    }
}
