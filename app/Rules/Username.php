<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Username implements ValidationRule
{
    public function __construct(private readonly ?int $ignoreUserId = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || preg_match('/^[a-z][a-z0-9._]{2,29}$/', $value) !== 1) {
            $fail('Username harus 3-30 karakter, diawali huruf, dan hanya boleh berisi huruf kecil, angka, titik, atau underscore.');

            return;
        }

        $query = User::query()->where('username', $value);

        if ($this->ignoreUserId !== null) {
            $query->where('user_id', '!=', $this->ignoreUserId);
        }

        if ($query->exists()) {
            $fail('Username sudah digunakan.');
        }
    }
}
