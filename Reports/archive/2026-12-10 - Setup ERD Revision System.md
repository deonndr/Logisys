# Task — Setup ERD Revision System

- Tanggal: 2026-12-10
- Status: Done
- Tujuan: menyiapkan folder `ERD/` dengan sistem yang sama seperti `Reports/`: baseline approved, CURRENT kondisi aktual, archive, dan aturan update.

## Yang dibuat

- `ERD/README.md` — aturan update/arsip/promote dan larangan menulis ke path OneDrive.
- `ERD/_TEMPLATE.md` — format delta ERD.
- `ERD/CURRENT.md` — kondisi aktual aplikasi setelah Task 1–2.
- `ERD/CURRENT.drawio` — salinan ERD approved (belum ada perubahan visual).
- `ERD/APPROVED/ERDRev.drawio` — source XML yang diekstrak dari PNG approved.
- `ERD/APPROVED/ERDRev.png` — salinan PNG approved.
- `ERD/archive/` — folder arsip.

## Yang diubah

- Melanjutkan konvensi laporan: laporan Task 2 diarsipkan, `Reports/CURRENT.md` diganti dengan laporan task ini.

## File yang disentuh

- `ERD/README.md`
- `ERD/_TEMPLATE.md`
- `ERD/CURRENT.md`
- `ERD/CURRENT.drawio`
- `ERD/APPROVED/ERDRev.drawio`
- `ERD/APPROVED/ERDRev.png`
- `Reports/archive/2026-12-10 - Task 2 Username.md`
- `Reports/CURRENT.md`

## Verifikasi

- Source ERD diekstrak dari embedded mxfile `ERDRev.drawio.png`; XML valid (mengandung `username`, `REVISI`, `PURCHASE_ORDERS`).
- `ERD/CURRENT.png` berhasil diekspor via draw.io CLI (543 KB).
- Hash PNG OneDrive tetap `4389BCD54226E780CE169A8DC3EFBCB570D5A11F8F8FAE0702310306F6514B53` (tidak berubah).
- Struktur folder `ERD/` dan `Reports/archive/` terverifikasi.

## Catatan

- Path `C:\Users\Hype\OneDrive\Documents\DesignSystem` hanya dibaca; tidak ada perubahan.
- Task berikutnya setelah setup: Task 3 (enum status).
