<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_short_url(): void
    {
        $company = Company::factory()->create();

        $admin = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id,
        ]);

        $response = $this->actingAs($admin)
            ->post('/urls', [
                'original_url' => 'https://google.com',
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('short_urls', [
            'company_id' => $company->id,
            'user_id' => $admin->id,
            'original_url' => 'https://google.com',
        ]);
    }

    public function test_member_can_create_short_url(): void
    {
        $company = Company::factory()->create();

        $member = User::factory()->create([
            'role' => 'member',
            'company_id' => $company->id,
        ]);

        $response = $this->actingAs($member)
            ->post('/urls', [
                'original_url' => 'https://laravel.com',
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('short_urls', [
            'user_id' => $member->id,
            'original_url' => 'https://laravel.com',
        ]);
    }

    public function test_superadmin_cannot_create_short_url(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'superadmin',
        ]);

        $response = $this->actingAs($superAdmin)
            ->post('/urls', [
                'original_url' => 'https://google.com',
            ]);

        $response->assertForbidden();
    }

   
}