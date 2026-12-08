# ADR-003: Eliminasi Runtime Node.js dan Penegakan Pengetikan Ketat Native PHP

- **Tanggal**: 2026-11-01
- **Status**: Diterima

## Konteks

Repositori murni berfungsi sebagai penyedia antarmuka backend API, namun sebelumnya masih membawa dependensi `package.json`, konfigurasi Prettier, dan pustaka Node.js yang tidak memiliki keterkaitan dengan logika server.

## Alternatif

1. **Mempertahankan Prettier melalui Node.js:** Membutuhkan dua runtime berbeda (PHP dan Node.js) di dalam alur kerja pengembangan dan CI runner.
2. **Transisi Penuh ke Linter dan Toolchain Native PHP:** Menghapus ekosistem Node.js dan mengalihkan seluruh tugas pemformatan serta analisis kode ke Laravel Pint dan Larastan.

## Keputusan

Menghapus seluruh berkas dan ketergantungan Node.js dari repositori. Penegakan standar kode didelegasikan kepada Laravel Pint dengan konfigurasi `declare_strict_types` aktif dan Larastan pada tingkat analisis level 5.

## Konsekuensi

- Menghilangkan friksi dependensi lintas runtime pada alur integrasi GitHub Actions.
- Seluruh berkas PHP di dalam proyek memiliki deklarasi tipe yang ketat dan konsisten.

## Status Implementasi

Tuntas diverifikasi melalui `vendor/bin/pint --test` dan `vendor/bin/phpstan analyse` di lokal maupun runner CI.
