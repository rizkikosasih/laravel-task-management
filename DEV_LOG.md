# Developer Activity Log (DEV_LOG)

Bulan Berjalan: Desember 2026  
Format: Tanggal - Pengembang - Ringkasan Aktivitas Teknis  

---

## 2026-12-10

### Portabilitas Pencarian SQL Lintas Engine, Seeder Berbasis Env, dan Hardening Docker/CI

- **Helper Pencarian Case-Insensitive & Penguncian Parameter Rute:** Memusatkan pencarian teks case-insensitive dan wildcard-escaped (`LOWER(col) LIKE ? ESCAPE '!'`) pada `App\Helpers\CaseInsensitiveSearch` serta mengonsolidasikan `ProjectService`, `TaskService`, dan `AdminUserService` tanpa duplikasi. Mengunci parameter numerik `{project}`, `{task}`, dan `{comment}` dengan `->whereNumber(...)` pada `routes/api.php` guna mengembalikan HTTP `404` alih-alih `SQLSTATE[22P02]` HTTP `500` di PostgreSQL.
- **Pemindahan Kredensial Seeder ke Lingkungan Konfigurasi:** Menambahkan `config/seeder.php`, menyingkirkan kata sandi literal pada `UserSeeder` dan `UserFactory`, menambahkan variabel `SEED_*` dengan kata sandi kosong pada `.env.example`, serta menambahkan generator kata sandi acak berbasis CSPRNG yang memenuhi `Password::min(8)->letters()->numbers()->symbols()` dan hanya ditampilkan di keluaran terminal Artisan saat variabel env kata sandi kosong.
- **Hardening Docker & Perluasan CI Multi-Engine:** Menyusun `.dockerignore`, memperbarui `docker/php/Dockerfile` menjadi multi-stage non-root (`appuser`, tag `php:8.3-fpm-bookworm` dan `composer:2.8`, ekstensi `pdo_mysql`, `pdo_pgsql`, `pdo_sqlite`, `redis`, healthcheck FastCGI), memperbarui `docker-compose.yml` (`mysql:8.0` default, `postgres:16-alpine` opsional via `--profile pgsql`, port loopback terkonfigurasi, `healthcheck`), menambahkan blok contoh `pgsql` pada `.env.example`, serta menambahkan job paralel `tests-mysql` dan `tests-pgsql` pada `.github/workflows/laravel-ci.yml`.
- **Pengujian & Penyelarasan Dokumentasi:** Menambahkan `tests/Unit/CaseInsensitiveSearchTest.php`, `tests/Feature/UserSeederTest.php`, serta skenario pencarian wildcard-escaped dan parameter non-numerik pada `ProjectTest` dan `TaskTest`; menyelaraskan `README.md`, `PRD.md`, `docs/database/ERD.md`, `docs/KNOWN_ISSUES.md`, dan `.agents/AGENTS.md`, serta menghapus indeks tautan dokumentasi internal dari `README.md`.
- **Verifikasi Lintas Engine & Catatan Audit:** Lulus `composer validate --no-check-publish`, `composer lint`, `composer analyse` (62 berkas, 0 galat), `sh -n .githooks/*`, validasi Compose dan build/healthcheck Docker (`UID=1000`, `php-fpm -t`), siklus penuh `migrate:fresh --seed`, `migrate:reset`, `migrate`, serta 103 pengujian PHPUnit (690 assertions) di atas SQLite, MySQL 8.0, dan PostgreSQL 16. Pemeriksaan `composer audit` melaporkan 33 advisory pada `laravel/framework` `v12.76.0` akibat pencocokan operator `|` pada rentang versi Packagist (`PKSA-8qx3-n5y5-vvnd` dan `PKSA-4hy6-m98j-dz9f` yang turut memblokir `v13.46.0` saat simulasi) serta `PKSA-t3j2-z489-s8s7` (`<13.46.0`); verifikasi kode mengonfirmasi `app/` tidak memanggil `whereRelation`, `wherePivot`, `whereNot`, maupun `enforceSameOrigin`.

### Peningkatan Dependensi Composer, Versioning URI `/api/v1`, dan Standardisasi Git Hooks

