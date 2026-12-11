# Task 4 — Default 0 untuk `qty_received` dan `qty_picked`

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: detail PO/SO baru otomatis mulai dari 0 untuk quantity yang belum diterima/di-pick, sesuai kondisi awal bisnis.

## Rencana

- `po_details.qty_received` default 0.
- `so_details.qty_picked` default 0.
- Catat sebagai deviasi fungsional karena ERD tidak menandai default.

## Yang dibuat

- Default 0 pada `po_details.qty_received` dan `so_details.qty_picked`.

## Yang diubah

- `2026_12_08_000009_create_po_details_table.php`: `qty_received` diberi `->default(0)`.
- `2026_12_08_000011_create_so_details_table.php`: `qty_picked` diberi `->default(0)`.

## File yang disentuh

- `database/migrations/2026_12_08_000009_create_po_details_table.php`
- `database/migrations/2026_12_08_000011_create_so_details_table.php`
- `ERD/CURRENT.md`
- `Reports/CURRENT.md`

## Verifikasi

- `php artisan migrate:fresh --force`: 16 migration berhasil.
- information_schema: `po_details.qty_received` default `0` (NOT NULL); `so_details.qty_picked` default `0` (NOT NULL).

## Catatan

- Default hanya untuk insert; proses receiving/picking tetap meng-update nilainya.
