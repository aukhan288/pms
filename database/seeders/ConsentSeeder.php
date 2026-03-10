<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConsentSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Status Tables
        |--------------------------------------------------------------------------
        */

        DB::table('lead_statuses')->insert([
            ['id' => 1, 'name' => 'New',        'color' => '#ffffff', 'background' => '#3b82f6'],
            ['id' => 2, 'name' => 'Contacted',  'color' => '#ffffff', 'background' => '#f59e0b'],
            ['id' => 3, 'name' => 'Qualified',  'color' => '#ffffff', 'background' => '#22c55e'],
        ]);

        DB::table('customer_statuses')->insert([
            ['id' => 1, 'name' => 'Active',     'color' => '#ffffff', 'background' => '#16a34a'],
            ['id' => 2, 'name' => 'On Hold',    'color' => '#ffffff', 'background' => '#f97316'],
            ['id' => 3, 'name' => 'Cancelled',  'color' => '#ffffff', 'background' => '#dc2626'],
        ]);

        DB::table('project_statuses')->insert([
            ['id' => 1, 'name' => 'Pending',     'color' => '#ffffff', 'background' => '#6366f1'],
            ['id' => 2, 'name' => 'In Progress', 'color' => '#ffffff', 'background' => '#0ea5e9'],
            ['id' => 3, 'name' => 'Completed',   'color' => '#ffffff', 'background' => '#22c55e'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Consents (30 Records)
        |--------------------------------------------------------------------------
        */

        for ($i = 1; $i <= 30; $i++) {
            DB::table('consents')->insert([
                'lead_status'     => rand(1, 3),
                'customer_status' => rand(1, 3),
                'project_status'  => rand(1, 3),
                'stage'           => 'lead',
                'source'          => ['Website','Call Centre','Referral'][rand(0,2)],
                'office_id'       => rand(1, 3),
                'potential'       => rand(1500, 15000),
                'lead_gen'        => ['Google Ads','Facebook','Outbound Call'][rand(0,2)],
                'title'           => rand(0,1) ? 'Mr' : 'Ms',
                'name'            => 'Consent '.$i,
                'phone'           => '07'.rand(100000000, 999999999),
                'alt_phone'       => rand(0,1) ? '07'.rand(100000000, 999999999) : null,
                'email'           => 'consent'.$i.'@example.com',
                'building'        => rand(0,1) ? 'Flat '.rand(1,50) : null,
                'address1'        => rand(10,99).' High Street',
                'address2'        => rand(0,1) ? 'Block '.chr(rand(65,68)) : null,
                'postcode'        => 'M'.rand(1,9).' '.rand(1,9).'AA',
                'city'            => ['London','Manchester','Birmingham','Leeds'][rand(0,3)],
                'notes'           => 'Seeded consent record',
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }
}
