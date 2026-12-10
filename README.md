# Task Management API

![Task Management API](.github/assets/og-image.png)

Sistem manajemen tugas (Task Management) berbasis RESTful API yang dibangun dengan fokus pada isolasi data (**Data Isolation**), kontrol akses granular (**RBAC & ABAC**), idempotensi transaksi jaringan, dan konkurensi data menggunakan **Domain Service Layer**.

---

## Tumpukan Teknologi

- **Framework**: Laravel 12
- **Database**: SQLite (Lokal & Testing), MySQL 8.0, dan PostgreSQL 16 (Multi-Engine)
- **Authentication**: Laravel Sanctum & Laravel Socialite (OAuth2)
- **Authorization**: Spatie Laravel Permission & Laravel Policy
- **Architecture**: Domain Service Layer & Eloquent ORM
- Dev Tools:
  - Laravel Pint: Standar formatting kode dan strict typing PHP.
  - Larastan (PHPStan): Static analysis level 5.
  - Scramble: OpenAPI 3.1 documentation generator (`/docs/api`, prefiks `/api/v1`).

---

## Instalasi dan Konfigurasi

- Kloning dan Dependensi

```bash
git clone https://github.com/rizkikosasih/laravel-task-management.git nama-folder

cd nama-folder

composer run setup:local
```

- Konfigurasi Lingkungan dan Kunci Aplikasi

```bash
cp .env.example .env

php artisan key:generate
```

- Basis Data dan Seeder

```bash
php artisan migrate --seed
```

Konfigurasi akun seeder (`SEED_ADMIN_NAME`, `SEED_ADMIN_EMAIL`, `SEED_ADMIN_PASSWORD`, `SEED_SECONDARY_ADMIN_NAME`, `SEED_SECONDARY_ADMIN_EMAIL`, `SEED_DEFAULT_PASSWORD`) dibaca melalui `config/seeder.php`. Apabila `SEED_ADMIN_PASSWORD` atau `SEED_DEFAULT_PASSWORD` dikosongkan pada `.env`, `UserSeeder` membangkitkan kata sandi acak yang memenuhi kebijakan kompleksitas (minimal 8 karakter berisi huruf, angka, dan simbol) lalu menampilkannya di keluaran terminal Artisan tanpa mencatat ke berkas log.

- Menjalankan Layanan Docker (MySQL 8.0 Default atau Profil PostgreSQL 16)

```bash
docker compose up -d
```

```bash
docker compose --profile pgsql up -d app web pgsql
```

Seluruh port kontainer terikat pada loopback `127.0.0.1` dan dapat disesuaikan lewat variabel lingkungan (`APP_PORT`, `DB_FORWARD_PORT`, `PGSQL_FORWARD_PORT`).

- Helper IDE (Opsional)

```bash
php artisan ide-helper:generate
php artisan ide-helper:meta
```

- Aktivasi Git Hooks Lintas Platform (otomatis dijalankan oleh `setup` dan `setup:local`)

```bash
composer setup:hooks
```

Mengaktifkan hook di `.githooks/` (`pre-commit` menjalankan pemeriksaan format Laravel Pint atas berkas PHP yang di-stage, sedangkan `post-merge` dan `post-rewrite` memicu sinkronisasi lokal melalui `.githooks/sync-local.sh`).

- Menjalankan Aplikasi

```bash
composer dev
```

Atau jalankan server HTTP API dan worker antrean secara terpisah:

```bash
php artisan serve --port=8101
php artisan queue:listen --queue=notifications,default --tries=3 --backoff=10,60,300
```

- Menjalankan Pengujian Otomatis

```bash
php artisan test
```

---

## Fitur Utama

### 1. Autentikasi, Profil, dan Kata Sandi

Endpoint:

```
POST /api/v1/auth/register
POST /api/v1/auth/login
POST /api/v1/auth/logout
GET /api/v1/auth/me
PUT /api/v1/auth/profile
PUT /api/v1/auth/password
```