- **Resolusi Kerentanan Dependensi:** Memperbarui seluruh paket pada `composer.lock` beserta dependensi transitifnya sehingga seluruh 82 advisory pada 13 paket runtime terselesaikan (`composer audit` melaporkan 0 advisory) dengan tetap kompatibel pada PHP 8.3.
- **Versioning URI `/api/v1` & OpenAPI Scramble:** Menetapkan `apiPrefix: 'api/v1'` pada `bootstrap/app.php` sambil mempertahankan penangkapan galat `$request->is('api/*')`, menambahkan `config/scramble.php` (`api_path: 'api/v1'`, `info.version: env('API_VERSION', '1.0.0')`), menyelaraskan `GOOGLE_REDIRECT_URI` dan `GITHUB_REDIRECT_URI` pada `.env.example` serta `.env.docker`, memperluas pengujian dengan `tests/Feature/ApiVersioningTest.php` untuk penolakan HTTP `404` pada rute tanpa versi dan verifikasi rute `/api/v1/*`, serta menyelaraskan jalur pada `AdminUserManagementTest`, `ProfilePasswordTest`, `SocialAuthControllerTest`, dan `tests/api/*.http`.
- **Standardisasi Git Hooks Lintas Platform:** Menambahkan `.githooks/pre-commit` untuk memeriksa gaya kode PHP yang di-stage memakai `vendor/bin/pint --test` secara *fail-closed*, menyelaraskan `.githooks/post-merge`, `.githooks/post-rewrite`, dan `.githooks/sync-local.sh` ke POSIX `sh` dengan resolusi `git rev-parse --show-toplevel` serta pemeriksaan `command -v composer` dan `command -v php`, menegakkan `eol=lf` pada `.gitattributes`, serta mengunci bit eksekusi `100755` di indeks Git.
- **ADR & Penyelarasan Dokumentasi:** Menambahkan `docs/adr/adr-009-versioning-uri-api-v1.md`, menambahkan kebijakan versioning pada `docs/api/STANDARDIZATION.md`, menyelaraskan seluruh kontrak pada `docs/api/contracts/*.md` termasuk autentikasi `auth:sanctum, active` pada `notifications.md`, serta menyelaraskan `PRD.md`, `README.md`, `docs/GLOSSARY.md`, `docs/linkedin-showcase.md`, dan `.agents/AGENTS.md`.
- **Verifikasi Kualitas:** Seluruh pemeriksaan lulus tanpa galat: `composer validate --no-check-publish`, `composer lint`, `composer analyse` (Larastan level 5, 0 galat), `composer test` (94 pengujian, 638 assertions), `composer audit` (0 advisory), dan `sh -n .githooks/*`.

---

## 2026-12-08

### Penyelarasan Identitas Repositori & Tata Kelola Dokumentasi

- **Identitas Paket & Dokumen:** Menyelaraskan nama paket pada `composer.json` serta sinkronisasi `content-hash` pada `composer.lock`, dan menyelaraskan rujukan nama repositori pada `docs/database/ERD.md` serta `docs/linkedin-showcase.md` menjadi `laravel-task-management`.
- **Tata Kelola Agen & ADR:** Mengganti `.agents/AGENTS.MD` menjadi `.agents/AGENTS.md` yang mewarisi aturan global `AGENTS-GLOBAL.md`, menghapus `.agents/workflows/INSTRUCTION.MD` dan `CHANGELOG.md` (beserta entri pada `.gitattributes`), serta memigrasikan delapan catatan keputusan arsitektur dari `docs/DECISION_LOG.md` ke `docs/adr/adr-001-*.md` hingga `adr-008-*.md`.
- **Penyeragaman README:** Menyelaraskan tajuk seksi dan tautan ADR pada `README.md` ke Bahasa Indonesia baku serta mengganti penanda emoji pada matriks kontrol akses.

---

## 2026-12-01

### Implementasi Modul Admin User Management & Self-Service Profile/Password

