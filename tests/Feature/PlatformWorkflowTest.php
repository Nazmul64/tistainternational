<?php

namespace Tests\Feature;

use App\Models\AgentFoodDispatch;
use App\Models\AgentPoint;
use App\Models\Card;
use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PlatformWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_slider_packages_foods_and_agents(): void
    {
        (new DatabaseSeeder())->run();

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('TISTA INTERNATIONAL');
        $response->assertSee('tista-gold-card-front.jpg');
        $response->assertSee('tista-membership-card-vip.jpg');
        $response->assertSee('tista-offer-poster.jpg');
        $response->assertSee('tista-brochure.jpg');
        $response->assertSee('ধানমন্ডি এজেন্ট পয়েন্ট');
    }

    public function test_admin_card_generation_and_customer_registration_and_ordering(): void
    {
        (new DatabaseSeeder())->run();

        $admin = User::where('role', 'admin')->firstOrFail();

        // Admin generates 2 premium cards
        $this->actingAs($admin)
            ->post(route('admin.cards.generate'), [
                'card_type' => 'premium',
                'quantity' => 2,
                'valid_until' => '12/2032',
            ])
            ->assertRedirect();

        $availableCard = Card::where('card_type', 'premium')->where('status', 'available')->firstOrFail();

        // Admin creates a new Agent Point
        $this->actingAs($admin)
            ->post(route('admin.agents.store'), [
                'name' => 'মিরপুর এজেন্ট পয়েন্ট',
                'location' => 'মিরপুর ১, ঢাকা',
                'phone' => '01799999999',
                'email' => 'mirpur.agent@jamuna.com',
                'password' => 'secret123',
            ])
            ->assertRedirect();

        $agentPoint = AgentPoint::where('name', 'মিরপুর এজেন্ট পয়েন্ট')->firstOrFail();

        // Logout admin
        $this->post(route('logout'));

        // Customer registers with generated card number
        $this->post(route('register.customer.submit'), [
            'name' => 'নাজমুল হাসান',
            'card_number' => $availableCard->card_number,
            'phone' => '01788888888',
            'customer_uid' => 'CUST999',
            'address' => 'মিরপুর, ঢাকা',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertEquals('used', $availableCard->fresh()->status);

        // Customer orders approved food selecting Mirpur Agent Point
        $food = Food::where('approval_status', 'approved')->firstOrFail();
        $this->post(route('customer.orders.store'), [
            'food_id' => $food->id,
            'agent_point_id' => $agentPoint->id,
            'quantity' => 3,
            'customer_note' => 'সন্ধ্যায় নিব',
        ])->assertRedirect(route('customer.dashboard'));

        $order = Order::where('agent_point_id', $agentPoint->id)->firstOrFail();
        $this->assertEquals(3, $order->quantity);

        // Logout customer, login as the newly created Agent
        $this->post(route('logout'));
        $this->post(route('login.submit'), [
            'login' => 'mirpur.agent@jamuna.com',
            'password' => 'secret123',
        ])->assertRedirect(route('agent.dashboard'));

        $this->get(route('agent.dashboard'))
            ->assertStatus(200)
            ->assertSee($order->order_number);

        // Agent marks order completed
        $this->patch(route('agent.orders.status', $order), [
            'status' => 'completed',
        ])->assertRedirect();

        $this->assertEquals('completed', $order->fresh()->status);
    }

    public function test_supplier_submits_food_admin_approves_and_dispatches_to_agent(): void
    {
        (new DatabaseSeeder())->run();

        // Supplier registers
        $this->post(route('register.supplier.submit'), [
            'name' => 'সালমান সাপ্লাইয়ার',
            'business_name' => 'সালমান ফুড হাউস',
            'phone' => '01755555555',
            'email' => 'salman@jamuna.com',
            'address' => 'বনানী, ঢাকা',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('supplier.dashboard'));

        // Supplier submits a food item
        $this->post(route('supplier.foods.store'), [
            'name' => 'মোরগ পোলাও স্পেশাল',
            'price' => 260,
            'stock_quantity' => 30,
            'description' => 'দেশি মোরগ পোলাও',
            'image' => UploadedFile::fake()->create('polao.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('supplier.dashboard'));

        $food = Food::where('name', 'মোরগ পোলাও স্পেশাল')->firstOrFail();
        $this->assertEquals('pending', $food->approval_status);

        // Admin approves and dispatches to Agent Point
        $admin = User::where('role', 'admin')->firstOrFail();
        $agentPoint = AgentPoint::firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.foods.approve', $food), [
                'agent_point_id' => $agentPoint->id,
                'dispatch_quantity' => 20,
            ])
            ->assertRedirect();

        $this->assertEquals('approved', $food->fresh()->approval_status);

        $dispatch = AgentFoodDispatch::where('food_id', $food->id)->firstOrFail();
        $this->assertEquals($agentPoint->id, $dispatch->agent_point_id);
        $this->assertEquals(20, $dispatch->quantity);

        // Agent receives the dispatch
        $this->actingAs($agentPoint->user)
            ->patch(route('agent.dispatches.receive', $dispatch))
            ->assertRedirect();

        $this->assertEquals('received_by_agent', $dispatch->fresh()->status);
    }
}
