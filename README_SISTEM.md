# 🎓 SISTEM INFORMASI MANAJEMEN PENDAFTARAN MAGANG
## Kementerian Energi dan Sumber Daya Mineral (ESDM) - Badan Geologi

### Status: 🚀 In Development (Phase 1 Complete)

---

## 📋 RINGKASAN PROYEK

Sistem Informasi Manajemen Pendaftaran Magang (SIMPM) adalah platform terpadu yang dirancang untuk mengotomatisasi dan meningkatkan efisiensi proses penerimaan magang di lingkungan Kementerian ESDM.

### Fitur Utama:
✅ Manajemen Struktur Organisasi (Eselon 1, 2, 3)  
✅ Workflow Lowongan Magang (Request → Verifikasi → Approve → Publish)  
✅ Sistem Pendaftaran Mahasiswa dengan Upload Dokumen  
✅ Proses Seleksi Bertahap (Admin Eselon 3 & 2)  
✅ Manajemen Peserta Aktif & Pembimbing  
✅ Sistem Evaluasi & Penilaian  
✅ Notifikasi Email Otomatis  
✅ Dashboard & Laporan Komprehensif  
✅ Role-Based Access Control (RBAC)  

---

## 🏗️ ARSITEKTUR SISTEM

### Technology Stack:
- **Framework**: Laravel 11
- **Database**: MySQL / PostgreSQL
- **Frontend**: Blade + Tailwind CSS
- **Authentication**: Laravel Fortify + Spatie Permission
- **File Upload**: Laravel Storage
- **Email**: Laravel Mail Queue
- **Build Tool**: Vite

### Database Entities:
```
Eselon1 → Eselon2 → Eselon3 → Pegawai
    ↓         ↓         ↓
    ├── Lowongan
    └── Pendaftaran → PesertaAktif → EvaluasiPeserta
    
Mahasiswa → Pendaftaran → PesertaAktif
```

---

## 📁 STRUKTUR FILE

```
sim2/
├── app/Models/                 # 9 Models (Eselon1-3, Pegawai, Lowongan, etc)
├── database/
│   ├── migrations/             # 9 Migration files
│   └── seeders/                # RolePermissionSeeder
├── resources/views/            # Blade templates (to develop)
├── routes/web.php              # Routes definitions (to update)
├── DOKUMENTASI_SISTEM.md       # Detailed specification
└── SETUP.md                    # Installation guide
```

---

## 🚀 QUICK START

### 1. Prerequisites
```bash
- PHP >= 8.2
- Composer
- MySQL 5.7+ / PostgreSQL 11+
- Node.js & npm
```

### 2. Installation
```bash
# Clone or navigate to project
cd c:/Users/Lenovo\ V14/Documents/projek/sim2

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
DB_DATABASE=sim_magang
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE sim_magang;

# Run migrations
php artisan migrate

# Seed initial data (roles, permissions)
php artisan db:seed --class=RolePermissionSeeder
```

### 4. Run Application
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev

# Open http://localhost:8000
```

---

## 👥 ROLES & PERMISSIONS

### User Roles:

| Role | Akses Utama | Tanggung Jawab |
|------|-----------|-----------------|
| **Admin Eselon 1** | Dashboard Pusat, Laporan Semua Unit | Monitoring keseluruhan program |
| **Admin Eselon 2** | Approve Lowongan, Aktivasi Peserta | Approval dan pengaktifan peserta |
| **Admin Eselon 3** | Buat Lowongan, Verifikasi, Seleksi | Management lowongan dan seleksi |
| **Pembimbing** | Lihat Peserta, Evaluasi | Monitoring dan evaluasi peserta |
| **Mahasiswa** | Apply Lowongan, Track Status | Pendaftaran dan tracking aplikasi |
| **Pegawai** | Dashboard Dasar | Akses terbatas |

---

## 📊 ALUR PROSES BISNIS

### 1. Lowongan Workflow
```
Draft (Dibuat) 
  → Verified (Diverifikasi Admin Eselon 3)
  → Approved (Disetujui Admin Eselon 2)
  → Published (Tersedia di Portal)
  
[Rejected] → Kembali ke pembuat untuk perbaikan
```

### 2. Pendaftaran Workflow
```
Submitted (Mahasiswa apply)
  → Accepted/Rejected (Seleksi Admin Eselon 3)
  → Activated (Peserta aktif, assign pembimbing oleh Admin Eselon 2)
  → Monitoring (Periode magang berjalan)
  → Completed (Peserta selesai, dapat sertifikat)
```

### 3. Evaluation Workflow
```
Peserta Aktif
  → Evaluasi Bulanan (oleh Pembimbing)
  → Evaluasi Akhir (saat magang berakhir)
  → Grade & Sertifikat
