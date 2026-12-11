# ERD Revision System

Folder ini mencatat kondisi ERD aktual aplikasi. ERD yang sudah di-approve tetap menjadi baseline.

## Aturan

- `APPROVED/` berisi ERD yang sudah di-approve. Tidak diubah tanpa persetujuan owner.
- `CURRENT.md` berisi delta antara kondisi aplikasi (migration/DB) dan ERD approved.
- `CURRENT.drawio` adalah diagram kondisi aktual. Update hanya jika bentuk diagram berubah (tabel, kolom, tipe, relasi, atau nilai enum).
- Alur update: edit migration -> jalankan/verifikasi DB -> update `CURRENT.md` (dan `CURRENT.drawio` bila perlu) -> export PNG.
- Saat task selesai: pindahkan `CURRENT.md` dan `CURRENT.drawio` ke `archive/YYYY-MM-DD - <task>.md/.drawio`, lalu ganti dengan template untuk task berikutnya.
- Revisi tidak otomatis menjadi ERD approved. Owner harus promote: setujui delta, jadikan `APPROVED/ERDRev2.*`, dan arsipkan baseline lama.
- Path OneDrive `C:\Users\Hype\OneDrive\Documents\DesignSystem` hanya untuk referensi baca; tidak boleh ditulis, diubah, atau dihapus.
- Export PNG: `& "C:\Users\Hype\AppData\Local\Programs\draw.io\draw.io.exe" --export --format png --output <out.png> <in.drawio>`

## Struktur

```
ERD/
  README.md
  _TEMPLATE.md
  APPROVED/
    ERDRev.drawio
    ERDRev.png
  CURRENT.md
  CURRENT.drawio
  CURRENT.png
  archive/
```
