# 🧪 PANDUAN TESTING SISTEM SIM2

## ✅ Status Perbaikan Navigasi Welcome Page
- ✅ Navigasi awal TIDAK menampilkan Dashboard untuk user belum login
- ✅ Hanya menampilkan **Login** dan **Register** 
- ✅ Jika user sudah login, akan menampilkan **Dashboard**
- ✅ UI modern dengan gradient blue-purple

---

## 🔐 5 Akun Test yang Tersedia

| Email | Password | Role | Menu | Keterangan |
|-------|----------|------|------|-----------|
| **admin1@esdm.gov.id** | password | Admin Eselon 1 | 6+ menu items | Full akses semua fitur |
| **admin2@esdm.gov.id** | password | Admin Eselon 2 | 6 menu items (filtered) | Akses data unit saja |
| **admin3@esdm.gov.id** | password | Admin Eselon 3 | 6 menu items (filtered) | Akses data divisi + buat lowongan |
| **pembimbing@esdm.gov.id** | password | Pembimbing | 4 menu items | Lihat peserta + buat evaluasi |
| **mahasiswa@esdm.gov.id** | password | Mahasiswa | 4 menu items | Cari lowongan + apply |

---

## 🚀 Cara Testing

### 1. **Home Page (Welcome Page)**
```
URL: http://127.0.0.1:8000
✅ Tampilkan: Judul "Welcome to ESDM"
✅ Tampilkan: Tombol "Log in" dan "Register" (untuk guest)
❌ JANGAN tampilkan: Tombol "Dashboard"
```

### 2. **Test Login Dengan Semua Akun**

#### Test Admin 1
```
1. Click "Log in"
2. Email: admin1@esdm.gov.id
3. Password: password
4. Klik "Sign in"

✅ Expected Results:
   - Dashboard load tanpa error
   - Badge menunjukkan "Admin Eselon 1"
   - Sidebar menampilkan 6+ menu items
   - Tidak ada error "Profil Belum Dikonfigurasi"
```

#### Test Admin 2
```
1. Logout dulu
2. Click "Log in"
3. Email: admin2@esdm.gov.id
4. Password: password
5. Klik "Sign in"

✅ Expected Results:
   - Dashboard load tanpa error
   - Badge menunjukkan "Admin Eselon 2"
   - Sidebar menampilkan menu (data terfilter per unit)
   - Stats menunjukkan data unit
```

#### Test Admin 3
```
1. Logout dulu
2. Click "Log in"
3. Email: admin3@esdm.gov.id
4. Password: password
5. Klik "Sign in"

✅ Expected Results:
   - Dashboard load tanpa error
   - Badge menunjukkan "Admin Eselon 3"
   - Sidebar ada tombol "Buat Lowongan Baru"
   - Bisa akses create lowongan
```

#### Test Pembimbing
```
1. Logout dulu
2. Click "Log in"
3. Email: pembimbing@esdm.gov.id
4. Password: password
5. Klik "Sign in"

✅ Expected Results:
   - Dashboard load tanpa error
   - Badge menunjukkan "Pembimbing"
   - Sidebar menampilkan 4 menu items (simplified)
   - Ada menu "Evaluasi" untuk buat evaluasi
```

#### Test Mahasiswa
```
1. Logout dulu
2. Click "Log in"
3. Email: mahasiswa@esdm.gov.id
4. Password: password
5. Klik "Sign in"

✅ Expected Results:
   - Dashboard load tanpa error
   - Badge menunjukkan "Mahasiswa"
   - Sidebar menampilkan 4 menu items
   - Ada menu "Lowongan" untuk cari lowongan
   - Ada menu "Aplikasi Saya" untuk lihat aplikasi
```

---

## 🔍 Checklist Error Detection

### Saat Login:
- ❌ JANGAN ada error "Profil Belum Dikonfigurasi"
- ❌ JANGAN ada error "Trying to get property"
- ❌ JANGAN ada error "Call to undefined method"
- ✅ Harus ada role badge di navbar
- ✅ Harus ada sidebar dengan menu items

