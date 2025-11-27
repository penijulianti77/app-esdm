# Phase 2 Backend - QUICK START GUIDE

## 🚀 What's Been Created

### Controllers (7 total) - Ready to Use
1. **DashboardController** - Role-based dashboard routing
2. **LowonganController** - Internship position management with workflow
3. **PendaftaranController** - Student application management
4. **PesertaAktifController** - Active participant tracking
5. **EvaluasiController** - Performance evaluation forms
6. **MahasiswaController** - Student profile management
7. **ReportController** - Report generation & CSV export

### Routes (60+) - Ready to Use
All routes are configured in `routes/web.php` and follow RESTful conventions:

```
GET/POST   /lowongan                           (list/create)
GET        /lowongan/{id}                      (view)
PUT        /lowongan/{id}                      (update)
DELETE     /lowongan/{id}                      (delete)
POST       /lowongan/{id}/verify               (workflow)
POST       /lowongan/{id}/approve              (workflow)

GET/POST   /pendaftaran                        (list/apply)
POST       /pendaftaran/{id}/accept            (admin action)
POST       /pendaftaran/{id}/reject            (admin action)
POST       /pendaftaran/{id}/withdraw          (student action)

GET/POST   /peserta-aktif                      (list/create)
GET        /peserta-aktif/{id}                 (view)
POST       /peserta-aktif/{id}/complete        (finish)
POST       /peserta-aktif/{id}/cancel          (cancel)

GET/POST   /evaluasi/bulanan/{peserta}         (monthly eval)
GET/POST   /evaluasi/akhir/{peserta}           (final eval)

GET        /mahasiswa/profile                  (view profile)
PUT        /mahasiswa/profile                  (update profile)
GET        /mahasiswa/my-applications          (view apps)
GET        /mahasiswa/my-internships           (view active)

GET        /reports                            (report dashboard)
GET        /reports/lowongan                   (lowongan report)
GET        /reports/lowongan/export-csv        (export)
```

### Validation Classes (4) - Ready to Use
- `StoreLowonganRequest` - Validates lowongan creation
- `StorePendaftaranRequest` - Validates application submission
- `StorePesertaAktifRequest` - Validates participant activation
- `StoreEvaluasiRequest` - Validates evaluation scores

---

## 📋 BEFORE GOING LIVE

### 1. Run Migrations
```bash
php artisan migrate
```

### 2. Seed Roles & Permissions
```bash
php artisan db:seed --class=RolePermissionSeeder
```

### 3. Create Storage Symlink
```bash
php artisan storage:link
```

### 4. Create Test Users
```bash
php artisan tinker

# Create admin eselon1
$user = User::factory()->create(['email' => 'admin@esdm.gov.id']);
$user->assignRole('admin_eselon1');

# Create mahasiswa
$user = User::factory()->create(['email' => 'mahasiswa@univ.ac.id']);
$user->assignRole('mahasiswa');

# etc...
```

---

## 🔑 KEY PATTERNS

### Authorization
All controllers use Spatie Permission:
```php
$this->authorize('lowongan.create');  // Uses permission name
$this->authorize('lowongan.edit');    // Automatically checks role

// Or check directly:
if (!$user->hasRole('admin_eselon3')) {
    abort(403);
}
```

### File Uploads
Files are stored in `storage/public/dokumen/`:
```php
$file = $request->file('dokumen_surat');
$path = $file->store('dokumen/pendaftaran', 'public');

// Access later:
Storage::url($path);  // Returns URL
```

### Status Workflows
Lowongan status transitions:
- Draft → Verified → Approved → Published
- Only draft can be edited/deleted

Pendaftaran status:
- Submitted → Accepted/Rejected → Withdrawn

PesertaAktif status:
- Aktif → Selesai/Batal

### Queries
Models have scopes for common queries:
```php
Lowongan::published()->get();
Lowongan::draft()->get();
Lowongan::verified()->get();

Pendaftaran::submitted()->get();
Pendaftaran::accepted()->get();

PesertaAktif::aktif()->get();
PesertaAktif::selesai()->get();
```

---

## 🛠️ COMMON TASKS

### Show User Dashboard
```blade
<a href="{{ route('dashboard') }}">Dashboard</a>
```

