# Task 10 — Auth Hardening

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: menutup temuan QA auth/session/config tanpa mengubah schema, role, alur bisnis, atau UI di luar Figma.

## Scope

- Middleware status user aktif untuk seluruh route `web`.
- Revoke sesi dan `remember_token` saat user dinonaktifkan, reset password via command, dan ganti password sendiri.
- Hapus akun profil hanya untuk role `Admin`; akun dengan relasi transaksi tidak boleh terhapus dan tidak boleh menghasilkan 500.
- Throttle login per login+IP dan per IP.
- Kebijakan password minimum 8 karakter.
- Perbaikan session driver database, `.env.example`, config admin, dan config-cache seeder.
- Test untuk seluruh perilaku di atas.

## Keputusan Owner

- Self-delete hanya untuk `Admin`; bukan fitur Admin menghapus user lain.
- Password minimum 8 karakter tanpa aturan kompleksitas tambahan.
- Tidak ada UI baru di luar Figma; hanya menyembunyikan bagian hapus akun untuk non-Admin.

## Yang dibuat/diubah

- `app/Http/Middleware/EnsureUserIsActive.php`
- `bootstrap/app.php`
- `app/Models/User.php`
- `app/Http/Controllers/Auth/PasswordController.php`
- `app/Console/Commands/ResetUserPassword.php`
- `app/Http/Controllers/ProfileController.php`
- `routes/web.php`
- `resources/views/profile/edit.blade.php`
- `resources/views/profile/partials/delete-user-form.blade.php`
- `app/Providers/AppServiceProvider.php`
- `config/logisys.php`
- `database/seeders/DatabaseSeeder.php`
- `database/factories/UserFactory.php`
- `.env`, `.env.example`
- `tests/Feature/Auth/ActiveUserMiddlewareTest.php`
- `tests/Feature/Auth/LoginThrottleTest.php`
- `tests/Feature/Auth/PasswordRevocationTest.php`
- `tests/Feature/Auth/PasswordUpdateTest.php`
- `tests/Feature/ProfileTest.php`

## Verifikasi

- Pint: passed untuk seluruh file Task 10.
- `php artisan test`: 44 test lulus, 174 assertion.
- `php artisan route:list -v`: `DELETE /profile` memiliki middleware `web`, `auth`, dan `role:Admin`.
- `php artisan config:cache` + tinker: config admin terbaca dari cache; password terisi; cache dibersihkan kembali.
- Ditemukan dan diperbaiki saat verifikasi: `Auth::logout()` setelah `delete()` dapat me-reinsert user karena Eloquent menandai model `exists = false`; `remember_token` sekarang dibersihkan sebelum delete.
- `UserFactory` sekarang membuat user dengan status `active`, sesuai default database, agar middleware status konsisten di test.

## Catatan

- Tidak ada perubahan schema, ERD, role, atau alur bisnis.
- Perubahan `SESSION_DRIVER` ke database akan membuat semua user login ulang satu kali.
- Akun Admin yang memiliki riwayat transaksi tidak dapat dihapus; deaktivasi akan menjadi jalur yang benar saat modul User Management tersedia.
