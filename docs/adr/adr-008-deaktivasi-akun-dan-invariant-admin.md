# ADR-008: Deaktivasi Akun Non-Destruktif, Penanda `has_local_password` Fail-Closed, & Penguncian Invariant Admin Terakhir

- **Tanggal**: 2026-12-01
- **Status**: Diterima

## Konteks

Penambahan modul Admin User Management (`/api/admin/users`) dan Self-Service Profile & Password (`PUT /api/auth/profile`, `PUT /api/auth/password`) memunculkan empat risiko arsitektural pada skema dan alur otentikasi eksisting:
1. Kolom `is_oauth_user` bernilai `true` baik pada akun murni `OAuth2` maupun akun lokal yang melakukan `Account Linking`, sehingga tidak dapat dipakai untuk melewati verifikasi `current_password` tanpa membuka celah bypass kredensial.
2. Penggunaan `SoftDeletes` pada model `User` akan memutus referensi historis relasi `created_by`, `assigned_to`, dan `user_id` pada proyek, tugas, serta komentar.
3. Mutasi peran dan deaktivasi konkuren oleh dua `Admin` aktif dapat menurunkan jumlah `Admin` aktif menjadi nol tanpa penguncian transaksi deterministik.
4. Perubahan kata sandi memerlukan keseimbangan antara pencabutan sesi perangkat lain yang berpotensi dikompromikan dengan keberlanjutan sesi SPA aktif.

## Alternatif

1. **Nullable `users.password` + `SoftDeletes` + Rotasi Penuh Token:** Mengubah `password` menjadi nullable di SQLite membutuhkan rebuild tabel dengan risiko kegagalan rollback; `SoftDeletes` merusak kueri relasi historis; rotasi penuh memaksa seluruh interceptor SPA memperbarui token secara sinkron.
2. **Kolom Eksplisit `is_active` + `has_local_password` (Fail-Closed) + Penguncian `ORDER BY id ASC` + Pencabutan Token Sesi Lain:** Mempertahankan `users.password` `NOT NULL`, memodelkan deaktivasi non-destruktif via `is_active` & `deactivated_at` dengan middleware `EnsureUserIsActive`, mengunci baris `Admin` aktif berurutan `ORDER BY id ASC` via `lockForUpdate()`, menyeragamkan kompleksitas kata sandi (huruf, angka, simbol) pada registrasi dan perubahan kata sandi, serta mencabut token `Laravel Sanctum` selain sesi aktif (`whereKeyNot`).

## Keputusan

Mengadopsi alternatif kedua. Migrasi `2026_12_01_000002_add_account_management_columns_to_users_table` menambahkan `avatar_url` (`VARCHAR(2048)`), `is_active` (`BOOLEAN NOT NULL DEFAULT true`), `has_local_password` (`BOOLEAN NOT NULL DEFAULT true`), `deactivated_at` (`TIMESTAMP(6)`), dan indeks komposit `users_active_created_id_idx` dengan pemisahan `dropIndex` sebelum `dropColumn` pada `down()`. Pengelolaan admin dipisahkan ke `AdminUserService`, pengelolaan profil/kata sandi ke `ProfileService`, dan serialisasi `User` dipusatkan pada `UserResource`. Penugasan tugas baru menolak `User` nonaktif pada `StoreTaskRequest`/`UpdateTaskRequest` dan `TaskAssignedNotification::shouldSend()`.

## Konsekuensi

- Positif: Akun lokal tertaut `OAuth2` tidak dapat mem-bypass verifikasi `current_password`; histori proyek/tugas/komentar tetap utuh saat akun dinonaktifkan; invariant minimal satu `Admin` aktif terjaga tanpa risiko deadlock lintas InnoDB dan SQLite; seluruh kredensial dan hash terisolasi dari payload maupun log.
- Batasan: Pengunggahan berkas avatar lokal melalui `multipart/form-data` memerlukan `POST /api/auth/profile` dengan `_method=PUT` akibat keterbatasan parsing `PUT` native PHP; klien registrasi wajib mematuhi aturan kata sandi kombinasi huruf, angka, dan simbol.

## Status Implementasi

Tuntas diimplementasikan pada migrasi `2026_12_01_000002_add_account_management_columns_to_users_table`, `User`, `EnsureUserIsActive`, `UserPolicy`, `UserResource`, `AdminUserService`, `ProfileService`, `AuthService`, `AdminUserController`, `ProfileController`, `StoreTaskRequest`, `UpdateTaskRequest`, `TaskAssignedNotification`, serta rangkaian `AdminUserManagementTest`, `ProfilePasswordTest`, `AuthTest`, dan `AuthServiceOAuthTest`.