- **Skema Basis Data & Rollback SQLite/MySQL:** Menambahkan migrasi `2026_12_01_000002_add_account_management_columns_to_users_table` berisi kolom `avatar_url` (`VARCHAR(2048)`), `is_active` (`BOOLEAN NOT NULL DEFAULT true`), `has_local_password` (`BOOLEAN NOT NULL DEFAULT true`), `deactivated_at` (`TIMESTAMP(6)`), dan indeks komposit `users_active_created_id_idx` dengan urutan `dropIndex` sebelum `dropColumn` pada `down()`.
- **Admin User Management (`/api/admin/users`):** Membangun `AdminUserController`, `AdminUserService`, `UserPolicy`, `IndexUserRequest`, `ChangeUserRoleRequest`, dan `ChangeUserStatusRequest` dengan pencarian wildcard-escaped lintas SQLite/MySQL, filter `role`/`status`, paginasi, proteksi *anti self-demotion*, *anti self-deactivation*, penguncian invariant *last active admin* (`ORDER BY id ASC` + `lockForUpdate()`), serta pencabutan seluruh token `Laravel Sanctum` saat deaktivasi.
- **Self-Service Profile & Password (`/api/auth/profile`, `/api/auth/password`):** Membangun `ProfileController`, `ProfileService`, `ModifyProfileRequest`, `ChangePasswordRequest`, dan serializer tunggal `UserResource`; mendukung avatar hibrida (`avatar_url` `https://` tervalidasi dan unggah berkas `avatar` ber-UUIDv4 pada disk `public` dengan pembersihan berkas lama pasca-commit), penyetelan kata sandi awal akun murni `OAuth2` berbasis `has_local_password` *fail-closed*, pencabutan sesi perangkat lain (`whereKeyNot`), serta rate limiter `api-password` (10/menit per pengguna).
- **Integritas Lintas Domain:** Memasang middleware `EnsureUserIsActive` (`active`) pada seluruh rute `auth:sanctum`, menolak akun nonaktif pada login lokal (`403` pasca verifikasi kredensial) dan callback `OAuth2` (`403` JSON / `302 ?error=account_deactivated`), menyeragamkan aturan kata sandi ketat (huruf, angka, simbol) pada `RegisterRequest` dan `ChangePasswordRequest`, serta menolak penugasan tugas baru ke `User` nonaktif pada `StoreTaskRequest`, `UpdateTaskRequest`, dan `TaskAssignedNotification::shouldSend()`.
- **Pengujian & Dokumentasi:** Menambahkan `AdminUserManagementTest` dan `ProfilePasswordTest`, memperluas `AuthTest` dan `AuthServiceOAuthTest` (92 lulus, 600 assertions, Larastan level 5 0 galat, Pint passed), serta menyelaraskan `ERD.md`, `contracts/users.md`, `contracts/auth.md`, `contracts/oauth.md`, `contracts/tasks.md`, `STANDARDIZATION.md`, `PRD.md`, `README.md`, `GLOSSARY.md`, dan ADR-008 pada `docs/DECISION_LOG.md`.

### Implementasi Worker Antrean Multi-Kanal & REST API Notifikasi

- **Skema Basis Data In-App:** Menambahkan migrasi `2026_12_01_000001_create_notifications_table` bertipe `CHAR(36)` UUID, `TIMESTAMP(6)`, dan dua indeks B-Tree komposit (`notifications_notifiable_created_id_idx` serta `notifications_notifiable_read_created_id_idx`).
- **Isolasi Antrean Multi-Kanal (`notifications`):** Membangun `TaskAssignedNotification` (`ShouldQueue`, `afterCommit`, retry 3 kali dengan backoff `[10, 60, 300]` detik), `TaskAssignedMail`, dan view `resources/views/emails/task-assigned*.blade.php` dengan auto-escaping Blade penuh.
- **Kesenjangan Event & Ketahanan Koneksi:** Memperluas `TaskAssigned` (`assigneeId`, `assignedById`), memicu notifikasi pada `TaskService::create` dan delegasi ulang `TaskService::update` tanpa penugasan mandiri, menambahkan fallback otomatis `redis` ke `database` di `AppServiceProvider`, serta logging kegagalan terstruktur ke saluran harian `notifications` via `LogFailedNotification`.
- **REST API `/api/notifications`:** Menyediakan `NotificationController`, `NotificationService`, `NotificationResource`, `IndexNotificationRequest`, dan `ApiResponse::cursorPaginated` dengan keyset cursor pagination, seleksi kolom eksplisit, serta validasi kepemilikan anti-IDOR.
- **Orkestrator Paralel `composer dev`:** Menambahkan `DevServeCommand` (`app:dev`) berbasis `symfony/process` dengan penangkapan sinyal `SIGINT`/`SIGTERM` tanpa Node.js.
- **Pengujian & Dokumentasi:** Menambahkan `TaskAssignedNotificationTest`, `NotificationApiTest`, dan `DevServeCommandTest`, kontrak `docs/api/contracts/notifications.md`, pembaruan `docs/api/STANDARDIZATION.md`, `docs/database/ERD.md`, `README.md`, serta ADR-007 pada `docs/DECISION_LOG.md`, dengan pengarsipan log November 2026 ke `docs/dev-logs/DEV_LOG-2026-11.md`.
