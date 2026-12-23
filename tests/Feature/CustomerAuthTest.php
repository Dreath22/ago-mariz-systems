<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_the_login_and_register_pages(): void
    {
        $this->get('/login')->assertOk()->assertSee('Partner Login');
        $this->get('/register')->assertOk()->assertSee('Apply for Wholesale Account');
    }

    public function test_customer_can_register_with_wholesale_store_details(): void
    {
        $response = $this->post('/register', [
            'business_name' => 'J&M Grocery Store',
            'name' => 'Juanita Mendoza',
            'phone' => '09175550148',
            'address' => 'Brgy. Salitran II, Dasmariñas, Cavite',
            'email' => 'orders@jmgrocery.ph',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/portal');

        $user = User::where('email', 'orders@jmgrocery.ph')->firstOrFail();

        $this->assertSame('customer', $user->role);
        $this->assertTrue($user->is_approved);
        $this->assertSame('J&M Grocery Store', $user->business_name);
        $this->assertSame('09175550148', $user->phone);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_requires_all_wholesale_fields_and_a_unique_email(): void
    {
        User::factory()->customer()->create(['email' => 'taken@jmgrocery.ph']);

        $this->post('/register', [
            'email' => 'taken@jmgrocery.ph',
            'password' => 'short',
        ])->assertSessionHasErrors(['business_name', 'name', 'phone', 'address', 'email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_customer_can_log_in_with_email_and_password(): void
    {
        $customer = User::factory()->customer()->create([
            'email' => 'orders@jmgrocery.ph',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'orders@jmgrocery.ph',
            'password' => 'password123',
        ])->assertRedirect('/portal');

        $this->assertAuthenticatedAs($customer);
    }

    public function test_login_fails_with_a_wrong_password(): void
    {
        User::factory()->customer()->create([
            'email' => 'orders@jmgrocery.ph',
            'password' => 'password123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'orders@jmgrocery.ph',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_staff_logging_in_through_the_partner_page_land_on_the_admin_panel(): void
    {
        $staff = User::factory()->staff()->create([
            'email' => 'staff@agomariz.test',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'staff@agomariz.test',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($staff);
    }

    public function test_customer_can_log_out(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_signed_in_users_are_redirected_away_from_login_and_register(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/login')->assertRedirect('/portal');
        $this->actingAs($customer)->get('/register')->assertRedirect('/portal');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/login')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/register')->assertRedirect('/admin');
    }
}
