# ADR-004: Mekanisme Proteksi Transaksi Jaringan Menggunakan Idempotency Key

- **Tanggal**: 2026-11-01
- **Status**: Diterima

## Konteks

Pada kondisi jaringan dengan latensi tinggi atau percobaan pengiriman ulang otomatis dari aplikasi klien, pemanggilan endpoint mutasi data (`POST /api/projects`, `POST /api/tasks`) berisiko menciptakan entitas ganda yang tidak diinginkan.

## Alternatif

1. **Mengandalkan Pengecekan Duplikasi Manual di Controller:** Rentan terhadap celah waktu di antara pengecekan dan penyimpanan.
2. **Penerapan Idempotency Key Middleware:** Memanfaatkan header HTTP standar `X-Idempotency-Key` yang dipadukan dengan layer cache untuk mendeteksi permintaan berulang dan mengembalikan respon tersimpan secara langsung.

## Keputusan

Menerapkan `IdempotencyMiddleware` pada endpoint pembuatan sumber daya. Kunci disimpan pada cache selama 24 jam bersama payload respon hasil eksekusi pertama.

## Konsekuensi

- Mencegah timbulnya data duplikat pada tingkat jaringan.
- Memerlukan klien API untuk mengirimkan nilai UUID unik pada header `X-Idempotency-Key`.

## Status Implementasi

Tuntas diimplementasikan pada `app/Http/Middleware/IdempotencyMiddleware.php` dan terverifikasi pada suite `tests/Feature/IdempotencyTest.php`.
