<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserResourceAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_the_users_list(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$admin, $staff]);
    }

    public function test_admin_can_create_a_staff_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Counter Staff',
                'email' => 'staff@agomariz.test',
                'role' => 'staff',
                'password' => 'password123',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'Counter Staff',
            'email' => 'staff@agomariz.test',
            'role' => 'staff',
        ]);
    }

    public function test_admin_can_update_a_user_without_changing_the_password(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create(['password' => 'original-pass']);

        $this->actingAs($admin);

        Livewire::test(EditUser::class, ['record' => $staff->getKey()])
            ->assertFormSet(['role' => 'staff'])
            ->fillForm([
                'name' => 'Updated Staff',
                'password' => '',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $staff->refresh();

        $this->assertSame('Updated Staff', $staff->name);
        $this->assertSame('staff', $staff->role);
        $this->assertTrue(Hash::check('original-pass', $staff->password));
    }

    public function test_staff_cannot_open_the_users_resource(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get('/admin/users')->assertForbidden();
    }

    public function test_customer_cannot_open_the_users_resource(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/admin/users')->assertRedirect('/portal');
    }
}
