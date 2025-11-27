# ✅ SISTEM SIAP UNTUK TESTING

Database telah di-reset dan di-seed dengan data yang lengkap dan benar. Semua relationships sudah ter-establish dengan baik.

## 📊 Test Data Yang Telah Dibuat

### 5 User Accounts dengan Data Lengkap:

| No | Email | Password | Role | Pegawai? | Mahasiswa? |
|----|-------|----------|------|----------|-----------|
| 1 | admin1@esdm.gov.id | password | Admin Eselon 1 | ✅ | ❌ |
| 2 | admin2@esdm.gov.id | password | Admin Eselon 2 | ✅ | ❌ |
| 3 | admin3@esdm.gov.id | password | Admin Eselon 3 | ✅ | ❌ |
| 4 | pembimbing@esdm.gov.id | password | Pembimbing | ✅ | ❌ |
| 5 | mahasiswa@esdm.gov.id | password | Mahasiswa | ❌ | ✅ |

### Organizational Structure (Hierarki):
- **Badan Geologi** (Eselon 1)
  - **Pusat Sumber Daya Air Tanah dan Panas Bumi** (Eselon 2)
    - **Divisi Hidrologi dan Geokimia** (Eselon 3)

## 🚀 Langkah-Langkah Testing

### 1. Start Development Server
```bash
php artisan serve
```
Server akan berjalan di: http://localhost:8000

### 2. Login Test untuk Setiap Role

#### Test 1: Admin Eselon 1
- Email: `admin1@esdm.gov.id`
- Password: `password`
- Expected:
  - ✅ Dashboard loads tanpa error "Profil Belum Dikonfigurasi"
  - ✅ Sidebar menampilkan 6 menu items (Dashboard, Lowongan, Pendaftaran, Peserta Aktif, Evaluasi, Mahasiswa, Laporan)
  - ✅ Dashboard menampilkan statistik SEMUA data (full access)
  - ✅ Dapat melihat ALL lowongan, ALL pendaftaran, ALL peserta aktif

#### Test 2: Admin Eselon 2  
- Email: `admin2@esdm.gov.id`
- Password: `password`
- Expected:
  - ✅ Dashboard loads tanpa error
  - ✅ Sidebar menampilkan 6 menu items
  - ✅ Dashboard statistik filtered untuk UNIT level (data yang relevan dengan eselon2_id user)
  - ✅ Lowongan list menampilkan hanya lowongan di unit ini
  - ✅ Pendaftaran list menampilkan hanya pendaftaran dari lowongan unit ini

#### Test 3: Admin Eselon 3
- Email: `admin3@esdm.gov.id`
- Password: `password`
- Expected:
  - ✅ Dashboard loads tanpa error
  - ✅ Sidebar menampilkan 6 menu items
  - ✅ Dashboard statistik filtered untuk DIVISION level
  - ✅ **PENTING**: Ada tombol "Buat Lowongan Baru" di halaman Lowongan
  - ✅ Dapat membuat, edit, delete lowongan
  - ✅ Lowongan list menampilkan hanya lowongan di divisi ini

#### Test 4: Pembimbing
- Email: `pembimbing@esdm.gov.id`
- Password: `password`
- Expected:
  - ✅ Dashboard loads tanpa error
  - ✅ Sidebar menampilkan 4 menu items (Dashboard, Lowongan, Peserta Aktif, Evaluasi)
  - ✅ Menu "Evaluasi" menampilkan
  - ✅ **PENTING**: Ada tombol "Buat Evaluasi Baru" di halaman Evaluasi
  - ✅ Dapat membuat dan edit evaluasi
  - ✅ Peserta Aktif list hanya menampilkan peserta yang dibimbing

