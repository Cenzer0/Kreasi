# 🧳 Kreasi Tour & Travel

**Platform pemesanan paket wisata online** dengan sistem checkout, pembayaran manual (transfer bank), panel admin (Filament PHP), dan dashboard pengguna.

---

## 📋 Daftar Isi

- [Tech Stack](#-tech-stack)
- [Fitur Utama](#-fitur-utama)
- [Arsitektur Sistem](#-arsitektur-sistem)
- [Instalasi & Setup](#-instalasi--setup)
- [Konfigurasi Environment](#-konfigurasi-environment)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Struktur Database](#-struktur-database)
- [Alur Checkout](#-alur-checkout)
- [Panel Admin](#-panel-admin)
- [API Endpoints](#-api-endpoints)
- [Struktur Folder](#-struktur-folder)

---

## 🛠 Tech Stack

| Teknologi | Versi | Keterangan |
|-----------|-------|------------|
| **Laravel** | 11.x | Backend framework |
| **Filament PHP** | 3.x | Admin panel |
| **Tailwind CSS** | 4.x | Frontend styling |
| **Alpine.js** | 3.x | Interaktivitas frontend |
| **Vite** | 7.x | Asset bundler |
| **SQLite** | - | Database (development) |

---

## ✨ Fitur Utama

### 🌐 Frontend (Publik)
- **Homepage** — Hero section, paket tour populer, CTA
- **Katalog Tour** — Daftar semua paket tour dengan filter
- **Detail Tour** — Informasi lengkap, itinerary, jadwal, foto galeri, pilihan jadwal keberangkatan
- **Destinasi** — Halaman destinasi wisata
- **Galeri** — Dokumentasi perjalanan
- **Tentang Kami** — Company profile
- **Autentikasi** — Register, Login, Forgot Password

### 🛒 Checkout & Pembayaran
- Multi-step checkout (Form → Payment → Success)
- **Data Peserta** — Nama, telepon, umur, gender, ukuran kaos (dinamis, bisa tambah/hapus)
- **Pilih Hotel** — Opsional, radio card selection
- **Add-Ons Terkategorisasi** — Dikelompokkan per kategori (Catering, Souvenir, dll.), validasi minimum order & stok
- **Kode Voucher** — AJAX real-time validation, support persentase & nominal tetap, max discount & min. transaksi
- **Ringkasan Pesanan** — Kalkulasi otomatis semua item + diskon
- **Upload Bukti Transfer** — Unggah gambar bukti pembayaran
- **Data Persistence** — Form data tersimpan di localStorage (aman dari refresh halaman)
- **Info Rekening Dinamis** — Dibaca dari pengaturan admin (tidak hardcoded)

### 👤 Dashboard User
- Riwayat pemesanan
- Detail booking lengkap
- Download E-Ticket (PDF)

### 🔧 Panel Admin (Filament)
- **Dashboard** — Stats overview (revenue, bookings, users) + chart revenue 12 bulan + pie chart status booking
- **Kelola Tour** — CRUD paket wisata
- **Jadwal Tour** — Kelola keberangkatan, kuota, status aktif
- **Itinerary** — Kelola hari per hari kegiatan tour
- **Hotel** — Kelola data penginapan
- **Add-Ons** — Kelola layanan tambahan (kategori, harga, minimum order, stok)
- **Voucher** — Kelola kode promo (tipe diskon, nilai, batas max, min. transaksi, masa berlaku)
- **Booking** — Lihat semua pemesanan, verifikasi pembayaran, update status
- **Tour Leader** — Kelola pemandu wisata
- **Dokumentasi & Galeri** — Upload foto/video perjalanan
- **Maps/Lokasi** — Kelola titik lokasi wisata
- **Dokumen Tour** — Upload dokumen terkait
- **User Management** — Kelola data pengguna
- **Pengaturan Aplikasi** — Info perusahaan, media sosial, **konfigurasi rekening bank pembayaran**

---

## 🏗 Arsitektur Sistem

```
┌──────────────────────────────────────────────────────────┐
│                    Frontend (Blade + Alpine.js)           │
│  ┌──────────┐ ┌────────┐ ┌──────────┐ ┌───────────────┐ │
│  │ Homepage │ │  Tours │ │ Checkout │ │ User Dashboard│ │
│  └──────────┘ └────────┘ └──────────┘ └───────────────┘ │
├──────────────────────────────────────────────────────────┤
│                    Laravel 11 Backend                     │
│  ┌────────────────┐  ┌──────────────┐  ┌──────────────┐ │
│  │ FrontController│  │CheckoutCtrl  │  │UserDashboard │ │
│  └────────────────┘  └──────────────┘  └──────────────┘ │
├──────────────────────────────────────────────────────────┤
│              Filament Admin Panel (v3)                    │
│  ┌───────────────────────────────────────────────────┐   │
│  │ 13 Resources │ 3 Dashboard Widgets │ Role-Based   │   │
│  └───────────────────────────────────────────────────┘   │
├──────────────────────────────────────────────────────────┤
│                    SQLite Database                        │
│  15 Models │ 19 Migrations                               │
└──────────────────────────────────────────────────────────┘
```

---

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.2+
- Composer
- Node.js 18+ & npm
- SQLite

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repo-url> kreasi-tour
cd kreasi-tour

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Buat file database SQLite
touch database/database.sqlite

# 7. Jalankan migrasi database
php artisan migrate

# 8. Link storage untuk upload file
php artisan storage:link

# 9. Build frontend assets
npm run build

# 10. (Opsional) Seed data awal
php artisan db:seed
```

---

## ⚙ Konfigurasi Environment

File `.env` — variabel penting:

```env
APP_NAME="Kreasi Tour"
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database.sqlite

# File Storage
FILESYSTEM_DISK=public
```

### Konfigurasi Cloudflare Tunnel (Opsional)

Untuk mengekspos aplikasi ke internet tanpa deploy:

```bash
# 1. Install cloudflared
brew install cloudflared

# 2. Update .env
APP_URL=https://<subdomain>.trycloudflare.com
ASSET_URL=https://<subdomain>.trycloudflare.com

# 3. Build ulang assets
npm run build

# 4. Jalankan tunnel
php artisan serve --host=0.0.0.0 --port=8000
cloudflared tunnel --url http://localhost:8000
```

> ⚠️ Setelah selesai, kembalikan `APP_URL` ke `http://localhost` dan hapus `ASSET_URL`.

---

## 🖥 Menjalankan Aplikasi

### Development (Lokal)

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (hot reload)
npm run dev
```

Akses di: `http://localhost:8000`

### Akses dari Jaringan Lokal

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Akses dari perangkat lain: `http://<IP-komputer>:8000`

### Production Build

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🗄 Struktur Database

### Entity Relationship

```mermaid
erDiagram
    users ||--o{ bookings : "membuat"
    tours ||--o{ tour_schedules : "memiliki"
    tours ||--o{ tour_itineraries : "memiliki"
    tours ||--o{ tour_documents : "memiliki"
    tour_schedules ||--o{ bookings : "dipesan"
    bookings ||--o{ booking_participants : "memiliki"
    bookings ||--o{ booking_add_ons : "memiliki"
    bookings }o--|| vouchers : "menggunakan"
    add_ons ||--o{ booking_add_ons : "dipakai"
    hotels ||--o{ bookings : "penginapan"

    users {
        int id PK
        string name
        string email
        string role
    }
    tours {
        int id PK
        string name
        string slug
        text description
        decimal price_start
        string thumbnail
    }
    tour_schedules {
        int id PK
        int tour_id FK
        date departure_date
        date return_date
        int quota
        int available_seat
        boolean is_active
    }
    bookings {
        int id PK
        string invoice_no
        int user_id FK
        int tour_schedule_id FK
        int voucher_id FK
        decimal grand_total
        string payment_status
        string proof_of_payment
        datetime payment_date
    }
    booking_participants {
        int id PK
        int booking_id FK
        string name
        string phone
        int age
        enum gender
        string shirt_size
    }
    add_ons {
        int id PK
        string name
        string category
        decimal price
        int minimum_order
        int stock
    }
    vouchers {
        int id PK
        string code
        string discount_type
        decimal discount_value
        decimal maximum_discount
        decimal minimum_transaction
        date valid_until
        boolean is_active
    }
```

### Tabel Utama

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Data pengguna (customer, admin, superadmin) |
| `tours` | Paket wisata |
| `tour_schedules` | Jadwal keberangkatan per tour |
| `tour_itineraries` | Itinerary harian |
| `bookings` | Pemesanan/transaksi |
| `booking_participants` | Data peserta per booking |
| `booking_add_ons` | Add-on yang dipilih per booking |
| `add_ons` | Layanan tambahan (catering, souvenir, dll) |
| `hotels` | Data penginapan |
| `vouchers` | Kode promo/diskon |
| `tour_leaders` | Pemandu wisata |
| `documentations` | Foto/video dokumentasi |
| `maps_locations` | Titik lokasi wisata |
| `tour_documents` | Dokumen terkait tour |
| `app_settings` | Pengaturan umum & rekening bank |

---

## 🛒 Alur Checkout

```mermaid
flowchart TD
    A[Detail Tour] -->|Pilih Jadwal| B[Halaman Checkout]
    B --> C{Isi Data Peserta}
    C --> D[Pilih Hotel - Opsional]
    D --> E[Pilih Add-Ons]
    E --> F[Masukkan Voucher - Opsional]
    F --> G[Review Ringkasan]
    G -->|Submit| H[Halaman Pembayaran]
    H --> I[Transfer ke Rekening Bank]
    I --> J[Upload Bukti Transfer]
    J --> K[Halaman Sukses]
    K --> L[Menunggu Verifikasi Admin]
    L -->|Admin Approve| M[Status: Paid ✅]
    L -->|Admin Reject| N[Status: Cancelled ❌]
    M --> O[E-Ticket Tersedia]
```

### Detail Teknis

| Step | Endpoint | Method | Controller |
|------|----------|--------|------------|
| Checkout Form | `/checkout/{schedule}` | GET | `CheckoutController@index` |
| Submit Checkout | `/checkout/{schedule}` | POST | `CheckoutController@store` |
| Validasi Voucher | `/checkout/validate-voucher` | POST | `CheckoutController@validateVoucher` |
| Halaman Bayar | `/checkout/payment/{invoice}` | GET | `CheckoutController@payment` |
| Upload Bukti | `/checkout/payment/{invoice}` | POST | `CheckoutController@paymentStore` |
| Sukses | `/checkout/success/{invoice}` | GET | `CheckoutController@success` |

### Fitur Voucher

| Tipe | Contoh | Keterangan |
|------|--------|------------|
| `percentage` | 10% | Diskon berdasarkan persentase subtotal |
| `fixed` | Rp 50.000 | Potongan harga tetap |

Validasi voucher:
- Kode harus aktif (`is_active = true`)
- Belum kadaluarsa (`valid_until >= today`)
- Subtotal memenuhi minimum transaksi
- Diskon dibatasi oleh `maximum_discount`

---

## 🔧 Panel Admin

### Akses
- URL: `http://localhost:8000/admin`
- Role: `admin` atau `superadmin`

### Hak Akses

| Fitur | Admin | Superadmin |
|-------|:-----:|:----------:|
| Dashboard & Widgets | ✅ | ✅ |
| Kelola Tour | ✅ | ✅ |
| Kelola Booking | ✅ | ✅ |
| Kelola User | ❌ | ✅ |
| App Settings | ❌ | ✅ |

### Dashboard Widgets

1. **BookingStats** — Total revenue, jumlah booking (pending/paid/cancelled), jumlah user, sparkline chart 6 bulan
2. **RevenueChart** — Line chart revenue & jumlah booking 12 bulan terakhir
3. **BookingStatusChart** — Doughnut chart distribusi status booking

### Pengaturan Pembayaran

Di menu **App Settings**, superadmin bisa mengatur:
- **Bank 1** — Nama bank, nomor rekening, atas nama
- **Bank 2** — Nama bank, nomor rekening, atas nama
- **Instruksi Pembayaran** — Teks instruksi yang tampil di halaman pembayaran

---

## 📡 API Endpoints

### Public Routes (Tanpa Auth)

| Method | URL | Deskripsi |
|--------|-----|-----------|
| GET | `/` | Homepage |
| GET | `/tours` | Katalog tour |
| GET | `/tours/{slug}` | Detail tour |
| GET | `/destinasi` | Halaman destinasi |
| GET | `/galeri` | Galeri foto |
| GET | `/tentang-kami` | Tentang kami |

### Authenticated Routes

| Method | URL | Deskripsi |
|--------|-----|-----------|
| GET | `/dashboard` | Dashboard user |
| GET | `/dashboard/booking/{invoice}` | Detail booking |
| GET | `/dashboard/booking/{invoice}/eticket` | Download E-Ticket |
| GET | `/checkout/{schedule_id}` | Form checkout |
| POST | `/checkout/{schedule_id}` | Submit checkout |
| POST | `/checkout/validate-voucher` | Validasi voucher (AJAX) |
| GET | `/checkout/payment/{invoice}` | Halaman pembayaran |
| POST | `/checkout/payment/{invoice}` | Upload bukti bayar |
| GET | `/checkout/success/{invoice}` | Halaman sukses |

---

## 📁 Struktur Folder

```
kreasi-tour/
├── app/
│   ├── Filament/
│   │   ├── Resources/          # 13 Filament CRUD resources
│   │   └── Widgets/            # Dashboard widgets (Stats, Revenue, Status)
│   ├── Http/Controllers/
│   │   ├── CheckoutController  # Checkout & payment flow
│   │   ├── FrontController     # Public pages
│   │   ├── UserDashboardController
│   │   └── Auth/               # Authentication controllers
│   ├── Models/                 # 15 Eloquent models
│   └── Providers/
│       └── Filament/           # Admin panel configuration
├── database/
│   ├── migrations/             # 19 migration files
│   └── database.sqlite         # SQLite database
├── resources/
│   ├── css/app.css             # Tailwind + custom styles
│   ├── js/app.js               # Alpine.js + app scripts
│   └── views/
│       ├── checkout/           # index, payment, success
│       ├── components/         # Layouts, navbar, footer, page-loader
│       ├── front/              # Public pages (6 views)
│       └── dashboard/          # User dashboard views
├── public/
│   ├── build/                  # Compiled Vite assets
│   ├── images/                 # Static images (logo, etc.)
│   └── storage -> storage/app/public
├── routes/
│   ├── web.php                 # All web routes
│   └── auth.php                # Auth routes (Breeze)
└── .env                        # Environment configuration
```

---

## 📝 Catatan Penting

1. **Gender di Database** — Menggunakan enum `L` (Laki-laki) dan `P` (Perempuan), bukan `male`/`female`
2. **Tanggal Schedule** — Kolom bernama `departure_date` dan `return_date` (bukan `start_date`/`end_date`)
3. **Relationship Naming** — Semua relasi menggunakan lowercase (`addons()`, `addon()`)
4. **localStorage** — Data checkout tersimpan per schedule ID, otomatis dihapus setelah submit
5. **CSRF** — Meta tag `csrf-token` ada di layout utama untuk AJAX requests
6. **Route Order** — Route statis (`validate-voucher`, `payment`, `success`) harus didefinisikan sebelum route wildcard `{schedule}`

---

## 👥 Role & Akses

| Role | Akses |
|------|-------|
| **Guest** | Homepage, katalog, detail tour, register, login |
| **User (Customer)** | Semua guest + checkout, dashboard, riwayat booking, e-ticket |
| **Admin** | Panel admin: kelola tour, booking, add-on, voucher, hotel |
| **Superadmin** | Semua admin + user management, app settings, payment config |

---

## 📄 Lisensi

Hak cipta © 2026 PT Kreasi Tour and Travel. All rights reserved.
