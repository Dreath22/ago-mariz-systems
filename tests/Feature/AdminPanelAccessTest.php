<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_admin_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_open_the_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_staff_can_open_the_admin_panel(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get('/admin')->assertOk();
    }

    public function test_customer_is_redirected_from_the_admin_panel_to_the_portal(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/admin')->assertRedirect('/portal');
    }

    public function test_customer_cannot_access_the_admin_panel_contract(): void
    {
        $customer = User::factory()->customer()->create();

        $this->assertFalse($customer->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_new_user_defaults_to_customer_role(): void
    {
        $user = User::create([
            'name' => 'New Buyer',
            'email' => 'buyer@agomariz.test',
            'password' => 'password123',
        ]);

        $this->assertSame('customer', $user->fresh()->role);
        $this->assertTrue($user->fresh()->is_approved);
    }
}
