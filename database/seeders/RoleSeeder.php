<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insertOrIgnore([

            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Manages the entire clinic system',
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'name' => 'Doctor',
                'slug' => 'doctor',
                'description' => 'Manages consultations and prescriptions',
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'name' => 'Patient',
                'slug' => 'patient',
                'description' => 'Books appointments and views medical records',
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'name' => 'Receptionist',
                'slug' => 'receptionist',
                'description' => 'Manages appointments and billing',
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'name' => 'Lab Staff',
                'slug' => 'lab_staff',
                'description' => 'Manages laboratory tests and results',
                'created_at' => now(),
                'updated_at' => now()
            ]

        ]);
    }
}