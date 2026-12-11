<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Rules\Username;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('DemoUserSeeder only runs in the local environment.');

            return;
        }

        $password = config('logisys.demo.password');

        if (blank($password)) {
            $this->command?->warn('DEMO_STAFF_PASSWORD is empty; demo Staff Inbound account was not created.');

            return;
        }

        $username = (string) config('logisys.demo.username');
        $existingDemo = User::query()->where('username', $username)->first();

        $usernameValidator = Validator::make(['username' => $username], [
            'username' => [new Username($existingDemo?->user_id)],
        ]);

        if ($usernameValidator->fails()) {
            $this->command?->warn('DEMO_STAFF_USERNAME is invalid: '.$usernameValidator->errors()->first('username'));

            return;
        }

        $role = Role::where('role_name', 'Staff Inbound')->firstOrFail();

        User::updateOrCreate(
            ['username' => $username],
            [
                'role_id' => $role->role_id,
                'name' => 'Staff Inbound Demo',
                'email' => Str::lower((string) config('logisys.demo.email')),
                'email_verified_at' => now(),
                'password' => $password,
                'status' => 'active',
            ],
        );
    }
}