#### Test 5: Mahasiswa
- Email: `mahasiswa@esdm.gov.id`
- Password: `password`
- Expected:
  - ✅ Dashboard loads tanpa error
  - ✅ Sidebar menampilkan 4 menu items (Dashboard, Lowongan, Aplikasi Saya, Progress)
  - ✅ Lowongan list menampilkan semua lowongan (untuk apply)
  - ✅ **PENTING**: Ada tombol "Apply" pada setiap lowongan
  - ✅ Dapat membuat aplikasi (form dengan motivation letter, experience, optional document)
  - ✅ "Aplikasi Saya" menampilkan status aplikasi yang sudah dibuat
  - ✅ "Progress" menampilkan peserta aktif yang sudah accepted

### 3. Role-Based Authorization Testing

#### Akses Tidak Seharusnya Diizinkan (Should Show 403 Error):

1. **Mahasiswa mencoba akses /lowongan/create**
   - Expected: 403 Forbidden dengan pesan "Hanya Admin Eselon 3..."

2. **Mahasiswa mencoba akses /evaluasi**
   - Expected: 403 Forbidden dengan pesan "Hanya Pembimbing..."

3. **Mahasiswa mencoba akses /mahasiswa (admin panel)**
   - Expected: 403 Forbidden atau redirect ke dashboard

4. **Pembimbing mencoba create lowongan**
   - Expected: 403 Forbidden dengan pesan "Hanya Admin Eselon 3..."

5. **Pembimbing mencoba access pendaftaran (approval)**
   - Expected: 403 Forbidden (hanya admin eselon 1/2/3 yang bisa approve)

### 4. Feature-Specific Testing

#### Admin Eselon 3: Create Lowongan
1. Login sebagai admin3@esdm.gov.id
2. Navigate ke "Lowongan" menu
3. Click "Buat Lowongan Baru"
4. Fill form dengan:
   - Posisi: "Intern Hidrologi"
   - Deskripsi: "Magang di bidang hidrologi"
   - Kuota: 5
   - Submit
5. Expected: ✅ Lowongan berhasil dibuat dengan status dan ditampilkan di list

#### Pembimbing: Create Evaluasi
1. Login sebagai pembimbing@esdm.gov.id
2. Navigate ke "Evaluasi" menu
3. Click "Buat Evaluasi Baru"
4. Select peserta (jika ada yang sudah terassign)
5. Fill form dengan:
   - Nilai: 85
   - Keterangan: "Kinerja sangat baik"
   - Submit
6. Expected: ✅ Evaluasi berhasil dibuat dan terlihat di list

#### Mahasiswa: Apply for Job
1. Login sebagai mahasiswa@esdm.gov.id
2. Navigate ke "Lowongan" menu
3. Click "Apply" pada salah satu lowongan
4. Fill form dengan:
   - Motivation Letter: "Saya tertarik karena..."
   - Experience: "Saya sudah berpengalaman dalam..."
   - Optional Document: (bisa kosong atau upload file)
   - Submit
5. Expected: ✅ Aplikasi berhasil dibuat
6. Go to "Aplikasi Saya" → Aplikasi muncul dengan status "submitted"

#### Admin: Accept/Reject Pendaftaran
1. Login sebagai admin1@esdm.gov.id (atau admin2/admin3)
2. Navigate ke "Pendaftaran" menu
3. Lihat list aplikasi dari mahasiswa
4. Click pada aplikasi → "Terima" atau "Tolak"
5. Expected: ✅ Status berubah menjadi "diterima" atau "ditolak"

### 5. Data Filtering Testing

#### Test Admin E2 Data Filter:
1. Login sebagai admin2@esdm.gov.id
2. Go to "Lowongan"
3. Verify: Hanya menampilkan lowongan di Eselon 2 ini (unit level)
4. Go to "Pendaftaran"
5. Verify: Hanya menampilkan pendaftaran dari lowongan di unit ini

#### Test Admin E3 Data Filter:
1. Login sebagai admin3@esdm.gov.id
2. Go to "Lowongan"
3. Verify: Hanya menampilkan lowongan di Eselon 3 ini (division level)
4. Go to "Peserta Aktif"
5. Verify: Hanya menampilkan peserta dari lowongan di divisi ini

