# Task 5 — Nullable Kolom Sesuai Kebutuhan Bisnis

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: kolom yang secara bisnis boleh kosong tidak memaksa nilai palsu saat insert.

## Rencana

- `inventories.lot_number` nullable: produk tanpa batch.
- `inventories.expiry_date` nullable: produk non-expired.
- `stock_adjustments.approved_by` nullable: adjustment `Pending` belum punya approver.
- `audit_logs.user_id` nullable: aksi sistem/console tanpa user.
- Catat sebagai deviasi fungsional karena ERD tidak menandai nullable.

## Yang dibuat

- Nullable pada 4 kolom yang secara bisnis boleh kosong.

## Yang diubah

- `2026_12_08_000012_create_inventories_table.php`: `lot_number` dan `expiry_date` menjadi nullable.
- `2026_12_08_000013_create_stock_adjustments_table.php`: `approved_by` menjadi nullable.
- `2026_12_08_000015_create_audit_logs_table.php`: `user_id` menjadi nullable.

## File yang disentuh

- `database/migrations/2026_12_08_000012_create_inventories_table.php`
- `database/migrations/2026_12_08_000013_create_stock_adjustments_table.php`
- `database/migrations/2026_12_08_000015_create_audit_logs_table.php`
- `ERD/CURRENT.md`
- `Reports/CURRENT.md`

## Verifikasi

- `php artisan migrate:fresh --force`: 16 migration berhasil.
- information_schema: `inventories.lot_number`, `inventories.expiry_date`, `stock_adjustments.approved_by`, `audit_logs.user_id` semuanya `is_nullable = YES`.

## Catatan

- FK tidak diubah; aturan "Approved wajib punya approver" tetap tanggung jawab aplikasi sampai ada approval untuk CHECK constraint terpisah.
