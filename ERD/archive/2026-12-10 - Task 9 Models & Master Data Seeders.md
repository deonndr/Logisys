# ERD Current — Task 9 (Models & Master Data Seeders)

- Tanggal: 2026-12-10
- Status: Done
- Migration terkait: tidak ada (Task 9 tidak mengubah schema)

## Delta vs ERD Approved

| Tabel/Area | ERD Approved | Aktual | Alasan | Status |
|---|---|---|---|---|
| PK/FK semua tabel | `int` | `integer` | Task 1 | Sesuai ERD |
| `users.username` | Ada | Ada, UNIQUE | Task 2 | Sesuai ERD + deviasi fungsional (unique) |
| `users.name`, `email`, `email_verified_at`, `remember_token` | Tidak ada | Ada | Kebutuhan Breeze/login hybrid | Deviasi fungsional |
| `users.status` default | Tidak ditandai | `active` | Status akun internal | Deviasi fungsional |
| `created_at`/`updated_at` semua tabel | Tidak ada | Ada | Pencatatan waktu | Deviasi fungsional disetujui owner |
| `purchase_orders.status` | Enum: Pending, Received | Enum: Pending, Received | Task 3 | Sesuai ERD |
| `sales_orders.status` | Enum: Pending, Picked, Shipped | Enum: Pending, Picked, Shipped | Task 3 | Sesuai ERD |
| `inventories.status` | Enum: Good, Quarantine | Enum: Good, Quarantine | Task 3 | Sesuai ERD |
| `stock_adjustments.status` | Enum: Pending, Approved, Rejected | Enum: Pending, Approved, Rejected | Task 3 | Sesuai ERD |
| `qty_received`/`qty_picked` default | Tidak ditandai | Default 0 | Kondisi awal bisnis | Deviasi fungsional (Task 4) |
| `inventories.lot_number`, `expiry_date`; `stock_adjustments.approved_by`; `audit_logs.user_id` | Tidak ditandai | Nullable | Kebutuhan bisnis | Deviasi fungsional (Task 5) |
| Unique `roles.role_name`, `products.sku`, `locations.bin_code`, `purchase_orders.po_number`, `sales_orders.so_number` | Tidak ditandai | UNIQUE | Integritas identitas bisnis | Deviasi fungsional (Task 6) |
| `sessions` | Tidak ada | Ada; `user_id` bigint | Breeze/framework | Infrastruktur |
| `migrations` | Tidak ada | Ada | Framework | Infrastruktur |

## Verifikasi

- Task 9 tidak mengubah/menambah migration; delta schema tetap sama dengan Task 8.
- `php artisan migrate:status`: 16 migration `Ran`.
- Model dan relasi diverifikasi lewat `DomainRelationshipsTest`; seeder master data diverifikasi lewat `MasterDataSeederTest`.
- `php artisan test`: 32 test lulus.

## Catatan

- Task 9 hanya menambah model, relasi, dan seeder master data; tidak ada perubahan schema.
