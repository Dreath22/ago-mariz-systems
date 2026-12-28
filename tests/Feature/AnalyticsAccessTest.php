<?php

namespace Tests\Feature;

use App\Filament\Pages\Analytics;
use App\Filament\Pages\Projections;
use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\ExpiringBatches;
use App\Filament\Widgets\SalesPerformanceChart;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AnalyticsAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_access_analytics_and_projections_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($admin);
        $this->assertTrue(Gate::allows('view-analytics'));
        $this->assertTrue(Gate::allows('view-projections'));
        $this->assertTrue(Analytics::canAccess());
        $this->assertTrue(Projections::canAccess());

        $this->actingAs($staff);
        $this->assertFalse(Gate::allows('view-analytics'));
        $this->assertFalse(Gate::allows('view-projections'));
        $this->assertFalse(Analytics::canAccess());
        $this->assertFalse(Projections::canAccess());

        $this->actingAs($customer);
        $this->assertFalse(Gate::allows('view-analytics'));
        $this->assertFalse(Gate::allows('view-projections'));
        $this->assertFalse(Analytics::canAccess());
        $this->assertFalse(Projections::canAccess());
    }

    public function test_staff_cannot_manage_users_through_the_users_policy(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();
        $anotherUser = User::factory()->customer()->create();

        $this->assertFalse($staff->can('viewAny', User::class));
        $this->assertFalse($staff->can('create', User::class));
        $this->assertFalse($staff->can('update', $anotherUser));
        $this->assertFalse($customer->can('viewAny', User::class));
    }

    public function test_admin_sees_analytics_page_with_dummy_data(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        Livewire::test(Analytics::class)
            ->assertOk()
            ->assertSee('Sales Performance Analysis')
            ->assertSee('Sample Dataset')
            ->assertSee('Total Gross Sales (Sample)')
            ->assertSee('₱2,933,500.00')
            ->assertSee('Customer Portal');
    }

    public function test_admin_sees_projections_page_with_dummy_data(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        Livewire::test(Projections::class)
            ->assertOk()
            ->assertSee('SMA Sales Projections')
            ->assertSee('Sample Dataset')
            ->assertSee('3-Month Simple Moving Average (Sample)')
            ->assertSee('Jan 2027 (Projected)')
            ->assertSee('₱859,666.67');
    }

    public function test_dashboard_widgets_show_role_appropriate_dummy_data(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $this->actingAs($admin);

        Livewire::test(DashboardStats::class)
            ->assertOk()
            ->assertSee('Total Sellable Stock')
            ->assertSee('Weekly Gross Sales')
            ->assertSee('₱412,500.00');

        Livewire::test(SalesPerformanceChart::class)
            ->assertOk()
            ->assertSee('Weekly Sales Performance (Placeholder Data)');

        Livewire::test(ExpiringBatches::class)
            ->assertOk()
            ->assertSee('BATCH-20261220-02')
            ->assertSee('Expires in 2 days');

        $this->actingAs($staff);

        Livewire::test(DashboardStats::class)
            ->assertOk()
            ->assertSee('Pending Orders to Pack')
            ->assertSee('Expired Stock Blocked')
            ->assertDontSee('Weekly Gross Sales');
    }

    public function test_database_seeder_creates_demo_accounts_sales_and_inventory(): void
    {
        $this->seed();

        $admin = User::query()->where('email', 'admin@agomariz.test')->firstOrFail();
        $staff = User::query()->where('email', 'staff@agomariz.test')->firstOrFail();
        $customer = User::query()->where('email', 'customer@agomariz.test')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('staff', $staff->role);
        $this->assertSame('customer', $customer->role);
        $this->assertSame('J&M Grocery Store', $customer->business_name);
        $this->assertTrue(Hash::check('password123', $admin->password));
        $this->assertTrue(Hash::check('password123', $staff->password));
        $this->assertTrue(Hash::check('password123', $customer->password));

        $this->assertGreaterThanOrEqual(3, User::query()->where('role', 'customer')->count());
        $this->assertSame(4, Product::query()->count());
        $this->assertSame(16, ProductBatch::query()->count());
        $this->assertDatabaseCount('sales', 0);

        $this->seed();
        $this->assertSame(4, Product::query()->count());
        $this->assertSame(16, ProductBatch::query()->count());
    }
}
