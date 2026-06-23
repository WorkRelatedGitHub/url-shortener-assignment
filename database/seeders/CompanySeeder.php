<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {

        // Company 1
        $acme = Company::create([
            'name' => 'Acme Corp',
            'slug' => 'acme-corp',
        ]);

        // Company 2
        $beta = Company::create([
            'name' => 'Beta Inc',
            'slug' => 'beta-inc',
        ]);

        // Admin for Acme
        User::create([
            'name' => 'Acme Admin',
            'email' => 'admin@acme.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'company_id' => $acme->id,
        ]);

        // Member for Acme
        User::create([
            'name' => 'Acme Member',
            'email' => 'member@acme.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'company_id' => $acme->id,
        ]);

        // Admin for Beta
        User::create([
            'name' => 'Beta Admin',
            'email' => 'admin@beta.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'company_id' => $beta->id,
        ]);

        // Member for Beta
        User::create([
            'name' => 'Beta Member',
            'email' => 'member@beta.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'company_id' => $beta->id,
        ]);
    }
}
