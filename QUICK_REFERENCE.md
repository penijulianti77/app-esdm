# 🎯 QUICK REFERENCE CARD
## Sistem Informasi Manajemen Pendaftaran Magang - ESDM

---

## 📋 DATABASE TABLES QUICK REFERENCE

```
eselon1              → Badan Geologi
├── id, nama, kode_badan, kepala_badan, alamat, no_telp, email

eselon2              → Unit/Kepala Seksi (PSDMBP, BPK, dll)
├── id, nama, eselon1_id, kepala_unit, alamat, no_telp, email

eselon3              → Bidang/Bagian/Subbagian
├── id, nama, eselon2_id, kepala_unit, alamat, no_telp, email

pegawai              → Data Pegawai
├── id, nama, nip, email, no_telp, eselon1_id, eselon2_id, eselon3_id
├── role, status, user_id

lowongan             → Lowongan Magang
├── id, judul, deskripsi, kuota, kualifikasi
├── status (draft|verified|approved|rejected|published)
├── eselon3_id, created_by, tanggal_mulai, tanggal_selesai

mahasiswa            → Data Mahasiswa
├── id, nama, nim, email, no_telp, institusi_asal, jurusan
├── alamat, status, user_id

pendaftaran          → Aplikasi Magang
├── id, mahasiswa_id, lowongan_id
├── status (submitted|accepted|rejected|withdrawn)
├── tanggal_daftar, dokumen_surat, dokumen_cv, dokumen_tambahan
├── catatan_seleksi, tanggal_seleksi, diseleksi_oleh

peserta_aktif        → Peserta yang Sedang Magang
├── id, pendaftaran_id, pembimbing_id
├── periode_mulai, periode_selesai
├── status (aktif|selesai|batal)
├── catatan_pembatalan, sertifikat_url

evaluasi_peserta     → Evaluasi Peserta
├── id, peserta_aktif_id, pembimbing_id
├── tipe_evaluasi (bulanan|akhir)
├── nilai_kompetensi, nilai_sikap, nilai_akhir, catatan
├── tanggal_evaluasi
```

---

## 👥 ROLES & PERMISSIONS QUICK LOOKUP

### ROLES (6 total)
| Role | Dapat Lihat | Dapat Edit | Dapat Approve |
|------|-------------|-----------|---------------|
| admin_eselon1 | Semua | Laporan | - |
| admin_eselon2 | Unit-nya | Peserta aktif | Lowongan |
| admin_eselon3 | Bidang-nya | Lowongan, Seleksi | - |
| pembimbing | Peserta binaan | Evaluasi | - |
| mahasiswa | Profil, Aplikasi | Aplikasi, Profil | - |
| pegawai | Profil sendiri | Profil sendiri | - |

### PERMISSIONS (22 total)

**Lowongan (6)**
- lowongan.view
- lowongan.create
- lowongan.edit
- lowongan.delete
- lowongan.verify
- lowongan.approve

**Pendaftaran (5)**
- pendaftaran.view
- pendaftaran.create
- pendaftaran.edit
- pendaftaran.delete
- pendaftaran.approve

**Peserta Aktif (4)**
- peserta_aktif.view
- peserta_aktif.activate
- peserta_aktif.evaluate
- peserta_aktif.complete

**Mahasiswa (3)**
- mahasiswa.view
- mahasiswa.create
- mahasiswa.edit

**Organisasi (2)**
- organisasi.view
- organisasi.manage

**Dashboard & Report (3)**
- dashboard.view
- report.view
- report.export

---

## 🔄 STATUS WORKFLOWS

### LOWONGAN STATUS
```
[DRAFT] → verify → [VERIFIED] → approve → [APPROVED] → publish → [PUBLISHED]
                       ↓                        ↓
                    [REJECTED]              [REJECTED]
```

### PENDAFTARAN STATUS
```
[SUBMITTED] → select → [ACCEPTED] → activate → [PESERTA AKTIF]
                ↓
            [REJECTED]
            
Alternative:
[SUBMITTED] → [WITHDRAWN] (by mahasiswa)
```

### PESERTA AKTIF STATUS
```
[AKTIF] → after periode_selesai → [SELESAI] → generate certificate
   ↓
[BATAL] (if dibatalkan admin)
```

---

## 📊 MODELS & RELATIONSHIPS

### Eselon1 ↔ Eselon2
```php
// From Eselon1
$eselon1->eselon2()        // HasMany
$eselon1->pegawai()        // HasMany

// From Eselon2
$eselon2->eselon1()        // BelongsTo
$eselon2->eselon3()        // HasMany
$eselon2->pegawai()        // HasMany
```

### Pegawai ↔ Everything
```php
$pegawai->eselon1()        // BelongsTo
$pegawai->eselon2()        // BelongsTo
$pegawai->eselon3()        // BelongsTo
$pegawai->user()           // BelongsTo
$pegawai->lowonganDibuat()        // HasMany
$pegawai->pesertaBimbingan()      // HasMany
```

