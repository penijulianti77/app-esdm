# 🎯 Role-Based Navigation & Functionality Guide

## Complete Implementation Summary

Sistem SIM2 telah diintegrasikan dengan **navigasi lengkap dan fungsi sesuai dengan role** setiap user. Berikut detail lengkapnya:

---

## 👥 ADMIN ESELON 1 (Admin Pusat)
### Email: `admin1@esdm.gov.id` | Password: `password`

**Fungsi & Akses:**
- ✅ **Dashboard**: Lihat overview seluruh sistem (lowongan, pendaftaran, peserta aktif, mahasiswa)
- ✅ **Lowongan (💼)**: Lihat semua lowongan dari semua bidang
- ✅ **Pendaftaran (📝)**: Lihat semua pendaftaran dari semua unit
  - Dapat menerima/menolak aplikasi
  - Lihat detail aplikasi mahasiswa
- ✅ **Peserta Aktif (👥)**: Monitor semua peserta magang aktif
  - Lihat progress peserta
  - Lihat pembimbing yang ditugaskan
- ✅ **Evaluasi (⭐)**: Lihat semua evaluasi dari semua pembimbing
  - Lihat detail evaluasi peserta
- ✅ **Mahasiswa (🎓)**: Kelola database mahasiswa
  - Lihat profil mahasiswa
  - Edit data mahasiswa
  - Update status (aktif/tidak aktif)
- ✅ **Laporan (📊)**: Akses statistik lengkap
  - Total lowongan, pendaftaran, peserta aktif, mahasiswa
  - Status breakdown (diterima, ditolak, pending)
  - Export laporan (placeholder)

**Navigasi Sidebar:**
- 📊 Dashboard
- 💼 Lowongan
- 📝 Pendaftaran
- 👥 Peserta Aktif
- ⭐ Evaluasi
- 🎓 Mahasiswa
- 📊 Laporan

---

## 🏢 ADMIN ESELON 2 (Admin Regional/Unit)
### Email: `admin2@esdm.gov.id` | Password: `password`

**Fungsi & Akses:**
- ✅ **Dashboard**: Lihat overview unit mereka (lowongan unit, pendaftaran unit, peserta aktif unit, mahasiswa)
- ✅ **Lowongan (💼)**: Lihat lowongan di unit mereka saja
  - Tidak bisa membuat lowongan (Eselon 3 yang buat)
  - Bisa lihat detail, approve status
- ✅ **Pendaftaran (📝)**: Lihat aplikasi untuk lowongan di unit mereka
  - Terima/tolak aplikasi
  - Lihat detail aplikasi
- ✅ **Peserta Aktif (👥)**: Monitor peserta aktif di unit mereka
  - Lihat progress dan pembimbing
  - Filter by unit
- ✅ **Evaluasi (⭐)**: Lihat evaluasi di unit mereka
  - View evaluation details
- ✅ **Mahasiswa (🎓)**: Lihat mahasiswa yang apply di unit mereka
  - Edit data mahasiswa
- ✅ **Laporan (📊)**: Lihat laporan unit mereka saja

**Navigasi Sidebar:**
- 📊 Dashboard
- 💼 Lowongan
- 📝 Pendaftaran
- 👥 Peserta Aktif
- ⭐ Evaluasi
- 🎓 Mahasiswa
- 📊 Laporan

---

## 📍 ADMIN ESELON 3 (Admin Lokal/Bidang)
### Email: `admin3@esdm.gov.id` | Password: `password`

**Fungsi & Akses:**
- ✅ **Dashboard**: Lihat overview bidang mereka
- ✅ **Lowongan (💼)**: Kelola lowongan bidang mereka
  - **Create** lowongan baru ➕
  - **Edit** lowongan milik mereka
  - **Delete** lowongan (jika belum ada pendaftar)
  - **Publish** ke status published
  - Lihat aplikasi masuk
- ✅ **Pendaftaran (📝)**: Terima/tolak aplikasi lowongan mereka
  - Filter aplikasi by bidang
  - Approve accepted candidates
  - Send rejection notices
- ✅ **Peserta Aktif (👥)**: Monitor peserta dari lowongan mereka
  - Lihat progress
  - Assign pembimbing
- ✅ **Evaluasi (⭐)**: Lihat evaluasi peserta dari lowongan mereka
- ✅ **Mahasiswa (🎓)**: Edit data mahasiswa yang apply
- ✅ **Laporan (📊)**: Lihat laporan bidang mereka

**Navigasi Sidebar:**
- 📊 Dashboard
- 💼 Lowongan (CAN CREATE, EDIT, DELETE)
- 📝 Pendaftaran
- 👥 Peserta Aktif
- ⭐ Evaluasi
- 🎓 Mahasiswa
- 📊 Laporan

