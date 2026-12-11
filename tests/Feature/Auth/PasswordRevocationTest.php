<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordRevocationTest extends TestCase
{
    use RefreshDatabase;

    private function insertSession(string $id, User $user): void
    {
        DB::table('sessions')->insert([
            'id' => $id,
            'user_id' => $user->user_id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);
    }

    public function test_password_update_revokes_other_sessions_and_remember_token(): void
    {
        $user = User::factory()->create(['remember_token' => 'remember-token']);
        $otherUser = User::factory()->create();
        $currentSessionId = Str::random(40);

        $this->insertSession($currentSessionId, $user);
        $this->insertSession('other-session', $user);
        $this->insertSession('other-user-session', $otherUser);

        $response = $this
            ->actingAs($user)
            ->withCookie(config('session.cookie'), $currentSessionId)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertDatabaseHas('sessions', ['id' => $currentSessionId]);
        $this->assertDatabaseMissing('sessions', ['id' => 'other-session']);
        $this->assertDatabaseHas('sessions', ['id' => 'other-user-session']);
        $this->assertNull($user->fresh()->remember_token);
    }

    public function test_password_reset_command_revokes_sessions_and_remember_token(): void
    {
        $user = User::factory()->create(['remember_token' => 'remember-token']);

        $this->insertSession('session-one', $user);
        $this->insertSession('session-two', $user);

        $this->artisan('logisys:reset-password', ['login' => $user->username])
            ->expectsQuestion('New password', 'new-password')
            ->expectsQuestion('Confirm new password', 'new-password')
            ->assertSuccessful();

        $user->refresh();

        $this->assertTrue(Hash::check('new-password', $user->password));
        $this->assertNull($user->remember_token);
        $this->assertDatabaseCount('sessions', 0);
    }
}
