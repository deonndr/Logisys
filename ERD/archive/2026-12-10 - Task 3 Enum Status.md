# ERD Current — Task 3 (Enum Status)

- Tanggal: 2026-12-10
- Status: Done
- Migration terkait: `2026_12_08_000008`, `000010`, `000012`, `000013`

## Delta vs ERD Approved

| Tabel/Area | ERD Approved | Aktual | Alasan | Status |
|---|---|---|---|---|
| PK/FK semua tabel | `int` | `integer` | Task 1 | Sesuai ERD |
| `users.username` | Ada | Ada, UNIQUE | Task 2 | Sesuai ERD + deviasi fungsional (unique) |
| `users.name`, `email`, `email_verified_at`, `remember_token` | Tidak ada | Ada | Kebutuhan Breeze | Deviasi fungsional, menunggu keputusan |
| `users.status` default | Tidak ditandai | `active` | Mempermudah pembuatan user | Deviasi fungsional |
| `created_at`/`updated_at` semua tabel | Tidak ada | Ada | Pencatatan waktu | Deviasi fungsional disetujui owner |
| `purchase_orders.status` | Enum: Pending, Received | Enum: Pending, Received | Task 3 | Sesuai ERD |
| `sales_orders.status` | Enum: Pending, Picked, Shipped | Enum: Pending, Picked, Shipped | Task 3 | Sesuai ERD |
| `inventories.status` | Enum: Good, Quarantine | Enum: Good, Quarantine | Task 3 | Sesuai ERD |
| `stock_adjustments.status` | Enum: Pending, Approved, Rejected | Enum: Pending, Approved, Rejected | Task 3 | Sesuai ERD |
| Unique `roles.role_name`, `products.sku`, `locations.bin_code`, `purchase_orders.po_number`, `sales_orders.so_number` | Tidak ditandai | Belum ada | Belum dikerjakan | Pending Task 6 |
| Default `qty_received`, `qty_picked` = 0 | Tidak ditandai | Belum ada | Belum dikerjakan | Pending Task 4 |
| Nullable `inventories.lot_number`, `expiry_date`, `stock_adjustments.approved_by`, `audit_logs.user_id` | Tidak ditandai | NOT NULL | Belum dikerjakan | Pending Task 5 |
| `sessions` | Tidak ada | Ada; `user_id` bigint | Breeze/framework | Infrastruktur |
| `migrations` | Tidak ada | Ada | Framework | Infrastruktur |

## Verifikasi

- `php artisan migrate:fresh --force`: 16 migration berhasil.
- information_schema: 4 CHECK constraint status ada dengan nilai persis sesuai ERD:
  - `purchase_orders_status_check`: `Pending`, `Received`
  - `sales_orders_status_check`: `Pending`, `Picked`, `Shipped`
  - `inventories_status_check`: `Good`, `Quarantine`
  - `stock_adjustments_status_check`: `Pending`, `Approved`, `Rejected`

## Catatan

- Status tambahan (Cancelled/Packed/partial) tidak dipakai.
- Task berikutnya: Task 4 — default 0 untuk `qty_received` dan `qty_picked`.