### Lowongan ↔ Pendaftaran
```php
$lowongan->eselon3()       // BelongsTo
$lowongan->createdBy()     // BelongsTo User
$lowongan->pendaftaran()   // HasMany

$pendaftaran->lowongan()   // BelongsTo
$pendaftaran->mahasiswa()  // BelongsTo
```

### Pendaftaran ↔ PesertaAktif
```php
$pendaftaran->pesertaAktif()  // HasOne

$pesertaAktif->pendaftaran()  // BelongsTo
$pesertaAktif->pembimbing()   // BelongsTo User
$pesertaAktif->evaluasi()     // HasMany
```

---

## 🔑 KEY MODEL METHODS & SCOPES

### Lowongan
```php
$lowongan->scopeDraft($query)          // WHERE status = draft
$lowongan->scopeVerified($query)       // WHERE status = verified
$lowongan->scopeApproved($query)       // WHERE status = approved
$lowongan->scopePublished($query)      // WHERE status = published
$lowongan->isActive()                  // Check if tanggal active
$lowongan->jumlahPendaftar             // Count pendaftar
$lowongan->jumlahDiterima              // Count yang accepted
```

### Pendaftaran
```php
$pendaftaran->scopeSubmitted($query)   // WHERE status = submitted
$pendaftaran->scopeAccepted($query)    // WHERE status = accepted
$pendaftaran->scopeRejected($query)    // WHERE status = rejected
$pendaftaran->isPesertaAktif()         // Check if peserta aktif exists
```

### PesertaAktif
```php
$peserta->scopeAktif($query)           // WHERE status = aktif
$peserta->scopeSelesai($query)         // WHERE status = selesai
$peserta->durasHari                    // Total hari magang
$peserta->sisaHari                     // Remaining hari
$peserta->isAlmostFinished()           // Check H-7
```

### Pegawai
```php
$pegawai->scopeAdminEselon2($query)    // WHERE role = admin_eselon2
$pegawai->scopeAdminEselon3($query)    // WHERE role = admin_eselon3
$pegawai->scopePembimbing($query)      // WHERE role = pembimbing
$pegawai->scopeAktif($query)           // WHERE status = aktif
```

---

## 📧 EMAIL NOTIFICATIONS

| Event | Ke Siapa | Konten |
|-------|----------|--------|
| Lowongan Verified | Pembuat | Lowongan sudah verified, menunggu approval |
| Lowongan Approved | Pembuat | Lowongan disetujui dan dipublikasikan |
| Lowongan Rejected | Pembuat | Lowongan ditolak dengan catatan |
| Aplikasi Submitted | Mahasiswa | Aplikasi diterima, tunggu review |
| Aplikasi Accepted | Mahasiswa | Selamat, Anda diterima! |
| Aplikasi Rejected | Mahasiswa | Mohon maaf, Anda tidak diterima |
| Peserta Activated | Mahasiswa | Periode & pembimbing sudah ditetapkan |
| Peserta Activated | Pembimbing | Ada peserta baru yang Anda bimbing |
| H-7 Reminder | Mahasiswa/Pembimbing/Admin | Magang akan berakhir dalam 7 hari |
| Peserta Completed | Mahasiswa | Magang selesai, sertifikat tersedia |

---

## 🛠️ COMMON QUERIES

### Get Active Lowongan
```php
Lowongan::published()
    ->where('tanggal_mulai', '<=', now()->date())
    ->where('tanggal_selesai', '>=', now()->date())
    ->get();
```

### Get Peserta Aktif by Pembimbing
```php
PesertaAktif::where('pembimbing_id', $user->id)
    ->where('status', 'aktif')
    ->with('pendaftaran.mahasiswa')
    ->get();
```

### Get Lowongan by Eselon
```php
Lowongan::whereHas('eselon3', function($query) {
    $query->where('eselon2_id', $eselon2->id);
})->get();
```

### Get Almost Finished Peserta
```php
PesertaAktif::where('status', 'aktif')
    ->whereBetween('periode_selesai', [now(), now()->addDays(7)])
    ->get();
```

---

## 🔐 AUTH & PERMISSION CHECKS

### Check Role
```php
auth()->user()->hasRole('admin_eselon1');
auth()->user()->hasRole(['admin_eselon2', 'admin_eselon3']);
auth()->user()->isAdminEselon1();
```

### Check Permission
```php
auth()->user()->hasPermissionTo('lowongan.view');
auth()->user()->can('lowongan.create');
```

### In Blade Template
```blade
@if(auth()->user()->hasRole('admin_eselon1'))
    <!-- Content for admin eselon 1 -->
@endif

@can('lowongan.approve')
    <!-- Approve button -->
@endcan
```

### In Controller
```php
$this->authorize('lowongan.approve');
if (auth()->user()->cant('lowongan.create')) {
    abort(403);
}
```

---

## 🚀 ARTISAN COMMANDS QUICK REFERENCE