Fungsi:

- registrasi user dengan kebijakan kata sandi ketat (huruf, angka, simbol)
- login menghasilkan **API token** dan menolak akun nonaktif (`403`)
- logout mencabut token sesi aktif
- melihat dan memodifikasi profil user (`name`, `avatar_url` eksternal `https://` atau unggah berkas `avatar`)
- mengganti kata sandi lokal atau menyetel kata sandi awal bagi akun murni `OAuth2` sekaligus mencabut sesi perangkat lain

### 1.1 Manajemen Pengguna Admin

Endpoint (khusus peran `admin`):

```
GET /api/v1/admin/users
PATCH /api/v1/admin/users/{user}/role
PATCH /api/v1/admin/users/{user}/status
```

Fungsi:

- melihat daftar pengguna berpaginasi dengan pencarian (`name`/`email`) serta filter `role` dan `status`
- mengubah peran `admin`/`member` dengan proteksi anti *self-demotion* dan *last active admin*
- mendeaktivasi atau mereaktivasi akun secara non-destruktif beserta pencabutan seluruh token `Laravel Sanctum` saat deaktivasi

---

### 2. Sistem RBAC

Role:

```
admin
member
```

Daftar Permission:

```
view project
create project
update project
delete project
view task
create task
update task detail
update task status
delete task
view comment
create comment
delete comment
manage users
```

---

#### Matriks Otorisasi dan Kontrol Akses (RBAC dan ABAC)

Sistem ini menerapkan kombinasi **Role-Based Access Control (RBAC)** untuk izin fitur secara global dan **Attribute-Based Access Control (ABAC)** untuk validasi kepemilikan data (Ownership).

| **Resource** | **Action**        | **Admin** | **Member** | **Penjelasan Logic**                                                       |
| ------------ | ----------------- | --------- | ---------- | -------------------------------------------------------------------------- |
| **Project**  | **Create**        | Diizinkan | Ditolak    | Semua Admin bisa buat Project.                                             |
|              | **View Detail**   | Diizinkan | Diizinkan  | Admin bebas lihat. Member harus terlibat (punya task) di Project tersebut. |
|              | **Update/Delete** | Diizinkan\* | Ditolak  | \*Hanya Admin pembuat Project (**Owner**).                                 |
| **Task**     | **View List**     | Diizinkan | Diizinkan  | Admin bebas lihat semua. Member hanya lihat task yang di-assign ke dia.    |
|              | **View Detail**   | Diizinkan | Diizinkan  | Admin bebas lihat semua. Member hanya bisa lihat task miliknya.            |
|              | **Create**        | Diizinkan\* | Ditolak  | \*Hanya Admin pembuat Project (**Owner**).                                 |
|              | **Update Detail** | Diizinkan\* | Ditolak  | \*Hanya Admin pembuat Project (**Owner**).                                 |
|              | **Update Status** | Diizinkan\* | Diizinkan | \*Admin Owner ATAU Member yang di-assign ke task tersebut.                |
|              | **Delete**        | Diizinkan\* | Ditolak  | \*Hanya Admin pembuat Project (**Owner**).                                 |
| **Comment**  | **View List**     | Diizinkan | Diizinkan  | Terbuka bagi siapa saja yang punya akses ke Task tersebut.                 |
|              | **Create**        | Diizinkan | Diizinkan  | Admin/Member yang terlibat di Task boleh kasih komentar.                   |
|              | **Delete**        | Diizinkan\* | Diizinkan\* | \*Hanya pemilik komentar (**Owner**) yang boleh hapus komennya.         |

---

### 3. Manajemen Proyek

Endpoint:

```
GET /api/v1/projects
POST /api/v1/projects
GET /api/v1/projects/{project}
PUT /api/v1/projects/{project}
DELETE /api/v1/projects/{project}
```

Field project:

```
id
name
description
created_by
created_at
updated_at
deleted_at
```

