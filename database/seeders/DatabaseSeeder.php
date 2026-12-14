<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Rules\Username;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private const ROLES = [
        'Admin',
        'Staff Inbound',
        'Staff Inventory Control',
        'Staff Outbound',
        'Warehouse Manager',
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::ROLES as $roleName) {
            Role::firstOrCreate(['role_name' => $roleName]);
        }

        $this->call([
            CategorySeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
            LocationSeeder::class,
            CustomerSeeder::class,
        ]);

        $username = (string) config('logisys.admin.username', 'admin');
        $email = Str::lower((string) config('logisys.admin.email', 'admin@logisys.local'));
        $password = config('logisys.admin.password');

        if (blank($password)) {
            $this->command?->warn('ADMIN_PASSWORD is empty; admin account was not created.');

            return;
        }

        $validator = Validator::make(['password' => $password], [
            'password' => ['required', 'string', Password::defaults()],
        ]);

        if ($validator->fails()) {
            $this->command?->warn('ADMIN_PASSWORD does not meet the minimum 8-character policy; admin account was not created.');

            return;
        }

        $existingAdmin = User::query()->where('username', $username)->first();

        $usernameValidator = Validator::make(['username' => $username], [
            'username' => [new Username($existingAdmin?->user_id)],
        ]);

        if ($usernameValidator->fails()) {
            $this->command?->warn('ADMIN_USERNAME is invalid: '.$usernameValidator->errors()->first('username'));

            return;
        }

        $adminRole = Role::where('role_name', 'Admin')->firstOrFail();

        User::firstOrCreate(
            ['username' => $username],
            [
                'role_id' => $adminRole->role_id,
                'name' => 'Administrator',
                'email' => $email,
                'email_verified_at' => now(),
                'password' => $password,
                'status' => 'active',
            ],
        );

        $this->call(DemoTransactionSeeder::class);
    }
}
