# Task 8 — Middleware RBAC

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: otorisasi role di sisi server, bukan hanya menyembunyikan menu.

## Scope

- Middleware `role` dengan dukungan beberapa role.
- Alias `role` di `bootstrap/app.php`.
- Helper `User::hasRole(...)`.
- Proteksi `/dashboard` hanya untuk 5 role resmi.
- Test: guest redirect, role diizinkan, role ditolak, multi-role, role tak dikenal.

## Yang dibuat

- Middleware `EnsureUserHasRole` dengan dukungan satu/banyak role.
- Alias middleware `role`.
- Helper `User::hasRole(...)`.
- Test `RoleMiddlewareTest` (6 kasus).

## Yang diubah

- `bootstrap/app.php`: registrasi alias `role`.
- `app/Models/User.php`: helper `hasRole`.
- `routes/web.php`: `/dashboard` hanya untuk 5 role resmi.
- `tests/Feature/Auth/RoleMiddlewareTest.php`: test RBAC.

## File yang disentuh

- `app/Http/Middleware/EnsureUserHasRole.php`
- `bootstrap/app.php`
- `app/Models/User.php`
- `routes/web.php`
- `tests/Feature/Auth/RoleMiddlewareTest.php`
- `Reports/CURRENT.md`
- `ERD/CURRENT.md`

## Verifikasi

- Pint lulus pada semua file yang diubah.
- `php artisan route:list -v --path=dashboard`: middleware `web`, `auth`, `verified`, `role:...` terpasang.
- `php artisan test`: 30 test lulus, 70 assertion.
- Kasus teruji: guest redirect ke login; role sesuai 200; role tidak sesuai 403; multi-role 200; role tak dikenal di dashboard 403; role resmi 200.
- `php artisan migrate:status`: 16 migration `Ran`; tidak ada perubahan schema.

## Catatan

- Tidak ada perubahan schema.
- Route modul per role (Admin/Inbound/Inventory/Outbound/Manager) menunggu task modul masing-masing; middleware siap dipakai.
