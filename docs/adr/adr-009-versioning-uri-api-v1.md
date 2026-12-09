# ADR-009: Versioning URI API Eksplisit `/api/v1` dan Penyelarasan Konfigurasi OpenAPI

- **Tanggal**: 2026-12-10
- **Status**: Diterima

## Konteks

Seluruh endpoint RESTful API sebelumnya terekspos langsung pada prefiks bawaan `/api/*` melalui konfigurasi routing standar Laravel 12 tanpa segmen versi mayor eksplisit. Di sisi dokumentasi skema, paket `dedoc/scramble` masih memakai konfigurasi bawaan vendor (`api_path: 'api'`, `info.version: '0.0.1'`) tanpa berkas `config/scramble.php` di repositori. Tanpa pemisahan versi mayor di tingkat URI sejak awal integrasi klien SPA dan pihak ketiga, perubahan kontrak di versi mendatang tidak dapat diisolasi secara berdampingan.

## Alternatif

1. **Versioning Berbasis Header HTTP (`Accept` / `X-API-Version`):** Menyulitkan keterbacaan URL callback `OAuth2`, inspeksi langsung pada log perutean serta proxy, dan pemisahan dokumen OpenAPI per versi mayor.
2. **Prefiks URI Eksplisit `/api/v1` melalui `apiPrefix` Laravel dan `config/scramble.php`:** Mengonfigurasi `apiPrefix: 'api/v1'` pada `bootstrap/app.php`, mempertahankan penangkapan galat `$request->is('api/*')` pada `withExceptions` agar permintaan tanpa versi tetap mengembalikan amplop JSON `404 Not Found`, serta memublikasikan `config/scramble.php` dengan `api_path: 'api/v1'` dan `info.version: env('API_VERSION', '1.0.0')`.

## Keputusan

Mengadopsi alternatif kedua. Seluruh rute pada `routes/api.php` disajikan secara eksklusif di bawah prefiks `/api/v1`, sedangkan permintaan langsung ke rute `/api/*` tanpa versi menghasilkan HTTP `404 Not Found` dalam format `ApiResponse`. URL callback `OAuth2` (`GOOGLE_REDIRECT_URI` dan `GITHUB_REDIRECT_URI`) pada templat lingkungan diselaraskan ke `/api/v1/oauth/{provider}/callback`, dan spesifikasi OpenAPI Scramble dihasilkan dari prefiks `api/v1` dengan versi `1.0.0`.

## Konsekuensi

- Positif: Kontrak versi mayor API terkunci secara eksplisit di jalur URI, helper penamaan rute Laravel (`route()`) serta dokumentasi OpenAPI Scramble sinkron otomatis ke `/api/v1`, dan seluruh permintaan tanpa versi tertolak dengan respons JSON terstandardisasi.
- Batasan: Seluruh klien SPA, koleksi pengujian `.http`, serta konfigurasi Redirect URI pada konsol penyedia `OAuth2` (Google dan GitHub) wajib memakai jalur `/api/v1/...`; rute `/api/*` tanpa versi tidak lagi melayani permintaan.

## Status Implementasi

Tuntas diterapkan pada `bootstrap/app.php`, `config/scramble.php`, `.env.example`, rangkaian `ApiVersioningTest`, `AdminUserManagementTest`, `ProfilePasswordTest`, dan `SocialAuthControllerTest`, serta diselaraskan pada `docs/api/STANDARDIZATION.md` dan `docs/api/contracts/*.md`.