---

## 👨‍🏫 PEMBIMBING (Mentor/Advisor)
### Email: `pembimbing@esdm.gov.id` | Password: `password`

**Fungsi & Akses:**
- ✅ **Dashboard**: Lihat overview evaluasi & peserta yang dibimbing
- ✅ **Lowongan (💼)**: Lihat lowongan yang tersedia (read-only)
- ✅ **Peserta Aktif (👥)**: Lihat peserta yang mereka bimbing
  - Lihat detail peserta
  - Track progress
- ✅ **Evaluasi (⭐)**: Kelola evaluasi peserta bimbingan
  - **Create** evaluasi baru ➕
  - **Edit** evaluasi yang mereka buat
  - Input nilai (0-100)
  - Tambah keterangan/catatan
  - Lihat history evaluasi

**Navigasi Sidebar:**
- 📊 Dashboard
- 💼 Lowongan
- 👥 Peserta Aktif
- ⭐ Evaluasi (CAN CREATE, EDIT)

---

## 🎓 MAHASISWA (Student)
### Email: `mahasiswa@university.ac.id` | Password: `password`

**Fungsi & Akses:**
- ✅ **Dashboard**: Lihat overview aplikasi & progress magang
  - Lowongan yang tersedia
  - Aplikasi yang sudah disubmit
  - Magang aktif
- ✅ **Lowongan (💼)**: Browse dan lihat lowongan yang tersedia
  - Filter by posisi, bidang, tunjangan
  - Lihat detail lowongan
  - **Apply untuk lowongan** ➕
- ✅ **Aplikasi Saya (📝)**: Track status aplikasi
  - Lihat semua aplikasi yang disubmit
  - Status: pending, diterima, ditolak
  - Lihat feedback dari admin
- ✅ **Progress (📊)**: Monitor progress magang aktif
  - Lihat durasi magang
  - Lihat pembimbing
  - Lihat progress bar
  - Lihat evaluasi dari pembimbing

**Navigasi Sidebar:**
- 📊 Dashboard
- 💼 Lowongan
- 📝 Aplikasi Saya (Can submit new applications)
- 📊 Progress (Track internship status)

---

## 🔐 Authorization & Business Logic

### Lowongan Management
```
CREATE:      ✅ Admin Eselon 3 only
EDIT:        ✅ Owner (Eselon 3 who created it) only
DELETE:      ✅ Owner + No applicants yet
VIEW ALL:    ✅ Admin Eselon 1
VIEW UNIT:   ✅ Admin Eselon 2 (unit level)
VIEW BIDANG: ✅ Admin Eselon 3 (division level)
PUBLISH:     ✅ Owner
APPLY:       ✅ Mahasiswa only
```

### Pendaftaran Management
```
CREATE:      ✅ Mahasiswa (apply for job)
ACCEPT:      ✅ Admin Eselon 1/2/3
REJECT:      ✅ Admin Eselon 1/2/3
VIEW ALL:    ✅ Admin Eselon 1
VIEW UNIT:   ✅ Admin Eselon 2 (unit level)
VIEW BIDANG: ✅ Admin Eselon 3 (division level)
VIEW OWN:    ✅ Mahasiswa (applicant)
```

### Evaluasi Management
```
CREATE:      ✅ Pembimbing only (for assigned peserta)
EDIT:        ✅ Creator (pembimbing who created it)
DELETE:      ✅ NOT IMPLEMENTED (keep history)
VIEW:        ✅ Pembimbing (own evaluasi) + Admins
```

### Mahasiswa Management
```
CREATE:      ✅ Auto-created with User registration
EDIT:        ✅ Admin Eselon 1/2/3 only
DELETE:      ✅ NOT ALLOWED
VIEW ALL:    ✅ Admin Eselon 1
VIEW UNIT:   ✅ Admin Eselon 2
VIEW BIDANG: ✅ Admin Eselon 3
VIEW OWN:    ✅ Mahasiswa themselves
```

---

## 📋 Role-Based Features Implementation

### 1. Filtering by Role
- Lowongan index filters by eselon level
- Pendaftaran index filters by eselon level
- Peserta aktif index filters by eselon level
- Evaluasi index filters for pembimbing only

### 2. Authorization Checks
- Controller checks role before allowing actions
- Abort 403 with descriptive messages for unauthorized access
- Prevents data access outside user's scope

### 3. Form Availability
- Create buttons only show for authorized roles
- Edit/Delete buttons only show for owners
- Apply button only shows for mahasiswa

### 4. Navigation Visibility
- Sidebar shows different menu items per role
- Active menu item highlighting based on current route
- Role badge shows in navbar

