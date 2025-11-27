# ⚡ QUICK START GUIDE

## 🚀 Start the System

```bash
cd c:\Users\Lenovo V14\Documents\projek\sim2

# Start development server
php artisan serve
```

Server runs at: **http://localhost:8000**

---

## 🔐 5 Test Accounts

All passwords: **`password`**

| Email | Role | What They Can Do |
|-------|------|------------------|
| admin1@esdm.gov.id | Admin Eselon 1 | Full system access, see ALL data |
| admin2@esdm.gov.id | Admin Eselon 2 | Unit-level access, manage unit data |
| admin3@esdm.gov.id | Admin Eselon 3 | Division-level + **CREATE/EDIT/DELETE lowongan** |
| pembimbing@esdm.gov.id | Pembimbing | Mentor - **CREATE/EDIT evaluasi**, manage peserta |
| mahasiswa@esdm.gov.id | Mahasiswa | Student - **APPLY jobs**, track progress |

---

## ✅ Things to Test

### Test 1: Each Account Can Login
1. Open http://localhost:8000
2. Click "Login"
3. Use email + password from table above
4. Should see dashboard (NO "Profil Belum Dikonfigurasi" error ✅)

### Test 2: Menu Shows for Each Role
1. After login, check left sidebar
2. Admin Eselon 1/2/3: See "Dashboard, Lowongan, Pendaftaran, Peserta Aktif, Evaluasi, Mahasiswa, Laporan"
3. Pembimbing: See "Dashboard, Lowongan, Peserta Aktif, Evaluasi"
4. Mahasiswa: See "Dashboard, Lowongan, Aplikasi Saya, Progress"

### Test 3: Admin E3 Can Create Lowongan
1. Login as admin3@esdm.gov.id
2. Click "Lowongan" menu
3. Should see "Buat Lowongan Baru" button ✨
4. Click button → Fill form → Submit
5. Should see new lowongan in list

### Test 4: Pembimbing Can Create Evaluasi
1. Login as pembimbing@esdm.gov.id
2. Click "Evaluasi" menu
3. Should see "Buat Evaluasi Baru" button ✨
4. Try to create evaluation

### Test 5: Mahasiswa Can Apply for Jobs
1. Login as mahasiswa@esdm.gov.id
2. Click "Lowongan" menu
3. Should see "Apply" button on each job ✨
4. Click button → Fill application form → Submit
5. Go to "Aplikasi Saya" → See your application

### Test 6: Authorization Works (403 Errors)
1. Login as mahasiswa@esdm.gov.id
2. Try to access: http://localhost:8000/lowongan/create
3. Should get 403 Forbidden error (correct! ✅)

---

## 📊 What You'll See

### Admin Dashboard
```
Statistics:
- Total Lowongan: 0
- Total Pendaftar: 0
- Total Peserta Aktif: 0
- Charts showing trends
```

### Lowongan List
```
Button: [Buat Lowongan Baru] (only for Admin E3) ✨
Table:
  - Posisi
  - Deskripsi
  - Kuota
  - Status
  - Actions: View, Edit (own only), Delete (own only)
```

### Pendaftaran List
```
Table:
  - Nama Mahasiswa
  - Lowongan
  - Tanggal Apply
  - Status (submitted/diterima/ditolak)
  - Actions: Accept/Reject (admin only)
```

### Evaluasi List
```
Button: [Buat Evaluasi Baru] (only for Pembimbing) ✨
Table:
  - Peserta Nama
  - Nilai (0-100)
  - Keterangan
  - Actions: View, Edit (creator only)
```

---

## 🔍 Database Check

Quick verify data exists:

```bash
# Open Tinker
php artisan tinker

# Check users loaded with pegawai
> User::with('pegawai')->get(['email', 'role' => 'pegawai.role'])

# Check mahasiswa loaded
> User::find(5)->mahasiswa

# Exit
exit
```

Expected output: All users + relationships loaded ✅

