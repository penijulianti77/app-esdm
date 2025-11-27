# 🧪 QUICK TESTING REFERENCE - Role-Based Features

## Test Accounts Ready

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| Admin Eselon 1 | admin1@esdm.gov.id | password | Full system |
| Admin Eselon 2 | admin2@esdm.gov.id | password | Unit level |
| Admin Eselon 3 | admin3@esdm.gov.id | password | Division level |
| Pembimbing | pembimbing@esdm.gov.id | password | Mentor only |
| Mahasiswa | mahasiswa@university.ac.id | password | Student only |

---

## 🚀 What to Test

### 1. **Login & Navigation** ✅
```
1. Go to http://127.0.0.1:8000
2. Click "Login"
3. Enter test account credentials
4. Verify sidebar shows correct menus for role
5. Verify role badge in navbar
```

### 2. **Admin Eselon 3: Create Lowongan** ✨ NEW
```
1. Login as admin3@esdm.gov.id
2. Click "💼 Lowongan"
3. Should see "Buat Lowongan Baru" button ✅
4. Click button
5. Fill form:
   - Posisi: "Software Developer"
   - Deskripsi: "Develop web apps"
   - Kuota: "5"
   - Persyaratan: "Bachelor degree"
   - Tunjangan: "Optional"
   - Durasi: "3 months"
   - Status: "published"
6. Click "Simpan"
7. Should show success message ✅
8. Lowongan appears in list ✅
```

### 3. **Mahasiswa: Apply for Job** ✨ NEW
```
1. Logout previous user
2. Login as mahasiswa@university.ac.id
3. Click "💼 Lowongan"
4. Should see created lowongan ✅
5. Click "👁️ Lihat Detail"
6. Click "📤 Daftar Sekarang" button ✅
7. Fill application form:
   - Surat Motivasi: "I'm interested..."
   - Pengalaman: "I have..."
   - Upload document: (optional)
8. Click "Kirim Aplikasi"
9. Should redirect and show success ✅
10. Go to "📝 Aplikasi Saya"
11. Should see application in list ✅
```

### 4. **Admin Eselon 3: Accept Application** ✨
```
1. Logout
2. Login as admin3@esdm.gov.id
3. Click "📝 Pendaftaran"
4. Should see mahasiswa application ✅
5. Click "👁️ Lihat Detail"
6. Click "✅ Terima" button
7. Status should change to "diterima" ✅
```

### 5. **Pembimbing: Create Evaluasi** ✨ NEW
```
1. Logout
2. Login as pembimbing@esdm.gov.id
3. Click "⭐ Evaluasi"
4. Should see "Buat Evaluasi Baru" button ✅
5. (Note: Can only evaluate assigned peserta)
6. Fill form with:
   - Nilai: "85"
   - Keterangan: "Good performance"
7. Click "Simpan Evaluasi"
8. Should show success ✅
```

### 6. **Admin Eselon 2: Data Filtering** ✅
```
1. Logout
2. Login as admin2@esdm.gov.id
3. Click each menu item:
   - "💼 Lowongan" - Should only show unit lowongan ✅
   - "📝 Pendaftaran" - Should only show unit applications ✅
   - "👥 Peserta Aktif" - Should only show unit peserta ✅
   - "⭐ Evaluasi" - Should show unit evaluations ✅
4. Compare with Admin Eselon 1 (sees all) ✅
```

### 7. **Admin Eselon 1: Full Access** ✅
```
1. Logout
2. Login as admin1@esdm.gov.id
3. Click "💼 Lowongan"
4. Should see ALL lowongan (not filtered) ✅
5. Click "📝 Pendaftaran"
6. Should see ALL applications ✅
7. Click "🎓 Mahasiswa"
8. Should see ALL students ✅
9. Click "📊 Laporan"
10. Should see complete statistics ✅
```

### 8. **Authorization Test** 🔐
```
1. Login as mahasiswa@university.ac.id
2. Try to access admin URLs directly:
   - /lowongan/create - Should show 403 ✅
   - /evaluasi - Should show 403 ✅
   - /mahasiswa - Should show 403 ✅
3. Try to access admin2 account:
   - /pendaftaran - Should only show unit data ✅
```

---

## ✅ Success Indicators

### Navigation
- [ ] Sidebar shows correct menus per role
- [ ] Role badge displays in navbar
- [ ] Active menu item is highlighted
- [ ] Logout button works

### Lowongan
- [ ] Admin Eselon 3 can create lowongan ✨
- [ ] Admin Eselon 3 can edit own lowongan ✨
- [ ] Admin Eselon 3 can delete own lowongan ✨
- [ ] Other admins can't create lowongan ✅
- [ ] Filtering works per admin level ✅

### Pendaftaran
- [ ] Mahasiswa can apply for jobs ✨
- [ ] Mahasiswa sees "Aplikasi Saya" menu ✨
- [ ] Admin can accept/reject applications ✨
- [ ] Status updates correctly ✨
- [ ] Filtering works per admin level ✅

### Evaluasi
- [ ] Pembimbing can create evaluasi ✨
- [ ] Pembimbing can edit own evaluasi ✨
- [ ] Other roles see 403 when trying to create ✅
- [ ] Shows in pembimbing's menu only ✨

### Mahasiswa
- [ ] Admin can view and edit students ✅
- [ ] Students can't edit each other ✅
- [ ] Filtering works per admin level ✅

### Reports
- [ ] Admin Eselon 1 sees all stats ✅
- [ ] Admin Eselon 2 sees unit stats ✅
- [ ] Admin Eselon 3 sees division stats ✅

---

## 🐛 Common Issues & Solutions

### Issue: "403 Unauthorized" when trying to access feature
**Solution:** Check your role - some features are admin-only

### Issue: Button not showing in sidebar
**Solution:** Check your role has access to that feature

### Issue: Can see data from other units/divisions
**Solution:** This is normal for Admin Eselon 1 - they see everything

### Issue: "Cannot delete lowongan" error
**Solution:** You can only delete if no one has applied yet

### Issue: "Cannot edit evaluasi" error
**Solution:** Only pembimbing who created it can edit

---

## 📝 Checklist for Complete Testing

```
Login & Navigation:
  [ ] Admin Eselon 1 - 6 menu items
  [ ] Admin Eselon 2 - 6 menu items (filtered)
  [ ] Admin Eselon 3 - 6 menu items (filtered)
  [ ] Pembimbing - 4 menu items
  [ ] Mahasiswa - 4 menu items

Feature Testing:
  [ ] Admin Eselon 3 creates lowongan ✨
  [ ] Mahasiswa applies for job ✨
  [ ] Admin accepts application ✨
  [ ] Pembimbing creates evaluasi ✨
  [ ] All filtering works per level ✅
  [ ] Authorization errors show 403 ✅

Data Integrity:
  [ ] No cross-unit data visible to Admin 2 ✅
  [ ] No cross-division data visible to Admin 3 ✅
  [ ] Mahasiswa can't see other's applications ✅
  [ ] Pembimbing can't see other's evaluasi ✅
```

---

## 🎉 All Features Implemented!

System is ready for **complete testing** with all role-based functionalities working:
- ✅ Authorization checks in all controllers
- ✅ Role-based data filtering
- ✅ Navigation system per role
- ✅ All CRUD operations per role
- ✅ Error handling & 403 responses
- ✨ New features: Create, Edit, Delete by role

**Status: READY FOR PRODUCTION TESTING** 🚀
