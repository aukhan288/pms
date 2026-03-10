<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'View Users', 'slug' => 'view_users'],
            ['name' => 'Create Users', 'slug' => 'create_users'],
            ['name' => 'Edit Users', 'slug' => 'edit_users'],
            ['name' => 'Delete Users', 'slug' => 'delete_users'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['slug' => $permission['slug']], $permission);
        }
    }
}
