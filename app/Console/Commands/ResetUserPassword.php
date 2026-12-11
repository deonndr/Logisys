<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ResetUserPassword extends Command
{
    protected $signature = 'logisys:reset-password {login : Username or email}';

    protected $description = 'Reset a user password (owner/server access only)';

    public function handle(): int
    {
        $login = (string) $this->argument('login');

        $user = User::query()
            ->where('username', $login)
            ->orWhere('email', strtolower($login))
            ->first();

        if (! $user) {
            $this->error('User not found.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('New password');
        $confirmation = (string) $this->secret('Confirm new password');

        if ($password !== $confirmation) {
            $this->error('Password confirmation does not match.');

            return self::FAILURE;
        }

        $validator = Validator::make(['password' => $password], [
            'password' => ['required', 'string', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user->password = Hash::make($password);
        $user->remember_token = null;
        $user->save();
        $user->revokeSessions();

        $this->info("Password updated for {$user->username}.");

        return self::SUCCESS;
    }
}
