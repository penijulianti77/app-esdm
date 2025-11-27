# 🚀 PANDUAN SETUP & IMPLEMENTASI SISTEM
## Sistem Informasi Manajemen Pendaftaran Magang - ESDM

---

## 📋 DAFTAR ISI
1. [Prasyarat](#prasyarat)
2. [Instalasi Awal](#instalasi-awal)
3. [Setup Database](#setup-database)
4. [Konfigurasi Roles & Permissions](#konfigurasi-roles--permissions)
5. [Struktur File Project](#struktur-file-project)
6. [Testing & Deployment](#testing--deployment)
7. [Troubleshooting](#troubleshooting)

---

## ✅ PRASYARAT

### Teknologi yang Diperlukan:
- PHP >= 8.2
- Laravel >= 11
- MySQL/PostgreSQL
- Composer
- Node.js & npm (untuk frontend build)
- Git (optional, untuk version control)

### Library/Packages yang Sudah Terinstall:
- Laravel Fortify (Authentication)
- Laravel Jetstream (Team Management)
- Tailwind CSS (Styling)
- Vite (Build Tool)

### Library Tambahan yang Perlu Diinstall:
```bash
# Role-based Access Control
composer require spatie/laravel-permission

# Email Queue
composer require laravel/horizon (optional, untuk production)

# PDF Generation (untuk sertifikat, laporan)
composer require barryvdh/laravel-dompdf

# File Upload & Validation
composer require laravel/tinker (sudah terinstall)

# API & Pagination
(built-in Laravel)
```

---

## 🔧 INSTALASI AWAL

### 1. Clone Repository (jika dari Git)
```bash
cd c:/Users/Lenovo\ V14/Documents/projek/sim2
git clone <repository-url> .
```

### 2. Install Dependencies
```bash
# PHP Dependencies
composer install

# JavaScript Dependencies
npm install

# Build Frontend
npm run build
```

### 3. Copy Environment File
```bash
cp .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Konfigurasi Database di `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_magang
DB_USERNAME=root
DB_PASSWORD=

# atau jika menggunakan PostgreSQL
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sim_magang
DB_USERNAME=postgres
DB_PASSWORD=
```

### 6. Konfigurasi Email (untuk notifikasi)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io (atau mailgun, sendgrid, dll)
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@esdm.go.id"
MAIL_FROM_NAME="Sistem Magang ESDM"
```

---

## 📊 SETUP DATABASE

### 1. Buat Database
```bash
# Menggunakan MySQL
mysql -u root -p
CREATE DATABASE sim_magang;
exit;
```

### 2. Run Migrations
```bash
# Jalankan semua migration (termasuk default Laravel + yang baru)
php artisan migrate

# Atau jika ingin rollback dan migrate ulang
php artisan migrate:refresh

# Seed initial data
php artisan db:seed
```

### 3. Seed Master Data
```bash
# Run seeder khusus untuk roles dan permissions
php artisan db:seed --class=RolePermissionSeeder

# Seed organisasi (eselon, pegawai) - opsional
php artisan db:seed --class=OrganisasiSeeder
```

### Urutan Execution Migrations:
1. ✅ 0001_01_01_000000_create_users_table (sudah ada)
2. ✅ 0001_01_01_000001_create_cache_table (sudah ada)
3. ✅ 0001_01_01_000002_create_jobs_table (sudah ada)
4. ✅ 2025_11_11_120613_add_two_factor_columns_to_users_table (sudah ada)
5. ✅ 2025_11_11_120827_create_personal_access_tokens_table (sudah ada)
6. **NEW:** 2025_11_13_000001_create_eselon1_table
7. **NEW:** 2025_11_13_000002_create_eselon2_table
8. **NEW:** 2025_11_13_000003_create_eselon3_table
9. **NEW:** 2025_11_13_000004_create_pegawai_table
10. **NEW:** 2025_11_13_000005_create_lowongan_table
11. **NEW:** 2025_11_13_000006_create_mahasiswa_table
12. **NEW:** 2025_11_13_000007_create_pendaftaran_table
13. **NEW:** 2025_11_13_000008_create_peserta_aktif_table
14. **NEW:** 2025_11_13_000009_create_evaluasi_peserta_table

---

## 🔐 KONFIGURASI ROLES & PERMISSIONS

### 1. Install Spatie Permission Package
```bash
composer require spatie/laravel-permission

# Publish configuration & migration
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Run permission migrations
php artisan migrate
```

### 2. Struktur Roles

| Role | Deskripsi | Akses Utama |
|------|-----------|------------|
| `admin_eselon1` | Admin Badan Geologi (Pusat) | Dashboard Pusat, Laporan Semua Unit |
| `admin_eselon2` | Admin Unit/Kepala Seksi | Approval Lowongan, Aktivasi Peserta |
| `admin_eselon3` | Admin Bidang/Bagian | Buat Lowongan, Verifikasi, Seleksi |
| `pembimbing` | Pegawai Pembimbing | Lihat Peserta, Evaluasi |
| `mahasiswa` | Calon Peserta | Apply Lowongan, Track Status |
| `pegawai` | Pegawai Umum | Dashboard Dasar |

### 3. Struktur Permissions

#### Lowongan Management
- `lowongan.view` - Lihat daftar lowongan
- `lowongan.create` - Buat lowongan baru
- `lowongan.edit` - Edit lowongan
- `lowongan.delete` - Hapus lowongan
- `lowongan.verify` - Verifikasi lowongan
- `lowongan.approve` - Approve lowongan

#### Pendaftaran Management
- `pendaftaran.view` - Lihat pendaftaran
- `pendaftaran.create` - Buat pendaftaran (mahasiswa apply)
- `pendaftaran.edit` - Edit pendaftaran
- `pendaftaran.delete` - Hapus pendaftaran
- `pendaftaran.approve` - Seleksi pendaftaran (accept/reject)

#### Peserta Aktif Management
- `peserta_aktif.view` - Lihat peserta aktif
- `peserta_aktif.activate` - Aktivasi peserta (set pembimbing & periode)
- `peserta_aktif.evaluate` - Buat evaluasi peserta
- `peserta_aktif.complete` - Selesaikan peserta

#### Lainnya
- `mahasiswa.view` - Lihat data mahasiswa
- `mahasiswa.create` - Buat data mahasiswa
- `mahasiswa.edit` - Edit data mahasiswa
- `organisasi.view` - Lihat struktur organisasi
- `organisasi.manage` - Manage organisasi
- `dashboard.view` - Lihat dashboard
- `report.view` - Lihat laporan
- `report.export` - Export laporan

### 4. Update User Model

Edit file `app/Models/User.php` dan tambahkan:

```php
<?php

namespace App\Models;

// ... existing imports

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasTeams, Notifiable, HasRoles;

    // ... existing code

    // Menentukan guard untuk permission
    protected $guard_name = 'web';

    // Helper untuk cek role
    public function isAdminEselon1(): bool
    {
        return $this->hasRole('admin_eselon1');
    }

    public function isAdminEselon2(): bool
    {
        return $this->hasRole('admin_eselon2');
    }

    public function isAdminEselon3(): bool
    {
        return $this->hasRole('admin_eselon3');
    }

    public function isPembimbing(): bool
    {
        return $this->hasRole('pembimbing');
    }

    public function isMahasiswa(): bool
    {
        return $this->hasRole('mahasiswa');
    }

    // Relasi ke Pegawai
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'user_id');
    }

    // Relasi ke Mahasiswa
    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'user_id');
    }
}
```

### 5. Jalankan Seeder
```bash
php artisan db:seed --class=RolePermissionSeeder
```

---

## 📁 STRUKTUR FILE PROJECT

```
sim2/
├── app/
│   ├── Models/
│   │   ├── Eselon1.php ✅
│   │   ├── Eselon2.php ✅
│   │   ├── Eselon3.php ✅
│   │   ├── Pegawai.php ✅
│   │   ├── Lowongan.php ✅
│   │   ├── Mahasiswa.php ✅
│   │   ├── Pendaftaran.php ✅
│   │   ├── PesertaAktif.php ✅
│   │   ├── EvaluasiPeserta.php ✅
│   │   └── User.php (perlu update)
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php (to create)
│   │   │   ├── LowonganController.php (to create)
│   │   │   ├── PendaftaranController.php (to create)
│   │   │   ├── PesertaAktifController.php (to create)
│   │   │   ├── MahasiswaController.php (to create)
│   │   │   ├── OrganisasiController.php (to create)
│   │   │   └── ReportController.php (to create)
│   │   │
│   │   ├── Middleware/
│   │   │   ├── CheckPermission.php (to create)
│   │   │   └── CheckRole.php (to create)
│   │   │
│   │   └── Requests/ (to create)
│   │       ├── StoreLowonganRequest.php
│   │       ├── StorePendaftaranRequest.php
│   │       └── ...
│   │
│   ├── Mail/ (to create)
│   │   ├── LowonganVerifiedMail.php
│   │   ├── LowonganApprovedMail.php
│   │   ├── PendaftaranAcceptedMail.php
│   │   ├── PendaftaranRejectedMail.php
│   │   ├── PesertaActivatedMail.php
│   │   └── PesertaMaganAkhirMail.php
│   │
│   ├── Events/ (to create - optional)
│   │   ├── LowonganVerified.php
│   │   ├── PendaftaranAccepted.php
│   │   └── PesertaActivated.php
│   │
│   └── Listeners/ (to create - optional)
│       ├── SendLowonganVerifiedMail.php
│       ├── SendPendaftaranAcceptedMail.php
│       └── ...
│
├── database/
│   ├── migrations/
│   │   ├── 2025_11_13_000001_create_eselon1_table.php ✅
│   │   ├── 2025_11_13_000002_create_eselon2_table.php ✅
│   │   ├── 2025_11_13_000003_create_eselon3_table.php ✅
│   │   ├── 2025_11_13_000004_create_pegawai_table.php ✅
│   │   ├── 2025_11_13_000005_create_lowongan_table.php ✅
│   │   ├── 2025_11_13_000006_create_mahasiswa_table.php ✅
│   │   ├── 2025_11_13_000007_create_pendaftaran_table.php ✅
│   │   ├── 2025_11_13_000008_create_peserta_aktif_table.php ✅
│   │   └── 2025_11_13_000009_create_evaluasi_peserta_table.php ✅
│   │
│   ├── seeders/
│   │   ├── RolePermissionSeeder.php ✅
│   │   ├── OrganisasiSeeder.php (to create)
│   │   ├── PegawaiSeeder.php (to create)
│   │   └── DatabaseSeeder.php (to update)
│   │
│   └── factories/
│       ├── MahasiswaFactory.php (to create)
│       ├── LowonganFactory.php (to create)
│       └── PendaftaranFactory.php (to create)
│
├── resources/
│   ├── views/
│   │   ├── dashboard.blade.php (update)
│   │   ├── navigation-menu.blade.php (update)
│   │   ├── layouts/
│   │   │   └── app.blade.php (update)
│   │   │
│   │   ├── lowongan/
│   │   │   ├── index.blade.php (to create)
│   │   │   ├── create.blade.php (to create)
│   │   │   ├── show.blade.php (to create)
│   │   │   └── edit.blade.php (to create)
│   │   │
│   │   ├── pendaftaran/
│   │   │   ├── index.blade.php (to create)
│   │   │   ├── create.blade.php (to create)
│   │   │   └── show.blade.php (to create)
│   │   │
│   │   ├── peserta-aktif/
│   │   │   ├── index.blade.php (to create)
│   │   │   ├── create.blade.php (to create)
│   │   │   └── show.blade.php (to create)
│   │   │
│   │   ├── mahasiswa/
│   │   │   ├── profile.blade.php (to create)
│   │   │   └── edit.blade.php (to create)
│   │   │
│   │   ├── organisasi/
│   │   │   └── struktur.blade.php (to create)
│   │   │
│   │   ├── report/
│   │   │   ├── dashboard-report.blade.php (to create)
│   │   │   ├── lowongan-report.blade.php (to create)
│   │   │   └── peserta-report.blade.php (to create)
│   │   │
│   │   └── components/
│   │       ├── status-badge.blade.php (to create)
│   │       ├── confirmation-modal.blade.php (to create)
│   │       └── data-table.blade.php (to create)
│   │
│   └── css/
│       └── app.css (sudah ada)
│
├── routes/
│   ├── web.php (to update - add new routes)
│   ├── api.php (optional, untuk REST API)
│   └── channels.php (untuk broadcast events)
│
├── tests/
│   ├── Feature/
│   │   ├── LowonganTest.php (to create)
│   │   ├── PendaftaranTest.php (to create)
│   │   ├── PesertaAktifTest.php (to create)
│   │   └── AuthenticationTest.php (sudah ada)
│   │
│   └── Unit/
│       └── ExampleTest.php (sudah ada)
│
├── config/
│   ├── app.php (sudah ada)
│   ├── auth.php (sudah ada)
│   ├── permission.php (akan di-generate oleh Spatie)
│   └── ...
│
├── .env (to configure)
├── .env.example (template)
├── DOKUMENTASI_SISTEM.md ✅
├── SETUP.md (file ini)
├── artisan
├── composer.json
├── package.json
├── vite.config.js
├── tailwind.config.js
└── phpunit.xml
```

---

## 🧪 TESTING & DEPLOYMENT

### 1. Test Migrations
```bash
# Cek apakah migrations berjalan tanpa error
php artisan migrate:status

# Output harusnya menunjukkan semua migration dengan status "Ran"
```

### 2. Test Models & Relationships
```bash
# Buka tinker console
php artisan tinker

# Test membuat eselon1
$eselon1 = App\Models\Eselon1::create([
    'nama' => 'Badan Geologi',
    'kode_badan' => 'BG-001',
    'kepala_badan' => 'Dr. Test',
    'email' => 'bg@esdm.go.id'
]);

# Test membuat eselon2
$eselon2 = App\Models\Eselon2::create([
    'nama' => 'PSDMBP',
    'eselon1_id' => $eselon1->id,
    'email' => 'psdmbp@esdm.go.id'
]);

# Test relasi
$eselon1->eselon2; // Harusnya return collection eselon2
```

### 3. Test Authentication & Authorization
```bash
# Buat user test
php artisan tinker

$user = App\Models\User::create([
    'name' => 'Admin Test',
    'email' => 'admin@test.com',
    'password' => Hash::make('password123')
]);

# Assign role
$user->assignRole('admin_eselon1');

# Test permission
$user->hasPermissionTo('dashboard.view'); // harusnya return true
```

### 4. Run Unit Tests
```bash
# Jalankan semua tests
php artisan test

# Jalankan test spesifik
php artisan test tests/Feature/LowonganTest.php

# Dengan coverage report
php artisan test --coverage
```

### 5. Development Server
```bash
# Terminal 1: Jalankan Laravel dev server
php artisan serve
# Akses http://localhost:8000

# Terminal 2: Jalankan Vite dev server (hot reload)
npm run dev

# Production build
npm run build
```

### 6. Deployment Checklist

**Pre-Deployment:**
- [ ] Jalankan `php artisan migrate --force` di production
- [ ] Jalankan `php artisan db:seed` untuk initial data
- [ ] Set `APP_DEBUG=false` di .env production
- [ ] Set `APP_ENV=production` di .env production
- [ ] Generate .env production dari .env.example
- [ ] Cache config: `php artisan config:cache`
- [ ] Cache routes: `php artisan route:cache`
- [ ] Optimize: `php artisan optimize`

**Server Requirements (Production):**
- PHP >= 8.2 dengan extensions: BCMath, Ctype, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- Nginx atau Apache dengan mod_rewrite
- MySQL 5.7+ atau PostgreSQL 11+
- Minimal 2GB RAM
- Cronjob untuk Laravel scheduler

**Cronjob untuk Scheduling:**
```bash
* * * * * cd /path/to/sim2 && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🐛 TROUBLESHOOTING

### Error: "Class not found"
```bash
# Clear cached config
php artisan config:clear

# Regenerate autoload
composer dumpautoload -o

# Clear application cache
php artisan cache:clear

# Clear view cache
php artisan view:clear
```

### Error: "SQLSTATE[HY000]: General error"
```bash
# Kemungkinan migration issue, coba:
php artisan migrate:rollback

# Atau rollback semua:
php artisan migrate:reset

# Kemudian migrate ulang:
php artisan migrate
```

### Error: "No matching queue job handler"
```bash
# Pastikan queue listener jalan
php artisan queue:listen

# Atau di background:
php artisan queue:work --daemon
```

### Error: "Permission denied" saat upload file
```bash
# Cek permission folder storage
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/

# Atau dengan web server user
chown -R www-data:www-data storage/
chown -R www-data:www-data bootstrap/cache/
```

### Error: Email tidak terkirim
1. Verifikasi `.env` email config
2. Cek firewall/security groups untuk port SMTP
3. Test email dengan tinker:
```bash
php artisan tinker
Mail::raw('Test', function($message) {
    $message->to('test@example.com')->subject('Test');
});
```

### Error: Database tidak terkoneksi
1. Pastikan MySQL/PostgreSQL running
2. Verifikasi credentials di `.env`
3. Test dengan:
```bash
php artisan db
```

---

## 📝 NEXT STEPS IMPLEMENTASI

### Phase 1: Foundation (Sudah Selesai ✅)
- [x] Membuat dokumentasi sistem lengkap
- [x] Setup database schema (migrations)
- [x] Membuat Eloquent models dengan relasi
- [x] Setup roles & permissions

### Phase 2: Backend Development (To Do)
- [ ] Membuat Controllers (CRUD untuk semua entity)
- [ ] Membuat Form Requests (Validation)
- [ ] Membuat API endpoints (opsional)
- [ ] Membuat Mailable classes untuk email
- [ ] Setup Events & Listeners untuk notifikasi

### Phase 3: Frontend Development (To Do)
- [ ] Membuat Blade templates untuk semua halaman
- [ ] Setup navigation & menu
- [ ] Membuat dashboard per role
- [ ] Styling dengan Tailwind CSS
- [ ] Form handling & validation

### Phase 4: Advanced Features (To Do)
- [ ] PDF generation untuk sertifikat
- [ ] Export laporan (PDF/Excel)
- [ ] Scheduler untuk notifikasi otomatis
- [ ] File upload handling
- [ ] Search & filtering
- [ ] Pagination & sorting

### Phase 5: Testing & Deployment (To Do)
- [ ] Unit testing
- [ ] Feature testing
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Security audit
- [ ] Deployment ke production

---

## 📞 SUPPORT & DOCUMENTATION

### Dokumentasi Terkait:
- `DOKUMENTASI_SISTEM.md` - Spesifikasi lengkap sistem
- `routes/web.php` - Route definitions
- `artisan` - CLI commands
- `config/` - Configuration files

### Useful Commands:
```bash
# Generate baru
php artisan make:model ModelName -m (dengan migration)
php artisan make:controller ControllerName -r (resource controller)
php artisan make:request RequestClassName
php artisan make:mail MailClassName

# Database
php artisan migrate
php artisan migrate:rollback
php artisan db:seed --class=SeederName
php artisan tinker (interactive shell)

# Cache
php artisan cache:clear
php artisan view:clear
php artisan config:clear

# Queue
php artisan queue:work
php artisan queue:listen
```

---

**Dokumen ini akan diupdate seiring dengan progress implementasi.**

*Last Updated: 13 November 2025*  
*Version: 1.0*
