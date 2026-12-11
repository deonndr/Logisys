# Task 2 — Tambah `username` Sesuai ERD

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: ERD `USERS` punya `username`; migration belum punya. `email` dipertahankan untuk login/verifikasi (deviasi fungsional).

## Rencana

- Tambah `username` string unik pada migration `users`.
- `name`, `email`, `email_verified_at`, `remember_token` tetap dipertahankan untuk kebutuhan Breeze/login.
- Login via email + username dikerjakan di tahap auth (bukan task ini).

## Yang dibuat

- Kolom `users.username` (string, NOT NULL, UNIQUE).

## Yang diubah

- `2026_12_08_000002_create_users_table_logisys.php`: menambah `$table->string('username')->unique()` setelah `role_id`.

## File yang disentuh

- `database/migrations/2026_12_08_000002_create_users_table_logisys.php`

## Verifikasi

- `php artisan migrate:fresh --force`: 16 migration berhasil.
- information_schema: `users.username` = `character varying`, NOT NULL.
- Unique: `users_username_unique` dan `users_email_unique` ada.

## Keputusan / Catatan

- REKOMENDASI yang belum diputuskan: hapus `name` (dipakai sebagai nama tampilan).
- Task berikutnya: enum status sesuai ERD.
