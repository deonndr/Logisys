<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\SessionGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ActiveUserMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_with_active_session_is_logged_out(): void
    {
        $user = User::factory()->create(['status' => 'inactive']);

        DB::table('sessions')->insert([
            'id' => 'inactive-session',
            'user_id' => $user->user_id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);

        $response = $this->actingAs($user)->get('/profile');

        $response->assertRedirect('/login');
        $this->assertGuest();
        $this->assertNull($user->fresh()->remember_token);
        $this->assertDatabaseMissing('sessions', ['id' => 'inactive-session']);
    }

    public function test_inactive_user_authenticated_by_remember_cookie_is_logged_out(): void
    {
        $user = User::factory()->create(['status' => 'inactive']);
        $guard = Auth::guard('web');

        if (! $guard instanceof SessionGuard) {
            $this->fail('Expected the web guard to be a session guard.');
        }

        $recaller = implode('|', [
            $user->getAuthIdentifier(),
            $user->getRememberToken(),
            $guard->hashPasswordForCookie($user->getAuthPassword()),
        ]);

        $response = $this
            ->withCookie($guard->getRecallerName(), $recaller)
            ->get('/profile');

        $response->assertRedirect('/login');
        $this->assertGuest();
        $this->assertNull($user->fresh()->remember_token);
    }
}
