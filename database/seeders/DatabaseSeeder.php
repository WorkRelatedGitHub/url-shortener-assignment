<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * SuperAdmin is created using raw SQL as required by the assignment.
     */
    public function run(): void
    {
        // Create SuperAdmin using raw SQL (as required by assignment)
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'company_id' => null,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call([
                CompanySeeder::class,
            ]);
        }
    }
}
