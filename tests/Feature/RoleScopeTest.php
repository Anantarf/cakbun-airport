<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RoleScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_receives_content_and_layanan_permissions_but_not_system_ones(): void
    {
        Artisan::call('db:seed', ['--class' => RoleSeeder::class]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $this->assertTrue($admin->can('view_flight_schedule'));
        $this->assertTrue($admin->can('update_contact_message'));
        $this->assertTrue($admin->can('update_airport_stat'));
        $this->assertTrue($admin->can('view_post'));
        $this->assertTrue($admin->can('create_post'));
        $this->assertFalse($admin->can('view_user'));
        $this->assertFalse($admin->can('create_user'));
        $this->assertFalse($admin->can('delete_user'));
    }
}
