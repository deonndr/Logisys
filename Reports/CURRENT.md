# Task 13 — Dashboard Shell & Staff Inbound Sidebar

- Tanggal: 2026-12-12
- Status: Selesai
- Tujuan: membuat pondasi app shell dashboard dan sidebar Staff Inbound berdasarkan Figma node `261-1255`.

## Yang dibuat

- `app/View/Components/DashboardLayout.php` — komponen layout dashboard.
- `resources/views/layouts/dashboard.blade.php` — shell dashboard dengan sidebar desktop, drawer mobile, dan slot konten.
- `resources/views/components/dashboard/sidebar.blade.php` — sidebar Staff Inbound.
- `resources/views/components/dashboard/nav-item.blade.php` — item navigasi, active state, badge, placeholder disabled, dan logout POST.
- `resources/views/components/dashboard/icon.blade.php` — icon SVG inline.
- `config/dashboard.php` — konfigurasi menu Staff Inbound.

## Yang diubah

- `tailwind.config.js` — token warna Logisys dan font Plus Jakarta Sans untuk dashboard.
- `resources/css/app.css` — aturan `x-cloak`.
- `app/Http/Controllers/DashboardController.php` — mengirim data navigasi role ke view.
- `resources/views/dashboards/inbound.blade.php` — memakai `x-dashboard-layout` dan heading `Ringkasan Inbound`.
- `tests/Feature/DashboardTest.php` — ekspektasi heading inbound dan test sidebar.

## Revisi icon sidebar

- `resources/views/components/dashboard/icon.blade.php` — icon disesuaikan dengan crop Figma node `261-1255`: shield-lock, sync dua panah, pencil solid, message-square, bell dengan brim, settings 8 gerigi, dan arrow-right-circle.
- `resources/views/components/dashboard/nav-item.blade.php` — icon inactive memakai `#70829A`, icon active `#2C3A4F`, text inactive disesuaikan ke `#324054`.
- `config/dashboard.php` — nama icon diperbarui mengikuti bentuk baru.
- Verifikasi visual Chrome desktop 1512x1024 dan mobile 390x844: icon tampil tanpa overflow.

## File yang disentuh

- `app/View/Components/DashboardLayout.php`
- `resources/views/layouts/dashboard.blade.php`
- `resources/views/components/dashboard/sidebar.blade.php`
- `resources/views/components/dashboard/nav-item.blade.php`
- `resources/views/components/dashboard/icon.blade.php`
- `config/dashboard.php`
- `tailwind.config.js`
- `resources/css/app.css`
- `app/Http/Controllers/DashboardController.php`
- `resources/views/dashboards/inbound.blade.php`
- `tests/Feature/DashboardTest.php`
- `Reports/CURRENT.md`

## Verifikasi

- `npm run build`: passed.
- `php artisan test --filter=DashboardTest`: 3 test lulus, 24 assertion.
- `php artisan test`: 52 test lulus, 225 assertion.
- `php artisan view:cache` lalu `php artisan view:clear`: passed.
- `php vendor/bin/pint ...`: passed.
- `git diff --check`: passed.
- Login end-to-end dengan akun demo Staff Inbound: `/dashboard` tampil.
- Visual Chrome desktop 1512x1024: sidebar 320px, active background `rgb(255, 233, 223)`, tanpa horizontal overflow.
- Visual Chrome mobile 390x844: drawer tertutup/terbuka berfungsi, tanpa horizontal overflow.

## Keputusan / Catatan

- Figma data API masih `429`; desain sidebar diambil dari thumbnail node `261-1255`.
- Node `261-1255` hanya sidebar; konten utama dashboard masih placeholder sampai frame dashboard penuh diberikan.
- Shell baru dipakai dashboard Staff Inbound. Dashboard role lain dan halaman profile tetap memakai layout Breeze lama agar tidak rusak.
- Menu inbound selain Ringkasan belum punya route; ditampilkan sebagai placeholder `Segera hadir` tanpa membuat route baru.
- Badge Pesan dan Notifikasi masih statis `2` mengikuti desain.
- Avatar memakai inisial karena belum ada kolom/foto avatar user.
- Settings diarahkan ke halaman profile; Keluar memakai form POST logout yang sudah ada.
- Belum ada commit.
