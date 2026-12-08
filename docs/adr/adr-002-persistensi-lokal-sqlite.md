# ADR-002: Persistensi Lingkungan Lokal dan Pengujian Berbasis SQLite

- **Tanggal**: 2026-11-01
- **Status**: Diterima

## Konteks

Pengujian otomatis dan pengembangan lokal sebelumnya mengharuskan kontainer basis data MySQL selalu aktif. Hal ini memperlambat eksekusi rangkaian tes di lingkungan pengembang lokal dan menyulitkan evaluasi cepat tanpa ketergantungan daemon eksternal.

## Alternatif

1. **Wajib Menggunakan MySQL untuk Semua Lingkungan:** Menjamin keselarasan dialek SQL penuh, namun menambah beban konsumsi sumber daya mesin pengembang.
2. **Dual Driver (SQLite untuk Pengujian & Lokal, MySQL untuk Produksi):** Menjalankan pengujian otomatis menggunakan SQLite in-memory dan menyediakan opsi SQLite file untuk pengembangan lokal, sementara lingkungan produksi tetap menggunakan MySQL.

## Keputusan

Mengadopsi pendekatan dual driver. Berkas `phpunit.xml` dan konfigurasi koneksi aplikasi diatur agar mengutamakan driver SQLite saat pengujian berjalan, sementara berkas konfigurasi Docker dan Sail tetap dipertahankan untuk kebutuhan integrasi berlanjut.

## Konsekuensi

- Eksekusi pengujian PHPUnit menjadi sangat cepat karena berjalan di memori.
- Diperlukan kedisiplinan dalam penulisan kueri agar tidak memanfaatkan sintaksis khusus MySQL yang tidak kompatibel dengan SQLite.

## Status Implementasi

Tuntas dikonfigurasi pada `phpunit.xml` dan berkas lingkungan `.env.example`.
