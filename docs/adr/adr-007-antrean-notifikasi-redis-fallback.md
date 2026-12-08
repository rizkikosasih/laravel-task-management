# ADR-007: Worker Antrean Multi-Kanal Asinkron Redis, Isolasi Kanal Mail/Database, & Resilient Fallback

- **Tanggal**: 2026-12-01
- **Status**: Diterima

## Konteks

Listener `SendTaskAssignedNotification` sebelumnya hanya menulis entri log tanpa pengiriman email maupun persistensi notifikasi in-app, serta belum dipicu pada delegasi ulang di `TaskService::update`. Selain itu, eksekusi pengiriman email dan penyimpanan database dalam satu job tunggal berisiko menggandakan baris notifikasi in-app apabila transport SMTP mengalami kegagalan dan memicu percobaan ulang. Di sisi infrastruktur, koneksi Redis statis akan menjatuhkan permintaan API apabila server Redis luring atau tidak tersedia pada runner CI.

## Alternatif

1. **Satu Job Listener Monolitik ke Redis:** Mengirim email dan menyimpan notifikasi dalam satu fungsi `handle()` dengan koneksi Redis keras (*hardcoded*). Rentan duplikasi in-app saat retry SMTP serta memicu galat HTTP 500 saat Redis luring.
2. **Notifikasi Multi-Kanal Terisolasi (`ShouldQueue`) + Resilient Fallback + Orkestrator Dev Native PHP:** Memisahkan pengiriman kanal `mail` (`TaskAssignedMail`) dan `database` (tabel `notifications`) melalui `TaskAssignedNotification implements ShouldQueue` pada kanal antrean `notifications`, menambahkan pengalihan otomatis `redis` ke `database` di `AppServiceProvider`, serta menyediakan `DevServeCommand` (`app:dev`) berbasis `symfony/process` tanpa Node.js.

## Keputusan

Mengadopsi alternatif kedua. `TaskAssignedNotification` mengisolasi job per kanal pada antrean `notifications` dengan 3 kali percobaan dan *backoff* `[10, 60, 300]` detik, mengecualikan penugasan mandiri serta tugas yang telah dipindahkan (`shouldSend()`), dan memelihara kompatibilitas lokal/CI melalui fallback otomatis `redis` ke `database` di `AppServiceProvider`. Akses notifikasi klien disajikan via `/api/notifications` menggunakan keyset cursor pagination dan proteksi kepemilikan anti-IDOR.

## Konsekuensi

- Positif: Retry kegagalan transport SMTP tidak menggandakan notifikasi in-app; transaksi pembuatan/perubahan tugas tetap sukses walau Redis luring; dan pengembangan lokal tetap berjalan satu perintah via `composer dev` tanpa melanggar ADR-003.
- Batasan: Memerlukan worker aktif (`php artisan queue:work` atau `composer dev`) agar antrean pada kanal `notifications` diproses.

## Status Implementasi

Tuntas diimplementasikan pada `TaskAssignedNotification`, `TaskAssignedMail`, `NotificationService`, `NotificationController`, `AppServiceProvider`, `DevServeCommand`, serta rangkaian `TaskAssignedNotificationTest`, `NotificationApiTest`, dan `DevServeCommandTest`.
