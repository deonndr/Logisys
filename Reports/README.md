# Agent Work Reports

Folder ini mencatat setiap task yang dikerjakan agent, untuk audit dan revert jika ada miskomunikasi.

## Aturan

- `CURRENT.md` berisi laporan task yang sedang/terakhir dikerjakan.
- Saat task selesai, pindahkan isi `CURRENT.md` ke `archive/YYYY-MM-DD - <judul task>.md`, lalu ganti `CURRENT.md` dengan task berikutnya.
- Arsip tidak dihapus; riwayat lama ditumpuk di `archive/`.
- Setiap laporan minimal memuat: tujuan, yang dibuat, yang diubah, file yang disentuh, verifikasi, dan keputusan/catatan.

## Struktur

```
Reports/
  CURRENT.md
  _TEMPLATE.md
  archive/
```
