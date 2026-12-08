# ADR-005: Kontrol Konkurensi Transisi Status Tugas Menggunakan Penguncian Pesimistis

- **Tanggal**: 2026-11-01
- **Status**: Diterima

## Konteks

Ketika beberapa pengguna atau proses latar belakang memodifikasi status tugas yang sama dalam waktu bersamaan, kondisi perlombaan (*race condition*) dapat menyebabkan status akhir tidak valid atau menimpa status yang telah didahului oleh transaksi lain.

## Alternatif

1. **Pembaruan Kolom Langsung Tanpa Transaksi:** Rawan menghasilkan data inkonsisten saat beban mutasi tinggi.
2. **Optimistic Locking Menggunakan Versi Kolom:** Membutuhkan penambahan kolom versi di tabel dan penanganan pengecualian di sisi klien jika terjadi konflik.
3. **Pessimistic Locking di dalam Transaksi Database:** Mengunci baris data tugas menggunakan `lockForUpdate()` selama blok transaksi berlangsung.

## Keputusan

Mengadopsi pendekatan penguncian pesimistis pada metode `TaskService::updateStatus`. Baris data tugas dikunci hingga transaksi selesai sebelum status baru dicatat dan event penugasan dipicu.

## Konsekuensi

- Integritas urutan perubahan status terjamin secara mutlak pada tingkat database.
- Terdapat latensi minimal bagi transaksi konkuren berikutnya yang menunggu pelepasan kunci baris data.

## Status Implementasi

Tuntas diimplementasikan pada `app/Services/TaskService.php` dan terverifikasi pada suite `tests/Feature/TaskStatusTransitionTest.php`.