---

### 4. Manajemen Tugas

Endpoint:

```
GET /api/v1/tasks
POST /api/v1/tasks
GET /api/v1/tasks/{task}
PUT /api/v1/tasks/{task}
DELETE /api/v1/tasks/{task}
PATCH /api/v1/tasks/{task}/status
```

Field task:

```
id
project_id
title
description
status
assigned_to
due_date
created_at
updated_at
deleted_at
```

Status task:

```
todo
in_progress
done
```

---

### 5. Sistem Komentar

Endpoint:

```
GET /api/v1/tasks/{task}/comments
POST /api/v1/tasks/{task}/comments
DELETE /api/v1/comments/{comment}
```

Field:

```
id
task_id
user_id
message
created_at
updated_at
deleted_at
```

---

### 6. Paginasi dan Penyaringan

Contoh:

```
GET /api/v1/projects?page=1&per_page=10&search=qwerty
GET /api/v1/tasks?status=todo&project_id=1&assigned_to=1&search=test&page=1&per_page=10
```

---

### 7. Karakteristik Teknis

- **Domain Service Pattern**: Memusatkan logika bisnis pada kelas service konkret yang berinteraksi langsung dengan model Eloquent tanpa lapisan abstraksi berlebih.
- **Policy-Driven Authorization**: Menggunakan Laravel Policy secara menyeluruh untuk menangani otorisasi granular (RBAC dan ABAC).
- **Idempotency & Concurrency**: Proteksi duplikasi mutasi melalui Idempotency Key Middleware dan pencegahan race condition status tugas melalui Pessimistic Locking.
- **Conventional Commits**: Menggunakan standar pesan commit terstruktur untuk riwayat pengembangan profesional.

---

## Struktur Folder

```
app/
 ├── Console/
 │    └── Commands/
 │          └── DevServeCommand.php
 ├── Enums/
 │    └── TaskStatus.php
 ├── Events/
 │    └── TaskAssigned.php
 ├── Exceptions/
 │    ├── ApiExceptionTransformer.php
 │    └── BusinessException.php
 ├── Helpers/
 │    ├── ApiResponse.php
 │    └── CaseInsensitiveSearch.php
 ├── Http/
 │    ├── Controllers/
 │    │     ├── AdminUserController.php
 │    │     ├── AuthController.php
 │    │     ├── CommentController.php
 │    │     ├── Controller.php
 │    │     ├── NotificationController.php
 │    │     ├── ProfileController.php
 │    │     ├── ProjectController.php
 │    │     ├── SocialAuthController.php
 │    │     └── TaskController.php
 │    ├── Middleware/
 │    │     ├── EnsureUserIsActive.php
 │    │     └── IdempotencyMiddleware.php
 │    ├── Requests/
 │    └── Resources/
 ├── Listeners/
 │    ├── LogFailedNotification.php
 │    └── SendTaskAssignedNotification.php
 ├── Mail/
 │    └── TaskAssignedMail.php
 ├── Models/
 │    ├── Comment.php
 │    ├── OAuthProvider.php
 │    ├── Project.php
 │    ├── Task.php
 │    └── User.php
 ├── Notifications/
 │    └── TaskAssignedNotification.php
 ├── Policies/
 │    ├── CommentPolicy.php
 │    ├── ProjectPolicy.php
 │    ├── TaskPolicy.php
 │    └── UserPolicy.php
 ├── Providers/
 │    └── AppServiceProvider.php
 └── Services/
      ├── AdminUserService.php
      ├── AuthService.php
      ├── CommentService.php
      ├── NotificationService.php
      ├── OAuthService.php
      ├── OAuthTokenValidatorService.php
      ├── ProfileService.php
      ├── ProjectService.php
      └── TaskService.php

tests/
 ├── Feature/
 ├── Unit/
 └── api/
       ├── auth.http
       ├── comment.http
       ├── project.http
       └── task.http
```
