# ADR-001: Injeksi Service Konkret dan Eliminasi Abstraksi Repositori 1:1

- **Tanggal**: 2026-11-01
- **Status**: Diterima

## Konteks

Pola repositori sebelumnya dibuat dengan antarmuka 1:1 untuk setiap model Eloquent (`ProjectRepositoryInterface`, `TaskRepositoryInterface`). Implementasi kelas hanya meneruskan pemanggilan metode bawaan Eloquent tanpa variasi driver atau kebutuhan polimorfisme runtime. Pendekatan ini meningkatkan kompleksitas kode tanpa memberikan nilai tambah pada modularitas.

## Alternatif

1. **Mempertahankan Repositori Interface 1:1:** Menjaga antarmuka formal untuk setiap entitas, namun menyebabkan duplikasi penulisan kode dan indirection yang tidak memiliki kegunaan langsung.
2. **Injeksi Langsung Model Eloquent ke Controller:** Menghapus seluruh layer abstraksi, namun mencampuradukkan penanganan HTTP dengan logika bisnis aplikasi.
3. **Domain Service Konkret dengan Pemanggilan Eloquent:** Memusatkan logika bisnis pada kelas service konkret yang berinteraksi langsung dengan model Eloquent tanpa lapisan interface perantara.

## Keputusan

Mengadopsi pendekatan nomor 3: Mengeliminasi antarmuka repositori redundan dan memusatkan operasi manipulasi data pada Domain Service konkret (`ProjectService`, `TaskService`, `CommentService`, `AuthService`).

## Konsekuensi

- Jalur eksekusi logika lebih ringkas dan mudah ditelusuri.
- Mengurangi jumlah berkas boilerplate di dalam basis kode.
- Jika di masa mendatang dibutuhkan driver database non-relasional, antarmuka baru dapat diperkenalkan secara selektif pada batas modul terkait.

## Status Implementasi

Tuntas diimplementasikan pada seluruh modul aplikasi di `app/Services/`.
