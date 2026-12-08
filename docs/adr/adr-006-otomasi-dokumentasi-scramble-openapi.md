# ADR-006: Otomasi Dokumentasi Antarmuka Menggunakan Scramble OpenAPI

- **Tanggal**: 2026-11-01
- **Status**: Diterima

## Konteks

Dokumentasi API sering kali mengalami desinkronisasi dengan kode sumber jika ditulis secara manual (misalnya menggunakan anotasi Swagger/OpenAPI yang panjang di controller atau berkas YAML eksternal).

## Alternatif

1. **Menulis Anotasi Manual Swagger (L5-Swagger):** Membebani controller dengan baris komentar panjang yang mengaburkan logika bisnis.
2. **Generasi Otomatis via Scramble:** Memanfaatkan analisis statis tipe data request, resource, dan aturan validasi untuk menghasilkan spesifikasi OpenAPI 3.0 secara otomatis tanpa anotasi tambahan.

## Keputusan

Mengintegrasikan pustaka `dedoc/scramble` untuk menyediakan antarmuka dokumentasi interaktif pada endpoint `/docs/api` dan spesifikasi skema pada `/docs/api.json`.

## Konsekuensi

- Menghilangkan beban penulisan anotasi manual pada controller.
- Mengharuskan penulisan Form Request dan API Resource yang terstruktur agar tipe data terpetakan dengan akurat.

## Status Implementasi

Tuntas dipasang via Composer dan dapat diakses langsung pada rute `/docs/api`.
