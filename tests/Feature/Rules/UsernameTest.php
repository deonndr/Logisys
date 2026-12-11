<?php

namespace Tests\Feature\Rules;

use App\Models\User;
use App\Rules\Username;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UsernameTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_usernames_are_accepted(): void
    {
        $usernames = [
            'staff.inbound',
            'staff_inbound',
            'user01',
            'a.b',
            str_repeat('a', 30),
        ];

        foreach ($usernames as $username) {
            $validator = Validator::make(['username' => $username], [
                'username' => [new Username],
            ]);

            $this->assertTrue($validator->passes(), "Username [{$username}] was rejected.");
        }
    }

    public function test_invalid_usernames_are_rejected(): void
    {
        $usernames = [
            'Staff.inbound',
            '1staff',
            'ab',
            str_repeat('a', 31),
            'staff inbound',
            'staff@inbound',
            'staff-inbound',
            '.staff',
        ];

        foreach ($usernames as $username) {
            $validator = Validator::make(['username' => $username], [
                'username' => [new Username],
            ]);

            $this->assertTrue($validator->fails(), "Username [{$username}] was accepted.");
        }
    }

    public function test_duplicate_username_is_rejected(): void
    {
        User::factory()->create(['username' => 'staff.inbound']);

        $validator = Validator::make(['username' => 'staff.inbound'], [
            'username' => [new Username],
        ]);

        $this->assertTrue($validator->fails());
    }

    public function test_username_can_be_ignored_for_the_current_user(): void
    {
        $user = User::factory()->create(['username' => 'staff.inbound']);

        $validator = Validator::make(['username' => 'staff.inbound'], [
            'username' => [new Username($user->user_id)],
        ]);

        $this->assertTrue($validator->passes());
    }
}
