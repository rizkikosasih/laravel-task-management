# LinkedIn Showcase - Task Management API

Dokumen ini berisi materi siap pakai untuk publikasi portofolio atau postingan LinkedIn Showcase untuk proyek Task Management API.

---

## Metadata Portofolio LinkedIn

- **Judul Proyek**: Task Management API — RESTful API dengan RBAC & ABAC (Laravel 12)
- **Kategori Proyek**: Backend Development / API Design
- **URL Repositori**: `https://github.com/rizkikosasih/laravel-task-management`
- **Keahlian Terkait (Skills)**:
  - Laravel Framework (v12)
  - RESTful API Design
  - Laravel Sanctum (Token-Based Authentication)
  - Role-Based Access Control (Spatie Laravel Permission)
  - Attribute-Based Access Control (Laravel Policy)
  - Domain Service Layer (`app/Services/`)
  - MySQL Database Design
  - Automated Testing (Feature & Unit Test)

---

## LinkedIn Post Copy (Siap Bagikan)

```markdown
[PROJECT SHOWCASE] Task Management API: RESTful API dengan RBAC & ABAC

Menyelesaikan proyek Task Management API menggunakan Laravel 12, dibangun dengan fokus pada Data Isolation, kontrol akses granular, dan Domain Service Layer pada `/api/v1`.

Fitur utama:
1. Authentication (Sanctum & OAuth2): Register, login menghasilkan API token, logout dengan pencabutan token, modifikasi profil, penyetelan kata sandi, serta penautan OAuth2 Google/GitHub.
2. Kombinasi RBAC & ABAC: Role Admin/Member menentukan izin fitur secara global (RBAC), sementara validasi kepemilikan data (ABAC) menentukan akses granular per resource — contoh: Member hanya dapat mengubah status task yang ditugaskan ke dirinya, hanya Admin pembuat project (Owner) yang dapat membuat, mengubah, atau menghapus task pada project tersebut.
3. Project & Task Management: Pengelolaan penuh untuk Project dan Task dengan transisi status (`todo`, `in_progress`, `done`) berproteksi Pessimistic Locking dan `X-Idempotency-Key`.
4. Comment System & Notifications: Thread komentar task dengan validasi pemilik komentar serta worker antrean notifikasi asinkron Redis/Database.
5. Pagination & Filtering: Query parameter untuk search, filter berdasarkan status/project/assigned_to, cursor pagination notifikasi, dan offset pagination pada endpoint daftar.
6. Domain Service Layer: Logika bisnis dipusatkan pada kelas service konkret di `app/Services/` tanpa antarmuka repositori 1:1 berlebih.
7. Policy-Driven Authorization: Seluruh otorisasi granular ditangani melalui Laravel Policy (`app/Policies/`), bukan pengecekan role manual di controller.

Stack Teknologi: Laravel 12, PHP 8.3, SQLite/MySQL, Laravel Sanctum, Laravel Socialite, Spatie Laravel Permission, Scramble OpenAPI (`/docs/api`), Laravel Pint, Larastan Level 5.

Lihat Repositori & Dokumentasi Lengkap:
https://github.com/rizkikosasih/laravel-task-management

#Laravel #API #BackendDevelopment #RBAC #SoftwareArchitecture #PHP
```

---

## Gambar/Media Pendukung yang Disarankan

1. Diagram matrix otorisasi RBAC & ABAC (tabel Resource/Action/Admin/Member dari README).
2. Screenshot response API (Postman/Insomnia) untuk endpoint task dengan filter dan pagination aktif.
3. Cuplikan struktur folder `app/Services/` dan `app/Policies/` sebagai bukti penerapan Domain Service Layer dan Policy-Driven Authorization.

---

## Tips Pengunggahan

1. Proyek ini murni backend/API tanpa antarmuka visual — gunakan dokumentasi endpoint (Postman collection atau file `.http` pada folder `tests/api/`) sebagai pengganti demo visual, bukan URL live deployment.
2. Cantumkan matrix otorisasi RBAC & ABAC pada media pendukung post — ini pembeda teknis utama proyek ini dibanding showcase Laravel lain (CRM WhatsApp Integration).
3. Posisikan di bagian Accomplishments > Projects pada profil LinkedIn, kaitkan dengan pengalaman kerja backend yang relevan.
