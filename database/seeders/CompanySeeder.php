<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::updateOrCreate(['name' => 'Super Company']);
        Company::updateOrCreate(['name' => 'Company A']);
    }
}
