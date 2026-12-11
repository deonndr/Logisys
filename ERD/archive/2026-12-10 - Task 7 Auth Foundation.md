# ERD Current — Task 7 (Auth Foundation)

- Tanggal: 2026-12-10
- Status: Done
- Migration terkait: tidak ada (Task 7 tidak mengubah schema)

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

- Task 7 tidak mengubah/menambah migration; delta schema tetap sama dengan Task 6.
- `php artisan migrate:status`: 16 migration `Ran`.
- `php artisan test`: 24 test lulus (termasuk migrasi SQLite in-memory).
- Auth hybrid (username/email) dan status `active` diverifikasi via seeder + Auth attempt.

## Catatan

- Task 7 hanya mengubah aplikasi (model, seeder, route, UI login), bukan schema.
- Tidak ada tabel `password_reset_tokens`; reset password hanya lewat command owner.
- Registrasi publik dihapus; akun dibuat internal.
