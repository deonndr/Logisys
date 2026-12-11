# Task 12 — Demo Staff Inbound, Username Policy & Role-Based Dashboard Routing

- Tanggal: 2026-12-12
- Status: Done
- Tujuan: menyiapkan akun demo Staff Inbound, aturan username, dan routing dashboard yang otomatis memilih tampilan berdasarkan role user.

## Yang dibuat

- `app/Rules/Username.php` — aturan username: 3-30 karakter, diawali huruf kecil, hanya huruf kecil/angka/titik/underscore, tanpa spasi, dan unik.
- `tests/Feature/Rules/UsernameTest.php` — test format, batas panjang, duplikat, dan ignore user saat update.
- `database/seeders/DemoUserSeeder.php` — membuat atau memperbarui akun demo Staff Inbound hanya di environment lokal.
- `app/Http/Controllers/DashboardController.php` — memilih view dashboard berdasarkan `role_name` user.
- `resources/views/dashboards/admin.blade.php`
- `resources/views/dashboards/inbound.blade.php`
- `resources/views/dashboards/inventory.blade.php`
- `resources/views/dashboards/outbound.blade.php`
- `resources/views/dashboards/manager.blade.php`
- `tests/Feature/DashboardTest.php` — memastikan setiap role mendapat view yang benar dan user baru dengan role yang sama mendapat dashboard yang sama.

## Yang diubah

- `routes/web.php` — route `/dashboard` memakai `DashboardController@index`; middleware role tetap membatasi lima role.
- `config/logisys.php` — menambah konfigurasi akun demo dari environment.
- `.env.example` — menambah placeholder `DEMO_STAFF_USERNAME`, `DEMO_STAFF_EMAIL`, dan `DEMO_STAFF_PASSWORD`.
- `.env` lokal — menambah `DEMO_STAFF_PASSWORD`; nilainya tidak dicatat di laporan dan tidak di-commit.
- `database/seeders/DatabaseSeeder.php` — validasi `ADMIN_USERNAME` sebelum membuat admin.
- `database/seeders/DemoUserSeeder.php` — validasi `DEMO_STAFF_USERNAME` sebelum membuat akun demo.

## File yang disentuh

- `app/Rules/Username.php`
- `app/Http/Controllers/DashboardController.php`
- `database/seeders/DatabaseSeeder.php`
- `database/seeders/DemoUserSeeder.php`
- `tests/Feature/Rules/UsernameTest.php`
- `tests/Feature/DashboardTest.php`
- `routes/web.php`
- `config/logisys.php`
- `.env.example`
- `.env` (lokal, ignored)
- `resources/views/dashboards/admin.blade.php`
- `resources/views/dashboards/inbound.blade.php`
- `resources/views/dashboards/inventory.blade.php`
- `resources/views/dashboards/outbound.blade.php`
- `resources/views/dashboards/manager.blade.php`
- `Reports/CURRENT.md`

## Verifikasi

- `php artisan config:clear`: passed.
- `php artisan db:seed --class=DemoUserSeeder`: passed.
- Akun demo terverifikasi: username `staff.inbound`, role `Staff Inbound`, status `active`, email verified, password cocok.
- Login end-to-end via server lokal: `200`, redirect ke `/dashboard`, halaman `Dashboard Staff Inbound` tampil.
- `php artisan test --filter=DashboardTest`: 2 test lulus, 12 assertion.
- `php artisan test --filter=UsernameTest`: 4 test lulus, 15 assertion.
- `php artisan db:seed --class=DemoUserSeeder`: passed setelah validasi username ditambahkan.
- `php artisan test`: 51 test lulus, 213 assertion.
- `php artisan view:cache` lalu `php artisan view:clear`: passed.
- `php vendor/bin/pint ...`: passed.

## Keputusan / Catatan

- Aturan username: 3-30 karakter, diawali huruf kecil, hanya `a-z`, `0-9`, `.`, `_`, tanpa spasi, dan unik. Aturan ini reusable untuk form admin/user berikutnya.
- Unik dicek di application layer dan tetap dijaga oleh unique index database.
- Login tidak memakai aturan format username; login tetap menerima username lama atau email.
- Registrasi publik tetap dimatikan; `RegisteredUserController` tidak dipakai.
- Mapping dashboard memakai `role_name`, bukan user ID. User baru dengan role yang sama otomatis mendapat dashboard yang sama; user yang role-nya diubah akan mendapat view role baru pada request berikutnya.
- Role yang tidak dikenal menghasilkan `403`; role tetap dibatasi oleh middleware yang sudah ada.
- `DemoUserSeeder` hanya berjalan di environment `local` dan tidak dipanggil dari `DatabaseSeeder`, sehingga tidak membuat akun demo di production.
- Password demo hanya ada di `.env` lokal; jangan commit `.env`.
- View dashboard saat ini masih placeholder; slicing UI dimulai dari dashboard Staff Inbound node `82:4578`.
- Belum ada commit.
