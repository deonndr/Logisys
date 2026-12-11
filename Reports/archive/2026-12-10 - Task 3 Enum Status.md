# Task 3 — Enum Status Sesuai ERD

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: mengunci nilai `status` di 4 tabel agar hanya menerima nilai yang ditetapkan ERD.
- Keputusan owner: tanpa status tambahan (Cancelled/Packed/partial); partial receiving dilacak lewat `qty_received`.

## Rencana

- `purchase_orders.status`: `Pending`, `Received`
- `sales_orders.status`: `Pending`, `Picked`, `Shipped`
- `inventories.status`: `Good`, `Quarantine`
- `stock_adjustments.status`: `Pending`, `Approved`, `Rejected`

## Yang dibuat

- CHECK constraint `status` pada 4 tabel melalui `$table->enum(...)`.

## Yang diubah

- `2026_12_08_000008_create_purchase_orders_table.php`: `status` menjadi enum `Pending`, `Received`.
- `2026_12_08_000010_create_sales_orders_table.php`: `status` menjadi enum `Pending`, `Picked`, `Shipped`.
- `2026_12_08_000012_create_inventories_table.php`: `status` menjadi enum `Good`, `Quarantine`.
- `2026_12_08_000013_create_stock_adjustments_table.php`: `status` menjadi enum `Pending`, `Approved`, `Rejected`.

## File yang disentuh

- `database/migrations/2026_12_08_000008_create_purchase_orders_table.php`
- `database/migrations/2026_12_08_000010_create_sales_orders_table.php`
- `database/migrations/2026_12_08_000012_create_inventories_table.php`
- `database/migrations/2026_12_08_000013_create_stock_adjustments_table.php`
- `ERD/CURRENT.md`
- `Reports/CURRENT.md`

## Verifikasi

- `php artisan migrate:fresh --force`: 16 migration berhasil.
- information_schema: 4 CHECK constraint status ada dengan nilai persis sesuai ERD:
  - `purchase_orders_status_check`: `Pending`, `Received`
  - `sales_orders_status_check`: `Pending`, `Picked`, `Shipped`
  - `inventories_status_check`: `Good`, `Quarantine`
  - `stock_adjustments_status_check`: `Pending`, `Approved`, `Rejected`

## Catatan

- Status tambahan tidak ditambahkan; perubahan nilai status nanti harus lewat revisi ERD + migration.
