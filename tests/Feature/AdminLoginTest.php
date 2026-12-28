<?php

namespace Tests\Feature;

use App\Filament\Pages\AdminLogin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders_the_branded_staff_desk_view(): void
    {
        Livewire::test(AdminLogin::class)
            ->assertOk()
            ->assertSee('Operations Desk')
            ->assertSee('Staff & Admin Sign In')
            ->assertSee('Sign in to Operations Desk');
    }

    public function test_staff_can_sign_in_through_the_admin_login_page(): void
    {
        $staff = User::factory()->staff()->create(['password' => 'password123']);

        Livewire::test(AdminLogin::class)
            ->set('data.email', $staff->email)
            ->set('data.password', 'password123')
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($staff);
    }

    public function test_wrong_password_shows_a_form_error(): void
    {
        $staff = User::factory()->staff()->create(['password' => 'password123']);

        Livewire::test(AdminLogin::class)
            ->set('data.email', $staff->email)
            ->set('data.password', 'wrong-password')
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }
}
