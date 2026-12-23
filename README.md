# FlipPlay — Platform Katalog Anime & Manga (Laravel 12 + JWT + Frontend Integration)

**FlipPlay** adalah aplikasi web & REST API untuk platform katalog dan koleksi media (Anime & Manga) yang dikembangkan secara bertahap dari **Modul 3 (PHP OOP)**, **Modul 4 (REST API & Eloquent)**, **Modul 5 (JWT Auth, Middleware, RBAC, Creator Studio & File Upload)**, hingga **Modul 6 (Integrasi Frontend, Dokumentasi & Deployment)**.

Repository GitHub: [https://github.com/Fawwaz-Ainun-Hisyam19-dot/Flip-play_Demo_web](https://github.com/Fawwaz-Ainun-Hisyam19-dot/Flip-play_Demo_web)

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 8.2+, Laravel 12, Eloquent ORM, SQLite / MySQL
- **Autentikasi & Otorisasi**: `php-open-source-saver/jwt-auth` (JWT Bearer Token), Middleware `auth:api` & `role` (RBAC)
- **File Storage**: Laravel Filesystem Disk `public` + Symlink (`php artisan storage:link`)
- **Frontend**: Laravel Blade, Tailwind CSS, Vanilla JavaScript (`apiFetch` terpusat + `FormData`)
- **Testing & Dokumentasi**: PHPUnit Feature Tests & Postman Collection

---

## 🚀 Cara Instalasi & Menjalankan Project

### 1. Clone & Install Dependencies
```bash
git clone https://github.com/Fawwaz-Ainun-Hisyam19-dot/Flip-play_Demo_web.git
cd Flip-play_Demo_web
composer install
```

### 2. Konfigurasi Environment
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```
Pastikan konfigurasi base URL dan database di `.env` sudah sesuai (untuk SQLite cukup pastikan file `database/database.sqlite` tersedia, atau sesuaikan ke MySQL jika menggunakan Laragon/XAMPP):
```env
APP_URL=http://127.0.0.1:8000
VITE_API_BASE_URL="http://127.0.0.1:8000/api"
```

### 3. Migrasi Database, Seeder & Storage Link
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

### 4. Menjalankan Backend & Frontend
Jalankan server Laravel (melayani API Backend sekaligus tampilan Frontend terintegrasi):
```bash
php artisan serve
```
Jika di Windows menggunakan PHP 8.2 dari Laragon:
```powershell
C:\laragon\bin\php\php-8.2.34-nts-Win32-vs16-x64\php.exe artisan serve
```
Buka browser di: **`http://127.0.0.1:8000`**

---

## 🔑 Akun Demo (Hasil Seeder)

| Role | Email | Password | Hak Akses |
|---|---|---|---|
| **`user`** | `vip_user@flipplay.id` | `password123` | Melihat katalog, menyimpan/menghapus koleksi pribadi (ditolak 403 di Creator Studio) |
| **`user`** | `otaku_reader@flipplay.id` | `password123` | Akun pengguna biasa kedua |
| **`creator`** | `creator@flipplay.id` | `password123` | Akses penuh **Creator Studio** (CRUD konten & upload cover/thumbnail) |

---

## 📂 Struktur Folder Penting

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php           # Register, Login, Me, Logout (JWT)
│   │   │   ├── CreatorStudioController.php  # CRUD & File Upload Creator Studio
│   │   │   ├── MediaController.php          # Katalog Publik & Pencarian Media
│   │   │   └── UserCollectionController.php # Attach/Detach Koleksi Pribadi
│   │   ├── Middleware/
│   │   │   └── CheckRole.php                # Middleware RBAC ('role:creator')
│   │   ├── Requests/                        # Form Request Validation (422)
│   │   └── Resources/                       # API Resource & thumbnail_url
│   └── Models/                              # User (JWTSubject) & Media
├── config/
│   ├── auth.php                             # Guard 'api' driver 'jwt'
│   ├── cors.php                             # Konfigurasi CORS API
│   └── jwt.php                              # Konfigurasi JWT Auth
├── database/
│   ├── migrations/                          # Tabel users, media, media_user, role, thumbnail
│   └── seeders/                             # MediaSeeder & UserSeeder (user & creator)
├── public/
│   └── js/api.js                            # Konfigurasi terpusat API_BASE_URL & apiFetch()
├── resources/views/
│   ├── layouts/app.blade.php                # Layout utama, Navbar dinamis per role & toast
│   ├── home.blade.php                       # Halaman Katalog Publik & Filter
│   ├── auth/login.blade.php                 # Halaman Login JWT
│   ├── auth/register.blade.php              # Halaman Register (role default user)
│   ├── collections.blade.php                # Halaman Koleksi Saya (Protected)
│   └── creator-studio.blade.php             # Halaman Creator Studio (RBAC + FormData Upload)
├── routes/
│   ├── api.php                              # Public, Protected (auth:api), & RBAC Routes
│   └── web.php                              # Routing halaman Frontend
├── tests/Feature/                           # Pengujian otomatis PHPUnit (Modul 4, 5, 6)
├── .env.example                             # Template environment variable
└── FlipPlay_API_Modul_5.postman_collection.json # Koleksi Postman pengujian API
```

---

## 📡 Dokumentasi Endpoint API

Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| `POST` | `/api/auth/register` | Public | - | Registrasi pengguna baru (role otomatis `user`) |
| `POST` | `/api/auth/login` | Public | - | Login dan mendapatkan JWT `access_token` |
| `GET` | `/api/auth/me` | Bearer JWT | `user`, `creator` | Mengambil profil pengguna yang sedang login |
| `POST` | `/api/auth/logout` | Bearer JWT | `user`, `creator` | Menonaktifkan (blacklist) token JWT saat ini |
| `GET` | `/api/media` | Public | - | Menampilkan daftar katalog media (support `?title=`, `?type=`, `?page=`) |
| `GET` | `/api/media/{id}` | Public | - | Menampilkan detail satu media beserta pengoleksinya |
| `GET` | `/api/users/{id}/collections` | Bearer JWT | `user`, `creator` | Menampilkan daftar koleksi media milik pengguna |
| `POST` | `/api/users/{id}/collections` | Bearer JWT | `user`, `creator` | Menambahkan media ke koleksi pengguna (Attach, cegah duplikat 409) |
| `DELETE` | `/api/users/{id}/collections/{media_id}` | Bearer JWT | `user`, `creator` | Menghapus media dari koleksi pengguna (Detach) |
| `GET` | `/api/creator/media` | Bearer JWT | `creator` | Menampilkan daftar konten pada Creator Studio |
| `POST` | `/api/creator/media` | Bearer JWT | `creator` | Menambah konten baru + upload `thumbnail` (`multipart/form-data`) |
| `GET` | `/api/creator/media/{id}` | Bearer JWT | `creator` | Detail konten di Creator Studio |
| `PATCH` | `/api/creator/media/{id}` | Bearer JWT | `creator` | Memperbarui konten + opsional ganti `thumbnail` (support `_method=PATCH`) |
| `POST` | `/api/creator/media/{id}/thumbnail` | Bearer JWT | `creator` | Mengunggah / memperbarui file thumbnail konten |
| `DELETE` | `/api/creator/media/{id}` | Bearer JWT | `creator` | Menghapus konten beserta file thumbnail-nya dari storage |

---

## 🧪 Pengujian

### 1. Automated Testing (PHPUnit)
```bash
php artisan test
```

### 2. Pengujian Manual via Postman
Import file **[FlipPlay_API_Modul_5.postman_collection.json](FlipPlay_API_Modul_5.postman_collection.json)** ke aplikasi Postman untuk menguji seluruh skenario *Happy Path* dan *Failure Path* (`200`, `201`, `401`, `403`, `409`, `422`).
