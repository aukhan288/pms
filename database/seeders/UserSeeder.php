<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Company;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $adminRole = Role::where('slug', 'admin')->first();

        $companyA = Company::where('name', 'Company A')->first();

        // Super Admin (no company)
        $superAdmin = User::updateOrCreate(
            ['email' => 'aukhan288@gmail.com'],
            [
                'name' => 'Asadullah khan',
                'password' => bcrypt('Admin12#'),
                'mobile' => '0123456789',
                'company_id' => null
            ]
        );
        $superAdmin->roles()->sync([$superAdminRole->id]);
        // Assign permissions to admin role
        $permissions = Permission::pluck('id')->toArray();
        $adminRole->permissions()->sync($permissions);
    }
}