#### Test Pembimbing Data Filter:
1. Login sebagai pembimbing@esdm.gov.id
2. Go to "Peserta Aktif"
3. Verify: Hanya menampilkan peserta yang di-assign ke pembimbing ini

## ✅ Checklist: Apa yang Harus Bekerja

### Database & Relationships
- [x] 5 Users ter-create dengan email_verified_at = now()
- [x] 4 Pegawai linked ke User via user_id
- [x] 1 Mahasiswa linked ke User via user_id
- [x] Eselon1, Eselon2, Eselon3 hierarchy ter-create
- [x] User model punya pegawai() dan mahasiswa() relationships

### Authentication
- [ ] Semua 5 akun bisa login
- [ ] Email verified status memungkinkan akses ke features
- [ ] Fortify authentication berfungsi dengan baik

### Authorization & Features
- [ ] Admin E1: Akses penuh ke semua data
- [ ] Admin E2: Akses filtered (unit level)
- [ ] Admin E3: Akses filtered (division level) + CREATE lowongan
- [ ] Pembimbing: CREATE evaluasi, filter peserta
- [ ] Mahasiswa: APPLY lowongan, lihat status aplikasi
- [ ] Role-based menu di sidebar menampilkan benar

### Data Access
- [ ] Dashboard controller mengakses pegawai relationship tanpa error
- [ ] Controllers bisa check role via `auth()->user()->pegawai->role`
- [ ] Data filtering bekerja berdasarkan organizational hierarchy

### Error Handling
- [ ] 403 errors tampil ketika user tidak authorized
- [ ] Pesan error deskriptif dan helpful
- [ ] Tidak ada "Profil Belum Dikonfigurasi" error (sudah fixed!)

## 📝 Catatan Penting

1. **Password untuk semua akun**: `password`
2. **Database**: SQLite (file: database/database.sqlite)
3. **User Model Relations**: 
   - Pegawai: hasOne relationship (untuk staff)
   - Mahasiswa: hasOne relationship (untuk students)
4. **Authorization Pattern**: Check `auth()->user()->pegawai->role` atau `auth()->user()->mahasiswa`
5. **Data Structure**: Pegawai menyimpan eselon1_id, eselon2_id, eselon3_id untuk hierarchical filtering

## 🔧 Troubleshooting

Jika masih ada error saat testing:

1. **"Profil Belum Dikonfigurasi" error**
   - Check: User relationships di User model ✅ (sudah fixed)
   - Check: user_id di pegawai/mahasiswa table terisi dengan benar ✅ (sudah fixed)

2. **Menu tidak muncul di sidebar**
   - Check: Role detection di layout: `auth()->user()->pegawai?->role ?? (auth()->user()->mahasiswa ? 'mahasiswa' : null)`
   - User harus punya either pegawai or mahasiswa relationship

3. **Data tidak ter-filter berdasarkan role**
   - Check: Controller index() method punya role-based filtering
   - Check: User's pegawai punya eselon1_id, eselon2_id, eselon3_id yang benar

4. **403 Forbidden errors tidak konsisten**
   - Check: Authorization checks di controller methods
   - Check: Method names dan class references benar

## 🚀 Setelah Testing

Jika semua test pass:
1. ✅ System ready untuk production
2. ✅ Data relationships bekerja dengan baik
3. ✅ Authorization dan filtering implemented
4. ✅ Features per role fully functional

Jika ada masalah:
1. Check error messages di Laravel logs: `storage/logs/`
2. Verify migrations dan seeder sudah berjalan benar
3. Check relationship configuration di models
4. Verify authorization logic di controllers

---

**Status**: ✅ READY FOR TESTING  
**Last Updated**: 2025-11-14  
**Database**: Fresh seed dengan test data lengkap  
**All Relationships**: ✅ Verified working in Tinker
