# AGENTS.md - Workspace Rules (laravel-task-management)

Aturan spesifik repositori `laravel-task-management` (Laravel 12, PHP 8.3+, Domain Service Layer, Sanctum, Socialite OAuth2). Seluruh standar umum rekayasa, alur Git, isolasi linter/formatter, keamanan, dan aktivasi skill (`laravel-guidelines`, `database-standards`, `api-design-standards`, `security-audit`, `architecture-decision-records`, `workspace-documentation`) diwarisi dari `AGENTS-GLOBAL.md`.

## 1. Arsitektur Domain & Kontrak API

- Logika bisnis dipusatkan pada Domain Service konkret di `app/Services/` tanpa membuat antarmuka repositori 1:1 untuk model Eloquent (`docs/adr/adr-001-injeksi-service-konkret.md`).
- Spesifikasi skema OpenAPI 3.0 dihasilkan otomatis melalui `dedoc/scramble` pada endpoint `/docs/api` dari Form Request dan API Resource.
- Kontrol akses memadukan RBAC (`spatie/laravel-permission`) dan ABAC (`app/Policies/`) serta menjaga invariant minimal satu akun `admin` aktif dengan penguncian berurutan `ORDER BY id ASC`.

## 2. Integritas Transaksi, Antrean & Deaktivasi Akun

- Endpoint mutasi sumber daya utama memakai `IdempotencyMiddleware` melalui header `X-Idempotency-Key`.
- Transisi status tugas dan mutasi peran admin kritis wajib menggunakan penguncian pesimistis `lockForUpdate()` di dalam transaksi basis data.
- Pengiriman notifikasi terisolasi per kanal melalui `TaskAssignedNotification` pada antrean `notifications` dengan fallback otomatis `redis` ke `database` pada `AppServiceProvider`.
- Penonaktifan akun menggunakan pendekatan non-destruktif (`is_active`, `deactivated_at`) dan validasi `has_local_password` bersifat fail-closed untuk perubahan kata sandi.

## 3. Strategi Basis Data, Dokumentasi & Verifikasi

- Pengembangan lokal dan pengujian otomatis PHPUnit memakai driver SQLite, sedangkan lingkungan produksi dan Docker menggunakan MySQL.
- Berkas dokumentasi aktif proyek meliputi `PRD.md`, `DEV_LOG.md`, `docs/adr/adr-xxx-<slug>.md`, `docs/KNOWN_ISSUES.md`, `docs/database/ERD.md`, `docs/api/STANDARDIZATION.md`, dan `docs/api/contracts/`.
- Validasi lokal wajib lulus sebelum penyerahan perubahan:

```bash
composer validate --no-check-publish
```

```bash
composer lint
```

```bash
composer analyse
```

```bash
composer test
```

```bash
composer audit
```