```

---

## ✉️ NOTIFIKASI EMAIL

Sistem mengirim notifikasi otomatis untuk:
- ✉️ Lowongan diverifikasi / diapprove / ditolak
- ✉️ Aplikasi diterima / ditolak
- ✉️ Peserta diaktifkan (periode magang & pembimbing)
- ✉️ Pengingat H-7 magang berakhir
- ✉️ Peserta selesai & sertifikat tersedia

---

## 📈 DASHBOARD FEATURES

### Admin Eselon 1:
- Total lowongan (per status)
- Total peserta (per status)
- Statistik per unit
- Grafik trend bulanan
- Export laporan komprehensif

### Admin Eselon 2:
- Lowongan dari unit (per status)
- Peserta aktif di unit
- Peserta selesai (bulan ini)
- Quick approval interface

### Admin Eselon 3:
- Lowongan yang dibuat (per status)
- Aplikasi masuk (pending/approved/rejected)
- Peserta aktif sekarang
- Notifikasi deadline

### Pembimbing:
- Daftar peserta binaan aktif
- Daftar peserta binaan selesai
- Evaluasi yang perlu diisi

### Mahasiswa:
- Status aplikasi saya
- Jadwal magang
- Hasil evaluasi (jika selesai)

---

## 📝 DOKUMENTASI

Untuk dokumentasi lengkap, lihat:
- **`DOKUMENTASI_SISTEM.md`** - Spesifikasi teknis, ERD, flowchart lengkap
- **`SETUP.md`** - Panduan instalasi & konfigurasi
- **`README_EN.md`** - English version (if needed)

---

## 🔐 KEAMANAN

✅ Authentication dengan email & password (atau SSO)  
✅ Authorization berbasis role & permission  
✅ Validasi dokumen upload (tipe & ukuran)  
✅ Rate limiting untuk API endpoints  
✅ Audit log untuk setiap perubahan status  
✅ Enkripsi password dengan hashing  
✅ CSRF protection  
✅ XSS prevention (Blade auto-escaping)  

---

## 📋 DEVELOPMENT PHASES

### ✅ Phase 1: Foundation (COMPLETED)
- [x] Setup project structure
- [x] Create database migrations (9 tables)
- [x] Create Eloquent models (9 models)
- [x] Define roles & permissions
- [x] Write comprehensive documentation

### 🔄 Phase 2: Backend Development (IN PROGRESS)
- [ ] Create Controllers (7 main controllers)
- [ ] Create Form Requests (validation)
- [ ] Create Mailable classes (email templates)
- [ ] Setup Events & Listeners (notifications)
- [ ] Create API endpoints (optional)

### ⏳ Phase 3: Frontend Development (TODO)
- [ ] Create Blade templates
- [ ] Build dashboard screens
- [ ] Create forms & validation UI
- [ ] Style with Tailwind CSS
- [ ] Responsive design mobile

### ⏳ Phase 4: Advanced Features (TODO)
- [ ] PDF certificate generation
- [ ] Excel/PDF report export
- [ ] Job scheduler for notifications
- [ ] File upload with validation
- [ ] Advanced search & filtering
- [ ] Performance optimization

### ⏳ Phase 5: Testing & Deployment (TODO)
- [ ] Unit tests
- [ ] Feature tests
- [ ] Integration tests
- [ ] Load testing
- [ ] Security audit
- [ ] Deployment to production

---

## 📊 CURRENT PROGRESS

```
Database Schema ............... ✅ 100%
Eloquent Models ............... ✅ 100%
Role-Based Access ............. ✅ 100%
Controllers & Routes ........... ⏳ 0% (Next Phase)
Blade Templates ............... ⏳ 0% (Next Phase)
Email Notifications ........... ⏳ 0% (Next Phase)
Testing ....................... ⏳ 0% (Next Phase)
Deployment .................... ⏳ 0% (Next Phase)

Overall: ████████░░░░░░░░░░░░ 30% (Phase 1 of 5 Complete)
```

---

## 🔧 USEFUL COMMANDS

```bash
# Generate new components
php artisan make:model ModelName -m        # Create model with migration
php artisan make:controller ControllerName -r  # Create resource controller
php artisan make:request RequestClassName     # Create form request
php artisan make:mail MailClassName            # Create mailable

# Database operations
php artisan migrate                        # Run migrations
php artisan migrate:rollback              # Rollback last migration
php artisan db:seed                       # Run seeders
php artisan tinker                        # Interactive shell

# Cache management
php artisan cache:clear                   # Clear cache
php artisan view:clear                    # Clear view cache
php artisan config:clear                  # Clear config cache

# Queue & Scheduling
php artisan queue:work                    # Process queue jobs
php artisan schedule:run                  # Run scheduled tasks

# Development
php artisan serve                         # Start dev server (port 8000)
npm run dev                               # Start Vite dev server
npm run build                             # Build for production
```

---

## 🐛 TROUBLESHOOTING

### Issue: Migrations not running
```bash
php artisan migrate:status              # Check migration status
php artisan migrate:refresh              # Refresh all migrations
composer dumpautoload -o                # Regenerate autoload
```

### Issue: Permission denied errors
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### Issue: Email not sending
- Verify `.env` email configuration
- Check mail server connectivity
- Use `php artisan tinker` to test

### Issue: Database connection error
- Verify credentials in `.env`
- Ensure database exists
- Check database server is running

---

## 👥 TEAM & CONTACT

**Project Owner**: Kementerian ESDM - Badan Geologi  
**Development Team**: IT Department ESDM  
**Last Updated**: 13 November 2025  

---

## 📜 LICENSE

Proprietary - Kementerian Energi dan Sumber Daya Mineral (ESDM)

---

## 🎯 VISION

Menyediakan platform digital modern yang transparan, efisien, dan profesional untuk manajemen pendaftaran magang di lingkungan ESDM, sehingga dapat meningkatkan kualitas program magang dan kepuasan peserta.

---

**Ready to build the future of internship management! 🚀**

*For detailed information, please refer to `DOKUMENTASI_SISTEM.md` and `SETUP.md`*