### List Lowongan
```blade
<a href="{{ route('lowongan.index') }}">Lowongan</a>
```

### Apply to Position
```blade
<form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="lowongan_id" value="{{ $lowongan->id }}">
    
    <input type="file" name="dokumen_surat" required>
    <input type="file" name="dokumen_cv" required>
    <input type="file" name="dokumen_tambahan">
    <textarea name="motivasi"></textarea>
    
    <button type="submit">Submit</button>
</form>
```

### View Reports
```blade
<a href="{{ route('reports.lowongan') }}">Lowongan Report</a>
<a href="{{ route('reports.pendaftaran') }}">Pendaftaran Report</a>
<a href="{{ route('reports.peserta') }}">Peserta Report</a>
```

### Export to CSV
```blade
<a href="{{ route('reports.lowongan-export-csv') }}">Export CSV</a>
```

---

## 🔍 TESTING THE SYSTEM

### Create Test Data
```bash
php artisan tinker

# Create organizatiions
$eselon1 = Eselon1::create(['nama' => 'Badan Geologi', ...]);
$eselon2 = Eselon2::create(['nama' => 'Unit 1', 'eselon1_id' => $eselon1->id]);
$eselon3 = Eselon3::create(['nama' => 'Bidang 1', 'eselon2_id' => $eselon2->id]);

# Create lowongan
$lowongan = Lowongan::create([
    'eselon3_id' => $eselon3->id,
    'posisi' => 'Junior Developer',
    'deskripsi' => '...',
    'kuota' => 5,
    'status' => 'draft',
    ...
]);

# Create mahasiswa
$mahasiswa = Mahasiswa::create([
    'user_id' => $user->id,
    'nim' => '123456789',
    ...
]);

# Test workflow
$lowongan->update(['status' => 'verified']);  // Admin verifies
$lowongan->update(['status' => 'approved']);  // Admin approves
$lowongan->update(['status' => 'published']); // Published
```

---

## 📞 TROUBLESHOOTING

### Authorization Errors
- Ensure user has proper role assigned
- Check Spatie Permission is installed: `composer require spatie/laravel-permission`
- Verify User model has `HasRoles` trait

### File Upload Issues
- Check storage permissions: `chmod -R 775 storage/`
- Ensure symlink created: `php artisan storage:link`
- Verify disk config in `config/filesystems.php`

### Route Not Found
- Check route is defined in `routes/web.php`
- Clear route cache: `php artisan route:clear`
- List all routes: `php artisan route:list`

### 404 on Models
- Ensure migrations ran: `php artisan migrate`
- Check model table names match migration names
- Verify foreign keys exist in database

---

## 📝 NOTES FOR PHASE 3

Phase 3 requires creating views for all these controllers. Here's what's needed:

### Views to Create
```
resources/views/
├── lowongan/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   ├── show.blade.php
│   └── ...
├── pendaftaran/
│   ├── apply-form.blade.php
│   ├── show.blade.php
│   ├── my-applications.blade.php
│   └── ...
├── peserta-aktif/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── show.blade.php
│   └── ...
├── evaluasi/
│   ├── bulanan-form.blade.php
│   ├── akhir-form.blade.php
│   └── ...
├── mahasiswa/
│   ├── profile.blade.php
│   ├── edit.blade.php
│   └── ...
├── dashboard/
│   ├── admin-eselon1.blade.php
│   ├── admin-eselon2.blade.php
│   ├── admin-eselon3.blade.php
│   ├── pembimbing.blade.php
│   └── mahasiswa.blade.php
└── reports/
    ├── index.blade.php
    ├── lowongan.blade.php
    ├── pendaftaran.blade.php
    └── peserta.blade.php
```

---

## ✅ PHASE 2 CHECKLIST

- [x] 7 Controllers created
- [x] 60+ Routes defined
- [x] 4 Validation classes created
- [x] Base Controller enhanced with traits
- [x] All imports properly configured
- [x] Authorization checks in place
- [x] File upload handling configured
- [x] Status workflows enforced
- [x] Database design complete
- [x] Models with relationships complete
- [x] RBAC system configured
- [x] Documentation created

**Next:** Create views for Phase 3
