# ✅ SYSTEM HEALTH CHECK

## Pre-Testing Verification Checklist

Run this checklist to verify everything is working before starting tests.

---

## 🔍 Step 1: Verify Database

### Check Database File Exists
```bash
cd c:\Users\Lenovo V14\Documents\projek\sim2
Test-Path database\database.sqlite
```

**Expected**: `True`  
**If False**: Run `php artisan migrate:fresh --seed`

### Check Database Tables
```bash
php artisan tinker
DB::connection()->getDoctrineSchemaManager()->listTableNames()
```

**Expected**: Array with 10 tables:
- users
- pegawai
- mahasiswa
- eselon1
- eselon2
- eselon3
- lowongan
- pendaftaran
- peserta_aktif
- evaluasi_peserta

**If Missing**: Run `php artisan migrate:fresh --seed`

---

## 👥 Step 2: Verify Test Accounts

### Check Users Exist
```bash
php artisan tinker
User::with('pegawai', 'mahasiswa')->count()
```

**Expected**: `6` (5 test + 1 demo)

### Check Users Have Relationships
```bash
User::where('email', 'admin1@esdm.gov.id')->with('pegawai')->first()
```

**Expected**: User with pegawai loaded (not null) ✅

### Check All Test Accounts
```bash
User::where('email', 'like', '%esdm.gov.id%')->with('pegawai', 'mahasiswa')->get(['email', 'role' => 'pegawai.role'])
```

**Expected**: 
- admin1@esdm.gov.id → role: admin_eselon1
- admin2@esdm.gov.id → role: admin_eselon2
- admin3@esdm.gov.id → role: admin_eselon3
- pembimbing@esdm.gov.id → role: pembimbing
- mahasiswa@esdm.gov.id → mahasiswa (no pegawai)

**Exit Tinker**: `exit`

---

## 🔐 Step 3: Verify Authentication

### Check Fortify Setup
```bash
grep -r "fortify" config/
```

**Expected**: fortify.php config exists

### Check User Email Verified
```bash
php artisan tinker
User::with('pegawai')->where('email', 'admin1@esdm.gov.id')->first()
```

**Expected**: 
- email_verified_at = "2025-11-14 02:38:13" (not null) ✅
- Ensures accounts can login

---

## 🎯 Step 4: Verify Relationships

### Check Pegawai Relationship
```bash
php artisan tinker
User::find(1)->pegawai->role
```

