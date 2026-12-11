# Audit & Rencana Penyelarasan Migration dengan ERD

- Tanggal: 2026-12-10
- Status: In Progress — menunggu keputusan owner sebelum mengubah migration
- Tujuan: menyamakan struktur database dengan ERD `ERDRev` (sumber: `C:\Users\Hype\OneDrive\Documents\DesignSystem\UML_DIAGRAMS\UML\ERDRev.drawio.png`), sekaligus mencatat kebutuhan fungsional yang tidak ada di ERD.

## Kondisi saat ini

- Git bersih di commit `0fbe414` (feat(db): add initial db migration).
- 15 migration ERD + `sessions` sudah ada; database `logisys_dev` kosong (semua tabel 0 baris).
- Model/seed/RBAC dari sesi sebelumnya sudah dibuang permanen (sesuai keputusan owner).

## Temuan audit

| Area | ERD | Migration sekarang |
|---|---|---|
| Tabel | 15 tabel | 15 tabel + `migrations` + `sessions` |
| `users` | `username` | Tidak ada `username`; ada `name`, `email`, `email_verified_at`, `remember_token` |
| Enum status | PO: Pending/Received; SO: Pending/Picked/Shipped; Inventories: Good/Quarantine; Stock Adjustments: Pending/Approved/Rejected | Semua `varchar` tanpa CHECK |
| Tipe ID | `int` | `bigint` |
| Unique | Tidak ditandai | Hanya `users.email` |
| Timestamp | Hanya `timestamp` di stock_movements & audit_logs | `created_at`/`updated_at` di semua tabel |
| Nullable | Tidak ditandai | `inventories.lot_number`, `inventories.expiry_date`, `stock_adjustments.approved_by`, `audit_logs.user_id` NOT NULL |
| Default | Tidak ditandai | Hanya `users.status='active'` |

Relasi FK sudah sesuai ERD.

## Laporan kebutuhan fungsional di luar ERD

- Login email + username: butuh `username` (ada di ERD) dan `email` (tidak ada di ERD).
- Remember me: `remember_token` (tidak ada di ERD).
- Verifikasi email: `email_verified_at` (tidak ada di ERD).
- Reset password: butuh tabel `password_reset_tokens` (tidak ada di ERD); route aktif tetapi tabel tidak ada.
- Session driver database: `sessions` (tidak ada di ERD, saat ini driver `file`).
- Approval adjustment: `approved_by` harus nullable agar status Pending bisa disimpan.
- Audit login gagal: `audit_logs.user_id` harus nullable.
- Pencatatan waktu: `created_at`/`updated_at` (tidak ada di ERD).
- Registrasi publik: form tidak mengisi `role_id` yang wajib, sehingga error.
- Reservasi stok FEFO: ERD tidak punya kolom/tabel reservasi; perlu keputusan terpisah.

## Rencana perubahan migration

1. `000002 users`: tambah `username` unik; pertahankan `email` untuk login/verifikasi.
2. Unique: `roles.role_name`, `products.sku`, `locations.bin_code`, `purchase_orders.po_number`, `sales_orders.so_number`.
3. Enum status sesuai ERD di PO, SO, Inventories, Stock Adjustments.
4. Default 0: `qty_received`, `qty_picked`; default status: `active`, `Pending`, `Good`.
5. Nullable: `inventories.lot_number`, `inventories.expiry_date`, `stock_adjustments.approved_by`, `audit_logs.user_id`.
6. Putuskan tipe ID: `int` (ERD) atau tetap `bigint`.
7. Putuskan `password_reset_tokens` (tambah) atau hapus route reset; `sessions` dipertahankan atau dihapus.
8. Verifikasi dengan `migrate:fresh` dan cek ulang information_schema.

## Keputusan yang menunggu owner

1. Tipe ID: ikut ERD (`int`) atau tetap `bigint`?
2. Setuju extra fungsional di atas dicatat sebagai deviasi resmi?
3. Reset password: tambah tabel atau matikan fiturnya?
4. Registrasi publik: matikan (admin buat user) atau beri default role?
5. `name` Breeze: dipertahankan atau dihapus?
6. `sessions`: dipertahankan atau dihapus?

## Yang dibuat

- `Reports/README.md`, `Reports/_TEMPLATE.md`, `Reports/CURRENT.md` (sistem pencatatan laporan kerja).

## Yang diubah

- Belum ada perubahan migration; menunggu keputusan.

## File yang disentuh

- `Reports/README.md`
- `Reports/_TEMPLATE.md`
- `Reports/CURRENT.md`

## Verifikasi

- Audit DB via information_schema: 17 tabel, semua tabel domain 0 baris, 16 migration tercatat.
- Pembacaan 16 file migration dikonfirmasi sesuai temuan di atas.
