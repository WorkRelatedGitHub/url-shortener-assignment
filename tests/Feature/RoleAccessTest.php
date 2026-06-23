<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_cannot_access_admin_dashboard(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
        ]);

        $response = $this->actingAs($member)
            ->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_admin_cannot_access_superadmin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get('/superadmin/dashboard');

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_for_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_guest_is_redirected_to_login_for_superadmin_dashboard(): void
    {
        $response = $this->get('/superadmin/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_superadmin_can_access_superadmin_dashboard(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'superadmin',
        ]);

        $response = $this->actingAs($superAdmin)
            ->get('/superadmin/dashboard');

        $response->assertOk();
    }

   
}