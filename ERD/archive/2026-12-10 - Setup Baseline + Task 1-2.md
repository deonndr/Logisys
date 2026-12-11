# ERD Current — Setup Baseline + Task 1–2

- Tanggal: 2026-12-10
- Status: Done
- Migration terkait: `2026_12_08_000001` s/d `000015` (Task 1) dan `000002` (Task 2)

## Ringkasan kondisi aktual

- 15 tabel ERD + `migrations` + `sessions`.
- Semua PK/FK tabel ERD bertipe `integer` (sesuai ERD).
- `users.username` ada dan unik.

## Delta vs ERD Approved

| Tabel/Area | ERD Approved | Aktual | Alasan | Status |
|---|---|---|---|---|
| PK/FK semua tabel | `int` | `integer` | Task 1 menyamakan tipe ID | Sesuai ERD |
| `users.username` | Ada | Ada, UNIQUE | Task 2; unique untuk login | Sesuai ERD + deviasi fungsional (unique) |
| `users.name`, `email`, `email_verified_at`, `remember_token` | Tidak ada | Ada | Kebutuhan Breeze: login email, verifikasi, remember me | Deviasi fungsional, menunggu keputusan |
| `users.status` default | Tidak ditandai | `active` | Mempermudah pembuatan user | Deviasi fungsional |
| `created_at`/`updated_at` semua tabel | Tidak ada | Ada | Pencatatan waktu (Laravel) | Deviasi fungsional disetujui owner |
| Status PO/SO/Inventories/Stock Adjustments | Enum ERD | `varchar` tanpa CHECK | Belum dikerjakan | Pending Task 3 |
| Unique `roles.role_name`, `products.sku`, `locations.bin_code`, `purchase_orders.po_number`, `sales_orders.so_number` | Tidak ditandai | Belum ada | Belum dikerjakan | Pending Task 6 |
| Default `qty_received`, `qty_picked` = 0 | Tidak ditandai | Belum ada | Belum dikerjakan | Pending Task 4 |
| Nullable `inventories.lot_number`, `inventories.expiry_date`, `stock_adjustments.approved_by`, `audit_logs.user_id` | Tidak ditandai | NOT NULL | Belum dikerjakan | Pending Task 5 |
| Tabel `sessions` | Tidak ada | Ada; `user_id` bigint tanpa FK | Dibuat Breeze; session driver `file` | Infrastruktur framework |
| Tabel `migrations` | Tidak ada | Ada | Framework Laravel | Infrastruktur framework |

## Verifikasi

- `php artisan migrate:fresh --force`: 16 migration berhasil (terakhir setelah Task 2).
- information_schema: seluruh PK/FK tabel ERD `integer`; `users.username` NOT NULL dan UNIQUE.
- Source ERD approved diekstrak dari `ERDRev.drawio.png` (embedded mxfile); `ERD/APPROVED` berisi salinan lokal.
- Export `ERD/CURRENT.png` via draw.io CLI berhasil (543 KB).
- Path OneDrive tidak diubah.

## Catatan

- `CURRENT.drawio` masih salinan persis ERD approved; Task 1–2 tidak mengubah bentuk diagram.
- Task berikutnya: Task 3 — enum status sesuai ERD.
