<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    protected const ENTITIES = [
        'post',
        'page',
        'flight_schedule',
        'facility',
        'airline',
        'announcement',
        'award',
        'airport_stat',
        'ppid_document',
        'contact_message',
        'survey_report',
        'media',
        'redirect',
        'user',
    ];

    protected const ACTIONS = ['view', 'create', 'update', 'delete'];

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (self::ENTITIES as $entity) {
            foreach (self::ACTIONS as $action) {
                Permission::firstOrCreate(['name' => "{$action}_{$entity}"]);
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(
            Permission::query()
                ->where('name', 'not like', '%_user')
                ->get()
        );
    }
}