```bash
# Database
php artisan migrate                    # Run migrations
php artisan migrate:refresh            # Reset & migrate
php artisan db:seed                    # Run seeders
php artisan db:seed --class=RolePermissionSeeder

# Code Generation
php artisan make:model ModelName -m    # Model with migration
php artisan make:controller CtrlName -r    # Resource controller
php artisan make:request RequestName   # Form request
php artisan make:mail MailClassName    # Mailable

# Cache
php artisan cache:clear               # Clear cache
php artisan view:clear                # Clear views
php artisan config:clear              # Clear config
php artisan optimize:clear            # Clear all

# Development
php artisan serve                     # Start dev server
php artisan tinker                    # Interactive shell
php artisan test                      # Run tests

# Queue
php artisan queue:work                # Process jobs
php artisan queue:listen              # Listen for jobs

# Misc
php artisan route:list                # Show all routes
php artisan storage:link              # Link storage
```

---

## 📱 API ENDPOINTS PREVIEW (untuk Phase 2)

```
GET  /api/lowongan              - List lowongan
POST /api/lowongan              - Create lowongan
GET  /api/lowongan/{id}         - Get lowongan detail
PUT  /api/lowongan/{id}         - Update lowongan
DELETE /api/lowongan/{id}       - Delete lowongan
POST /api/lowongan/{id}/verify  - Verify lowongan
POST /api/lowongan/{id}/approve - Approve lowongan

GET  /api/pendaftaran           - List pendaftaran
POST /api/pendaftaran           - Create pendaftaran
GET  /api/pendaftaran/{id}      - Get pendaftaran detail
POST /api/pendaftaran/{id}/accept - Accept
POST /api/pendaftaran/{id}/reject - Reject

GET  /api/peserta-aktif         - List peserta aktif
POST /api/peserta-aktif         - Activate peserta
GET  /api/peserta-aktif/{id}    - Get peserta detail
POST /api/peserta-aktif/{id}/complete - Complete

GET  /api/dashboard             - Dashboard data
GET  /api/report/lowongan       - Report data
```

---

## 💾 FILE LOCATIONS QUICK MAP

```
📁 Database
  └── migrations/
      ├── 2025_11_13_000001 - eselon1
      ├── 2025_11_13_000002 - eselon2
      ├── 2025_11_13_000003 - eselon3
      ├── 2025_11_13_000004 - pegawai
      ├── 2025_11_13_000005 - lowongan
      ├── 2025_11_13_000006 - mahasiswa
      ├── 2025_11_13_000007 - pendaftaran
      ├── 2025_11_13_000008 - peserta_aktif
      └── 2025_11_13_000009 - evaluasi_peserta
  └── seeders/
      └── RolePermissionSeeder.php

📁 Models
  ├── Eselon1.php
  ├── Eselon2.php
  ├── Eselon3.php
  ├── Pegawai.php
  ├── Lowongan.php
  ├── Mahasiswa.php
  ├── Pendaftaran.php
  ├── PesertaAktif.php
  └── EvaluasiPeserta.php

📁 Controllers (to create)
  ├── DashboardController.php
  ├── LowonganController.php
  ├── PendaftaranController.php
  ├── PesertaAktifController.php
  ├── MahasiswaController.php
  ├── EvaluasiController.php
  └── ReportController.php

📁 Views (to create)
  ├── dashboard/
  ├── lowongan/
  ├── pendaftaran/
  ├── peserta-aktif/
  ├── evaluasi/
  ├── mahasiswa/
  ├── report/
  └── components/

📁 Documentation
  ├── DOKUMENTASI_SISTEM.md
  ├── SETUP.md
  ├── README_SISTEM.md
  ├── IMPLEMENTATION_CHECKLIST.md
  ├── RINGKASAN_FASE1.md
  └── QUICK_REFERENCE.md (this file)
```

---

## 🎓 LEARNING PATH FOR DEVELOPERS

### Day 1: Understanding
1. Read `DOKUMENTASI_SISTEM.md` - Understand system requirements
2. Read `README_SISTEM.md` - Get project overview
3. Study ERD diagram - Understand data relationships

### Day 2: Setup
1. Follow `SETUP.md` - Install & configure project
2. Run migrations - Create database
3. Test model relationships - Verify database integrity

### Day 3: Development
1. Read `IMPLEMENTATION_CHECKLIST.md` - Phase 2 section
2. Create first controller (DashboardController)
3. Create first set of views
4. Test with real data

### Ongoing
1. Refer to `QUICK_REFERENCE.md` (this file) for quick lookups
2. Check models in `app/Models/` for available methods
3. Use `php artisan tinker` to test queries
4. Follow Laravel best practices

---

## ✅ SANITY CHECK BEFORE DEVELOPMENT

Pastikan:
- [ ] PHP version >= 8.2 (`php --version`)
- [ ] Database created (`mysql -u root -p`)
- [ ] `php artisan migrate` runs without error
- [ ] Models can be loaded in tinker
- [ ] Relationships work correctly
- [ ] `php artisan serve` works
- [ ] Frontend loads at `http://localhost:8000`

---

**Keep this handy while developing!** 📌

*Last Updated: 13 November 2025*