**Expected**: "admin_eselon1"  
**If Error**: User relationships missing (shouldn't happen after fix)

### Check Mahasiswa Relationship
```bash
User::find(5)->mahasiswa->nim
```

**Expected**: "2024001"

### Check Organizational Hierarchy
```bash
Eselon1::with('eselon2s.eselon3s')->first()
```

**Expected**: Tree structure:
```
Eselon1: Badan Geologi
  └─ Eselon2: Pusat Sumber Daya...
     └─ Eselon3: Divisi Hidrologi...
```

**Exit Tinker**: `exit`

---

## 📁 Step 5: Verify Controllers

### Check LowonganController Exists
```bash
Test-Path app\Http\Controllers\LowonganController.php
```

**Expected**: `True`

### Check Authorization Code
```bash
Select-String -Path app\Http\Controllers\LowonganController.php -Pattern "admin_eselon3"
```

**Expected**: Finds authorization checks

### Check All 5 Controllers Exist
```bash
Get-ChildItem app\Http\Controllers\*Controller.php | Where-Object {$_.Name -like '*Lowongan*' -or $_.Name -like '*Pendaftaran*' -or $_.Name -like '*Evaluasi*' -or $_.Name -like '*Mahasiswa*' -or $_.Name -like '*PesertaAktif*'}
```

**Expected**: 5 files
- LowonganController.php
- PendaftaranController.php
- EvaluasiController.php
- MahasiswaController.php
- PesertaAktifController.php

---

## 🎨 Step 6: Verify Views

### Check Dashboard View Exists
```bash
Test-Path resources\views\dashboard.blade.php
```

**Expected**: `True`

### Check Role-Specific Views Exist
```bash
Get-ChildItem resources\views\dashboard\ -Filter "*.blade.php" | Count
```

**Expected**: At least 5 files (eselon1, eselon2, eselon3, pembimbing, mahasiswa)

### Check Master Layout Has Menu
```bash
Select-String -Path resources\views\layouts\app.blade.php -Pattern "admin_eselon|pembimbing|mahasiswa" | Count
```

**Expected**: Multiple matches (role-based menu)

---

## 📚 Step 7: Verify Documentation

### Check Documentation Files
```bash
Get-ChildItem *.md | Where-Object {$_.Name -like '*QUICK*' -or $_.Name -like '*SYSTEM*' -or $_.Name -like '*FINAL*' -or $_.Name -like '*DATA*' -or $_.Name -like '*SESSION*'} | Select-Object Name
```

**Expected**: 5 new files created this session:
- QUICK_START.md
- SYSTEM_READY_FOR_TESTING.md
- FINAL_IMPLEMENTATION_REPORT.md
- DATA_LINKING_FIX_EXPLAINED.md
- SESSION_SUMMARY.md

---

## 🚀 Step 8: Start Server & Quick Test

### Start Development Server
```bash
php artisan serve
```

**Expected**: 
```
Laravel development server started:
http://127.0.0.1:8000
```

### Test Login
1. Open http://localhost:8000/login
2. Email: `admin1@esdm.gov.id`
3. Password: `password`
4. Click "Login"

**Expected**: 
- ✅ Dashboard loads (NO "Profil Belum Dikonfigurasi" error)
- ✅ Shows "Admin Eselon 1" badge in top right
- ✅ Sidebar shows 6+ menu items

### Test Another Role
1. Logout (click user menu, select Logout)
2. Login as `pembimbing@esdm.gov.id` / `password`

**Expected**:
- ✅ Dashboard loads
- ✅ Shows "Pembimbing" badge
- ✅ Sidebar shows 4 menu items (no Mahasiswa, no Laporan)

### Verify Authorization
1. Try to access http://localhost:8000/lowongan/create as pembimbing
2. Should see 403 Forbidden error (correct! Pembimbing can't create lowongan)

---

## ✨ Quick Health Check Summary

### Copy-Paste This (One Command for Tinker)
```bash
php artisan tinker

# Run all at once:
$stats = [
    'users' => User::count(),
    'pegawai' => Pegawai::count(),
    'mahasiswa' => Mahasiswa::count(),
    'admin1_pegawai' => User::where('email', 'admin1@esdm.gov.id')->first()?->pegawai?->role,
    'mahasiswa_profile' => User::where('email', 'mahasiswa@esdm.gov.id')->first()?->mahasiswa?->nim,
    'eselon_hierarchy' => Eselon1::count() . ' → ' . Eselon2::count() . ' → ' . Eselon3::count()
];
print_r($stats);

exit
```

**Expected Output**:
```
Array (
    [users] => 6
    [pegawai] => 4
    [mahasiswa] => 1
    [admin1_pegawai] => admin_eselon1
    [mahasiswa_profile] => 2024001
    [eselon_hierarchy] => 1 → 1 → 1
)
```

---

## ⚠️ Troubleshooting

### If Database Check Fails
```bash
# Reset database
php artisan migrate:fresh --seed

# Verify reset worked
php artisan migrate:status
```

### If Relationships Return NULL
```bash
# Check User model has relationship methods
Select-String -Path app\Models\User.php -Pattern "public function pegawai"

# Expected: Found match in app/Models/User.php
```

### If Server Won't Start
```bash
# Check port 8000 is free
netstat -an | Select-String ":8000"

# If in use, use different port:
php artisan serve --port=8001
```

### If Login Fails
```bash
# Verify user exists
php artisan tinker
User::where('email', 'admin1@esdm.gov.id')->first()

# If returns null, user doesn't exist - reseed database
exit
php artisan migrate:fresh --seed
```

---

## ✅ All Systems GO!

If all checks passed:

✅ Database properly seeded  
✅ All test accounts exist  
✅ User relationships working  
✅ Controllers implemented  
✅ Views ready  
✅ Authorization configured  
✅ Documentation complete  
✅ Server starts successfully  
✅ Login works  
✅ Menus appear  

**Status**: 🎉 **READY FOR FULL TESTING**

---

## 📝 Quick Reference During Testing

### Test Accounts Password
All accounts use: **`password`**

### Test Account Emails
- `admin1@esdm.gov.id`
- `admin2@esdm.gov.id`
- `admin3@esdm.gov.id`
- `pembimbing@esdm.gov.id`
- `mahasiswa@esdm.gov.id`

### Expected Menus Per Role
- **Admin E1/E2/E3**: Dashboard, Lowongan, Pendaftaran, Peserta Aktif, Evaluasi, Mahasiswa, Laporan
- **Pembimbing**: Dashboard, Lowongan, Peserta Aktif, Evaluasi
- **Mahasiswa**: Dashboard, Lowongan, Aplikasi Saya, Progress

### Key Features to Test
- ✅ Admin E3 can create lowongan (see button)
- ✅ Pembimbing can create evaluasi (see button)
- ✅ Mahasiswa can apply for jobs (see Apply button)
- ✅ Data filters by role (E2 sees unit data, E3 sees division data)
- ✅ Unauthorized access shows 403 error

---

**Health Check Status**: ✅ **COMPLETE**  
**System Status**: ✅ **READY**  
**Next**: Run full testing procedures from SYSTEM_READY_FOR_TESTING.md
