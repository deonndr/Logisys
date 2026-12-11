# Task 7 — Fondasi Auth (Single Company)

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: membuat auth internal yang bisa dipakai: 5 role, akun admin awal, hybrid login, tanpa registrasi/reset publik, reset oleh owner.

## Keputusan owner

- Sistem untuk 1 company (proposal + ERD); tidak ada multi-tenant.
- Login hybrid: email atau username.
- Registrasi publik dan reset password mandiri dihapus.
- Reset password hanya owner lewat akses server.
- Test memakai `pdo_sqlite` (PHPUnit SQLite in-memory).

## Rencana

- Aktifkan `pdo_sqlite` di php.ini.
- Role model + relasi user; `username` pada User.
- Factory/seed: 5 role (`Admin`, `Staff Inbound`, `Staff Inventory Control`, `Staff Outbound`, `Warehouse Manager`) + admin awal.
- Login satu field `login` (email/username), hanya status `active`.
- Hapus route registrasi, forgot/reset publik, dan link terkait.
- Command `logisys:reset-password`.
- Perbaiki validasi profil (`ignore` memakai `user_id`).
- Update test Breeze dan jalankan suite.

## Yang dibuat

- `Role` model + `RoleFactory` + relasi `User::role()`.
- Seeder 5 role dan akun admin awal (kredensial dari `.env`).
- Command owner `logisys:reset-password`.
- `pdo_sqlite` aktif untuk PHPUnit.

## Yang diubah

- `app/Models/User.php`: `username` fillable + relasi role.
- `database/factories/UserFactory.php`: `role_id` dan `username`.
- `database/seeders/DatabaseSeeder.php`: seed role + admin.
- `app/Http/Requests/Auth/LoginRequest.php`: login hybrid email/username, hanya status `active`.
- `resources/views/auth/login.blade.php`: field login tunggal; link reset dihapus.
- `routes/auth.php`: registrasi dan reset publik dihapus.
- `app/Http/Requests/ProfileUpdateRequest.php`: ignore unique memakai `user_id`.
- `.env` dan `.env.example`: kredensial admin (`ADMIN_*`).
- Test auth/profil disesuaikan.
- `php.ini` (di luar repo): `extension=pdo_sqlite`.

## File yang disentuh

- `php.ini` (di luar repo): `extension=pdo_sqlite`
- `.env`, `.env.example`: kredensial admin awal
- `app/Models/User.php`, `app/Models/Role.php`
- `database/factories/UserFactory.php`, `database/factories/RoleFactory.php`
- `database/seeders/DatabaseSeeder.php`
- `app/Http/Requests/Auth/LoginRequest.php`
- `app/Http/Requests/ProfileUpdateRequest.php`
- `app/Console/Commands/ResetUserPassword.php`
- `routes/auth.php`
- `resources/views/auth/login.blade.php`
- Test auth/profil

## Verifikasi

- `php -m`: `pdo_sqlite` aktif.
- `php artisan db:seed --force`: 5 role sesuai daftar; admin `admin` aktif, role `Admin`, password bcrypt.
- Auth attempt via username dan email: keduanya berhasil.
- `php artisan list`: command `logisys:reset-password` terdaftar.
- `php artisan test`: 24 test lulus, 63 assertion.
- `php artisan migrate:status`: 16 migration `Ran`.
- Route registrasi, forgot-password, dan reset-password: 404 (diuji).
- `.env` di-ignore git; password admin tidak ada di file yang di-commit.

## Catatan

- Password admin tidak ditulis di laporan; tersimpan di `.env`.
- Tidak ada perubahan schema pada task ini.
