<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:Admin'])
            ->get('/__rbac/admin', fn () => 'admin');

        Route::middleware(['web', 'auth', 'role:Admin,Staff Inbound'])
            ->get('/__rbac/admin-inbound', fn () => 'ok');
    }

    private function userWithRole(string $roleName): User
    {
        $role = Role::create(['role_name' => $roleName]);

        return User::factory()->create(['role_id' => $role->role_id]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/__rbac/admin')->assertRedirect('/login');
    }

    public function test_allowed_role_can_access_route(): void
    {
        $user = $this->userWithRole('Admin');

        $this->actingAs($user)->get('/__rbac/admin')->assertOk();
    }

    public function test_disallowed_role_is_forbidden(): void
    {
        $user = $this->userWithRole('Staff Outbound');

        $this->actingAs($user)->get('/__rbac/admin')->assertForbidden();
    }

    public function test_multiple_allowed_roles_can_access_route(): void
    {
        $user = $this->userWithRole('Staff Inbound');

        $this->actingAs($user)->get('/__rbac/admin-inbound')->assertOk();
    }

    public function test_dashboard_rejects_unknown_role(): void
    {
        $user = $this->userWithRole('Guest');

        $this->actingAs($user)->get('/dashboard')->assertForbidden();
    }

    public function test_dashboard_allows_canonical_role(): void
    {
        $user = $this->userWithRole('Admin');

        $this->actingAs($user)->get('/dashboard')->assertOk();
    }
}
