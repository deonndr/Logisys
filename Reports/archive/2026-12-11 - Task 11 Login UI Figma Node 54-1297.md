# Task 11 — Login UI Figma Node 54:1297 (Revisi Width + Fit Viewport)

- Tanggal: 2026-12-11
- Status: Done
- Tujuan: mengganti halaman login Breeze dengan tampilan sesuai Figma node `54:1297`, termasuk revisi width page terbaru, tanpa mengubah alur autentikasi, route, schema, atau role.

## Yang dibuat

- `app/View/Components/AuthLoginLayout.php`
- `resources/views/layouts/auth-login.blade.php`
- `public/images/auth/logisys-logo.png` — crop 2x reference revisi; 394x104, dipakai 197x52.
- `public/images/auth/login-hero.png` — crop 2x reference revisi; 1328x1470, dipakai 664x735 di kanan bawah.

## Yang diubah

- `resources/views/auth/login.blade.php` — UI login Logisys: card maksimal `1451x816`, hero `664x735` di kanan bawah, logo, judul `Login`, subtitle `Log in Ke Akun Anda`, floating label `Email` dan `Kata Sandi`, toggle password, checkbox `Ingat saya`, tombol `Masuk`. Breakpoint desktop dipindah dari `lg` ke `xl` agar form `512px` dan hero tidak bertumpuk.
- `resources/views/auth/login.blade.php` — tinggi card dibuat adaptif `xl:h-[min(816px,100dvh)]`; hero memakai `h-[min(735px,90.07dvh)] w-auto`; posisi atas form memakai `clamp(16px,calc(100dvh_-_536px),143.5px)` agar tidak ada scroll di viewport pendek dan tombol tetap terlihat.
- `resources/views/auth/login.blade.php` — field email/password memakai floating label ala Facebook: label di tengah saat kosong, float ke atas saat fokus atau terisi dengan `200ms cubic-bezier(0.04,0,0,1)` dan scale `0.8667`; label tetap float saat terisi lalu blur, kembali saat kosong lalu blur. Placeholder `Email`/`Kata Sandi` transparan saat idle dan muncul saat fokus; warna teks mengikuti reference Logisys.
- `tests/Feature/Auth/AuthenticationTest.php` — tambah assertion UI Logisys tanpa mengubah test behavior login; assertion subtitle mengikuti teks revisi.

## File yang disentuh

- `app/View/Components/AuthLoginLayout.php`
- `resources/views/layouts/auth-login.blade.php`
- `resources/views/auth/login.blade.php`
- `tests/Feature/Auth/AuthenticationTest.php`
- `resources/images/auth/login-reference.png` — reference 2x hasil render Figma; tidak dipakai runtime.
- `public/images/auth/logisys-logo.png`
- `public/images/auth/login-hero.png`

## Verifikasi

- `php artisan test`: 45 test lulus, 186 assertion.
- `php vendor/bin/pint app/View/Components/AuthLoginLayout.php tests/Feature/Auth/AuthenticationTest.php`: passed.
- `npm run build`: passed; manifest dan asset build terbarui.
- `php artisan view:cache` lalu `php artisan view:clear`: passed.
- Render headless Chrome `1451x816`: logo `(106,144) 197x52`, judul `(103,261) 102x39`, subtitle `(101,321) 166x18`, hero `(787,81) 664x735`, tombol `(100,612) 512x48`; selisih maksimal sekitar 1px dari reference revisi.
- Animasi floating label diverifikasi lewat computed style: idle `top: 28px`, `transform: matrix(1,...)`; fokus `top: 0`, `transform: matrix(0.8667,...)`; terisi lalu blur tetap float; kosong lalu blur kembali idle; transition `top, transform, color` durasi `0.2s` dengan `cubic-bezier(0.04,0,0,1)`.
- Render `1451x816`: label email/password di tengah saat idle; screenshot fokus menunjukkan label float di border dan placeholder muncul di tengah field.
- Verifikasi `scrollHeight`: `1366x768`, `1366x720`, `1280x800`, `1280x720`, `1024x768` semuanya sama dengan tinggi viewport; tidak ada page scroll.
- Render `1366x650` dan `1366x560`: tombol `Masuk` tetap terlihat; hero mengecil proporsional.
- Render responsif `1280x800`, `1024x768`, `1920x1080`: layout tidak overlap; hero disembunyikan di bawah breakpoint `xl`.
- Warna utama dicek ulang dari reference revisi: `#C22C29`, `#313131`, `#656565`, `#79747E`, `#1C1B1F`, `#2C2C2C`, `#BA5A31`.

## Keputusan / Catatan

- Revisi Figma memperlebar frame dari `1065x816` menjadi `1451x816`; form tetap `512px` di kiri, hero diperlebar menjadi `664x735`.
- Scroll pada laptop berasal dari tinggi card yang dipatok `816px`; sekarang card, hero, dan offset form menyesuaikan tinggi viewport tanpa mengubah tampilan pada `1451x816`.
- Placeholder contoh diganti menjadi `Email` dan `Kata Sandi` agar perilaku isi field meniru Facebook; placeholder disembunyikan saat idle supaya tidak bertabrakan dengan label, lalu muncul saat fokus. Label akhir mengecil ke sekitar `13px` karena scale `0.8667` mengikuti animasi Facebook.
- Font dipilih Plus Jakarta Sans berdasarkan perbandingan rasio glyph terhadap reference; belum dikonfirmasi owner.
- Asset di-crop dari full-frame reference karena `figma_get_figma_data` masih rate-limited dan child asset ID belum tersedia.
- Tidak ada perubahan controller, request, route, schema, role, atau alur autentikasi.
- Menunggu review visual owner untuk akurasi pixel.
- Belum ada commit.
