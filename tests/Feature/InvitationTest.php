<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_invite_admin_to_company(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'superadmin',
        ]);

        $company = Company::factory()->create();

        $response = $this->actingAs($superAdmin)
            ->post("/superadmin/companies/{$company->id}/invite", [
                'email' => 'admin@test.com',
                'role'  => 'admin',
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('invitations', [
            'company_id' => $company->id,
            'email'      => 'admin@test.com',
            'role'       => 'admin',
        ]);
    }

    public function test_admin_can_invite_member_to_their_company(): void
    {
        $company = Company::factory()->create();

        $admin = User::factory()->create([
            'role'       => 'admin',
            'company_id' => $company->id,
        ]);

        $response = $this->actingAs($admin)
            ->post('/admin/invite', [
                'email' => 'member@test.com',
                'role'  => 'member',
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('invitations', [
            'company_id' => $company->id,
            'email'      => 'member@test.com',
            'role'       => 'member',
        ]);
    }

   
}