---

## 📁 Important Files

### Controllers (Authorization + Features)
- `app/Http/Controllers/LowonganController.php` - Job postings
- `app/Http/Controllers/PendaftaranController.php` - Applications
- `app/Http/Controllers/EvaluasiController.php` - Evaluations
- `app/Http/Controllers/DashboardController.php` - Role-based dashboards

### Models (Relationships)
- `app/Models/User.php` - **HAS pegawai() + mahasiswa() relationships** ✅
- `app/Models/Pegawai.php` - Staff with roles
- `app/Models/Mahasiswa.php` - Students

### Views (UI)
- `resources/views/layouts/app.blade.php` - Master layout with role-based menu
- `resources/views/dashboard.blade.php` - Dashboard router
- `resources/views/dashboard/` - Role-specific dashboards

### Tests/Docs
- `SYSTEM_READY_FOR_TESTING.md` - Complete testing guide
- `FINAL_IMPLEMENTATION_REPORT.md` - Full implementation details
- `DATA_LINKING_FIX_EXPLAINED.md` - Explanation of bug fix
- `ROLE_BASED_FEATURES.md` - Feature documentation

---

## ⚠️ If Something's Wrong

### Error: "Profil Belum Dikonfigurasi"
- ❌ OLD BUG (should be fixed!)
- ✅ Fix: User.php now has pegawai() relationship
- Try: Clear cache with `php artisan optimize`

### Menu Not Showing
- Check: Can you see "Admin Eselon 1" or "Pembimbing" label on top right? If yes, relationship works
- Try: Refresh page (F5)
- Try: Logout and login again

### 403 Forbidden on Normal Pages
- Check: Are you the right role for this feature?
- Example: Mahasiswa trying to access `/lowongan/create` → 403 is CORRECT
- Admin E3 trying to access `/lowongan/create` → Should work ✅

### Database Issues
```bash
# Reset database with fresh test data
php artisan migrate:fresh --seed

# This will:
# 1. Drop all tables
# 2. Create new tables
# 3. Seed 5 test accounts
# 4. Recreate organizational structure
```

---

## 📞 Support Docs

1. **Want to test everything systematically?**  
   → Read `SYSTEM_READY_FOR_TESTING.md`

2. **Want to understand what was built?**  
   → Read `FINAL_IMPLEMENTATION_REPORT.md`

3. **Want to understand the bug that was fixed?**  
   → Read `DATA_LINKING_FIX_EXPLAINED.md`

4. **Want to see feature workflows per role?**  
   → Read `ROLE_BASED_FEATURES.md`

---

## 🎯 Expected Results (After Fix)

### Before the Fix ❌
```
Login → "⚠️ Profil Belum Dikonfigurasi" error
Sidebar → Empty, no menu
Features → All blocked
Status → System non-functional
```

### After the Fix ✅
```
Login → Dashboard loads with your role
Sidebar → Shows 4-6 menu items based on your role
Features → All features accessible for your role
Status → System fully functional
```

---

## ✨ What's New (This Session)

1. **User Model Relationships** ✅
   - Added `pegawai()` hasOne relationship
   - Added `mahasiswa()` hasOne relationship
   - Result: All auth checks now work!

2. **Comprehensive Seeders** ✅
   - 5 test accounts created properly
   - All pegawai records linked to users
   - Mahasiswa record linked to user
   - All organizational hierarchy created

3. **Documentation** ✅
   - 5 detailed guide files created
   - Testing procedures documented
   - All features explained with examples
   - Troubleshooting guide included

---

## 🚀 You're All Set!

Everything is ready:
- ✅ Database fresh with test data
- ✅ User relationships working
- ✅ Controllers with authorization
- ✅ Views with role-based UI
- ✅ Documentation complete

**Next Step**: Run `php artisan serve` and start testing!

---

**Status**: READY FOR TESTING  
**Last Update**: 2025-11-14  
**All Systems**: GO! 🎉