### Saat Akses Feature:
- ✅ Admin 3 bisa buka `/lowongan/create`
- ✅ Pembimbing bisa buka `/evaluasi`
- ✅ Mahasiswa bisa lihat lowongan
- ❌ Pembimbing tidak boleh buka `/lowongan/create` (403 Forbidden)
- ❌ Mahasiswa tidak boleh buka `/lowongan/create` (403 Forbidden)

### Sidebar Menu Visibility:
```
Admin Eselon 1/2/3:
  ✅ Dashboard
  ✅ Lowongan
  ✅ Pendaftaran
  ✅ Peserta Aktif
  ✅ Evaluasi
  ✅ Mahasiswa
  ✅ Laporan

Pembimbing:
  ✅ Dashboard
  ✅ Lowongan (view only)
  ✅ Peserta Aktif
  ✅ Evaluasi (create/edit)
  ❌ Mahasiswa (hidden)
  ❌ Laporan (hidden)

Mahasiswa:
  ✅ Dashboard
  ✅ Lowongan (view only)
  ✅ Aplikasi Saya
  ✅ Progress
  ❌ Pendaftaran (hidden)
  ❌ Peserta Aktif (hidden)
  ❌ Evaluasi (hidden)
```

---

## 📝 Test Results Template

Gunakan format ini untuk dokumentasi testing:

```
Test Date: __________
Tester: __________

[ ] Home Page - Login/Register buttons tampil (bukan Dashboard)
[ ] Admin 1 - Login & Dashboard
[ ] Admin 2 - Login & Dashboard
[ ] Admin 3 - Login & Dashboard + Lowongan access
[ ] Pembimbing - Login & Dashboard + Evaluasi access
[ ] Mahasiswa - Login & Dashboard + Lowongan/Apply access

Errors Found:
- ________
- ________

Status: ✅ PASS / ❌ FAIL
```

---

## 🔧 Jika Ada Error

### Error: "Profil Belum Dikonfigurasi"
```
Cause: User tidak punya pegawai/mahasiswa record
Fix: Database sudah diseed, jadi ini TIDAK seharusnya terjadi
Action: Jalankan `php artisan migrate:fresh --seed`
```

### Error: "Trying to get property of non-object"
```
Cause: Relationship tidak ada atau return null
Fix: Sudah diperbaiki di DashboardController dengan optional()
Status: ✅ Fixed
```

### Error: "Call to undefined method hasRole"
```
Cause: Menggunakan Spatie Permission yang tidak ada
Fix: Ganti dengan direct role checking via pegawai->role
Status: ✅ Fixed (already fixed in controllers)
```

### Error: Button "Buat Lowongan" tidak muncul
```
Cause: Cache tidak clear
Fix: Jalankan:
  php artisan config:clear
  php artisan cache:clear
  php artisan view:clear
```

---

## ✨ Fitur yang Sudah Siap

### Admin Eselon 3 ✨
- ✅ Buat Lowongan
- ✅ Edit Lowongan Sendiri
- ✅ Delete Lowongan (jika belum ada pendaftar)
- ✅ Lihat Pendaftaran yang Masuk

### Pembimbing ✨
- ✅ Lihat Peserta Aktif yang Dibimbing
- ✅ Buat Evaluasi Bulanan/Akhir
- ✅ Edit Evaluasi Sendiri

### Mahasiswa ✨
- ✅ Lihat Lowongan Tersedia
- ✅ Apply untuk Lowongan
- ✅ Lihat Status Aplikasi
- ✅ Lihat Progress Magang

---

## 📞 Database Reset Jika Diperlukan

Jika ada data yang salah atau ingin reset:

```bash
cd c:\Users\Lenovo V14\Documents\projek\sim2

# Reset database dengan fresh data
php artisan migrate:fresh --seed

# Clear semua cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Optimize
php artisan optimize
```

Setelah itu, semua 5 akun test siap digunakan.

---

## 🎯 Kesimpulan

✅ **Sistem Status: READY FOR TESTING**

- ✅ Welcome page sudah benar (tanpa Dashboard button)
- ✅ Login/Register pages modern dengan UI bagus
- ✅ 5 test accounts dengan role berbeda
- ✅ Dashboard role-based (berbeda tampilan per role)
- ✅ Sidebar menu dinamis per role
- ✅ Authorization checks di setiap controller
- ✅ No critical errors (all fixed)

**Siap untuk di-test oleh user! 🚀**
