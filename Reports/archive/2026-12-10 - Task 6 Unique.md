# Task 6 — Unique Constraint pada Identitas Bisnis

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: mencegah duplikasi role, SKU, bin code, nomor PO, dan nomor SO di level database.

## Rencana

- `roles.role_name` UNIQUE.
- `products.sku` UNIQUE.
- `locations.bin_code` UNIQUE.
- `purchase_orders.po_number` UNIQUE.
- `sales_orders.so_number` UNIQUE.
- Catat sebagai deviasi fungsional karena ERD tidak menandai unique.

## Yang dibuat

- UNIQUE constraint pada `roles.role_name`, `products.sku`, `locations.bin_code`, `purchase_orders.po_number`, `sales_orders.so_number`.

## Yang diubah

- `2026_12_08_000001_create_roles_table.php`: `role_name` diberi `->unique()`.
- `2026_12_08_000005_create_products_table.php`: `sku` diberi `->unique()`.
- `2026_12_08_000006_create_locations_table.php`: `bin_code` diberi `->unique()`.
- `2026_12_08_000008_create_purchase_orders_table.php`: `po_number` diberi `->unique()`.
- `2026_12_08_000010_create_sales_orders_table.php`: `so_number` diberi `->unique()`.

## File yang disentuh

- `database/migrations/2026_12_08_000001_create_roles_table.php`
- `database/migrations/2026_12_08_000005_create_products_table.php`
- `database/migrations/2026_12_08_000006_create_locations_table.php`
- `database/migrations/2026_12_08_000008_create_purchase_orders_table.php`
- `database/migrations/2026_12_08_000010_create_sales_orders_table.php`
- `ERD/CURRENT.md`
- `Reports/CURRENT.md`

## Verifikasi

- `php artisan migrate:fresh --force`: 16 migration berhasil.
- information_schema: 5 UNIQUE constraint terpasang:
  - `roles_role_name_unique`
  - `products_sku_unique`
  - `locations_bin_code_unique`
  - `purchase_orders_po_number_unique`
  - `sales_orders_so_number_unique`

## Catatan

- Unique bersifat case-sensitive; versi case-insensitive di luar scope.
- Aplikasi wajib menangani `QueryException` duplikat menjadi pesan validasi.
