# Task 1 — Samakan Tipe ID dengan ERD (`int`)

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: ERD memakai `int` untuk semua PK/FK; migration sekarang memakai `bigint`. Task ini hanya menyamakan tipe ID.

## Rencana

- Ganti `$table->id('...')` menjadi `$table->increments('...')` pada 15 migration ERD.
- Ganti `unsignedBigInteger` menjadi `unsignedInteger` pada kolom FK.
- `sessions` tidak diubah karena di luar ERD dan keputusannya terpisah.

## Yang dibuat

- Tidak ada file baru.

## Yang diubah

- 15 migration ERD: `$table->id('...')` diganti `$table->increments('...')`.
- Semua kolom FK: `unsignedBigInteger` diganti `unsignedInteger`.
- `users.user_id` tetap memakai komentar `// Keeping user_id as per ERD`.
- `sessions` tidak diubah; `sessions.user_id` masih `bigint` (di luar ERD).

## File yang disentuh

- `database/migrations/2026_12_08_000001_create_roles_table.php` s/d `000015_create_audit_logs_table.php`

## Verifikasi

- `grep` migration: tidak ada lagi `->id(`, `unsignedBigInteger`, atau `bigInteger`.
- `php artisan migrate:fresh --force`: 16 migration berhasil.
- Cek information_schema: seluruh PK/FK tabel ERD bertipe `integer`; hanya `sessions.user_id` yang masih `bigint` (non-ERD).

## Keputusan / Catatan

- Keputusan owner: tipe ID ikut ERD (`int`).
- Task berikutnya setelah ini: `username` (Task 2).
