# Task 9 — Models, Relationships & Master Data Seeders

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: model Eloquent, relasi dua arah, dan data master awal untuk 13 tabel domain.

## Scope

- 13 model domain: supplier, category, product, location, customer, purchase order, PO detail, sales order, SO detail, inventory, stock adjustment, stock movement, audit log.
- Relasi dua arah sesuai FK ERD.
- Seeder master data idempotent: kategori, supplier, produk, lokasi, customer.
- Test relasi domain dan test idempotensi seeder.
- Tanpa perubahan schema dan tanpa seeder transaksi.

## Yang dibuat

- `Supplier`, `Category`, `Product`, `Location`, `Customer`.
- `PurchaseOrder`, `PoDetail`, `SalesOrder`, `SoDetail`.
- `Inventory`, `StockAdjustment`, `StockMovement`, `AuditLog`.
- `CategorySeeder`, `SupplierSeeder`, `ProductSeeder`, `LocationSeeder`, `CustomerSeeder`.
- `DomainRelationshipsTest`, `MasterDataSeederTest`.

## Yang diubah

- `app/Models/User.php`: relasi `purchaseOrders`, `salesOrders`, `requestedStockAdjustments`, `approvedStockAdjustments`, `stockMovements`, `auditLogs`.
- `database/seeders/DatabaseSeeder.php`: memanggil seeder master data sebelum pembuatan admin.
- `Reports/CURRENT.md`, `ERD/CURRENT.md`.

## File yang disentuh

- `app/Models/Supplier.php`, `Category.php`, `Product.php`, `Location.php`, `Customer.php`
- `app/Models/PurchaseOrder.php`, `PoDetail.php`, `SalesOrder.php`, `SoDetail.php`
- `app/Models/Inventory.php`, `StockAdjustment.php`, `StockMovement.php`, `AuditLog.php`
- `app/Models/User.php`
- `database/seeders/CategorySeeder.php`, `SupplierSeeder.php`, `ProductSeeder.php`, `LocationSeeder.php`, `CustomerSeeder.php`
- `database/seeders/DatabaseSeeder.php`
- `tests/Feature/Models/DomainRelationshipsTest.php`
- `tests/Feature/Models/MasterDataSeederTest.php`
- `Reports/CURRENT.md`, `ERD/CURRENT.md`

## Verifikasi

- Pint lulus pada model, seeder, dan test yang diubah.
- `php artisan test`: 32 test lulus, 120 assertion.
- `DomainRelationshipsTest`: seluruh relasi FK dua arah, cast tanggal, dan cast angka terverifikasi.
- `MasterDataSeederTest`: seeder idempotent saat dijalankan dua kali.
- `php artisan db:seed --force`: 5 seeder master data `DONE`.
- Data aktual: 5 kategori, 4 supplier, 10 produk, 6 lokasi, 4 customer; admin dan 5 role tetap ada.
- `php artisan migrate:status`: 16 migration `Ran`; tidak ada perubahan schema.

## Catatan

- Seeder transaksi (PO/SO/inventory/movement/adjustment/audit) belum dibuat karena alur bisnis dan konsistensi stok belum diimplementasikan; data transaksi harus dibuat lewat modul agar `stock_movements` dan `audit_logs` konsisten. Konfirmasi owner jika demo transaksi tetap diperlukan.