---

## 🔄 Complete Workflows

### Admin Eselon 3: Create & Publish Lowongan
1. Login as admin3@esdm.gov.id
2. Click "💼 Lowongan" in sidebar
3. Click "+ Buat Lowongan Baru" button
4. Fill form (posisi, deskripsi, kuota, persyaratan, tunjangan, durasi, status)
5. Select "published" to make it visible to mahasiswa
6. Submit form
7. Lowongan appears in list and mahasiswa can apply

### Mahasiswa: Search & Apply for Jobs
1. Login as mahasiswa@university.ac.id
2. Click "💼 Lowongan" in sidebar
3. Browse available positions
4. Click "👁️ Lihat Detail" on a job
5. Click "📤 Daftar Sekarang" (Apply button)
6. Fill application form (motivation letter, experience, upload CV)
7. Submit application
8. Track status in "📝 Aplikasi Saya"

### Admin: Accept Application & Activate Peserta
1. Login as admin eselon 3/2/1
2. Click "📝 Pendaftaran" in sidebar
3. Find mahasiswa application
4. Click "👁️ Lihat Detail"
5. Click "✅ Terima" to accept
6. Application status changes to "diterima"
7. Admin can now activate as "Peserta Aktif"

### Pembimbing: Create Evaluasi
1. Login as pembimbing@esdm.gov.id
2. Click "⭐ Evaluasi" in sidebar
3. Find peserta they're mentoring
4. Click "+ Buat Evaluasi Baru"
5. Fill evaluation form (nilai 0-100, keterangan)
6. Submit
7. Mahasiswa can see evaluation in their progress

---

## ✅ Testing Checklist

### Admin Eselon 1
- [ ] Login works
- [ ] Can see all lowongan
- [ ] Can see all pendaftaran
- [ ] Can accept/reject applications
- [ ] Can edit mahasiswa data
- [ ] Can view laporan
- [ ] Can access all menus in sidebar

### Admin Eselon 2
- [ ] Login works
- [ ] Can see unit lowongan only
- [ ] Can see unit pendaftaran only
- [ ] Can accept/reject unit applications
- [ ] Cannot create lowongan
- [ ] Cannot access other units' data

### Admin Eselon 3
- [ ] Login works
- [ ] Can create lowongan ✨
- [ ] Can edit own lowongan
- [ ] Can delete lowongan (no applicants)
- [ ] Can see bidang lowongan only
- [ ] Can accept/reject own bidang applications
- [ ] Cannot see other bidangs' data

### Pembimbing
- [ ] Login works
- [ ] Can create evaluasi
- [ ] Can edit own evaluasi
- [ ] Can only see assigned peserta
- [ ] Cannot see other pembimbing's evaluasi
- [ ] Cannot create lowongan/pendaftaran

### Mahasiswa
- [ ] Login works
- [ ] Can see lowongan
- [ ] Can apply for lowongan
- [ ] Can see own applications status
- [ ] Can see progress of active internship
- [ ] Cannot create/edit lowongan
- [ ] Cannot see other mahasiswa's applications

---

## 🚀 Key Implementation Notes

### Authorization Pattern
All controllers use **role-based checks** instead of Spatie Permissions for simplicity:

```php
$pegawai = auth()->user()->pegawai;
$isMahasiswa = auth()->user()->mahasiswa;

if ($pegawai && $pegawai->role === 'admin_eselon3') {
    // Allow action
} else {
    abort(403, 'Unauthorized');
}
```

### Filtering Pattern
Queries are filtered based on user's organizational level:

```php
if ($pegawai->role === 'admin_eselon3') {
    $query->where('eselon3_id', $pegawai->eselon3_id);
} elseif ($pegawai->role === 'admin_eselon2') {
    $query->whereHas('eselon3', fn($q) => $q->where('eselon2_id', $pegawai->eselon2_id));
}
```

### Navigation System
Sidebar visibility is controlled in `resources/views/layouts/app.blade.php`:

```blade
@if($userRole === 'admin_eselon1' || $userRole === 'admin_eselon2' || $userRole === 'admin_eselon3')
    <!-- Admin menus -->
@elseif($userRole === 'pembimbing')
    <!-- Pembimbing menus -->
@elseif($isMahasiswa)
    <!-- Mahasiswa menus -->
@endif
```

---

## 📞 Support & Next Steps

Jika ada fitur yang belum berfungsi atau butuh improvement:

1. **Test setiap role** menggunakan test accounts
2. **Report bugs** dengan detail mengenai role dan action yang dilakukan
3. **Request features** untuk enhancement sistem

Sistem siap untuk **production testing** dengan role-based access yang lengkap! 🎉
