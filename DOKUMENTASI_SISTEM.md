# SISTEM INFORMASI MANAJEMEN PENDAFTARAN MAGANG
## Kementerian Energi dan Sumber Daya Mineral (ESDM) - Badan Geologi

---

## 📋 DAFTAR ISI
1. [Pengenalan Sistem](#pengenalan-sistem)
2. [Tujuan dan Manfaat](#tujuan-dan-manfaat)
3. [Entity Relationship Diagram (ERD)](#entity-relationship-diagram)
4. [Flowchart Proses](#flowchart-proses)
5. [Role dan Akses Pengguna](#role-dan-akses-pengguna)
6. [Deskripsi Tabel Database](#deskripsi-tabel-database)
7. [Alur Proses Bisnis](#alur-proses-bisnis)
8. [Fitur Notifikasi Email](#fitur-notifikasi-email)
9. [Dashboard dan Laporan](#dashboard-dan-laporan)

---

## 🎯 PENGENALAN SISTEM

Sistem Informasi Manajemen Pendaftaran Magang adalah platform terpadu yang memfasilitasi proses penerimaan magang di Kementerian ESDM. Sistem ini dirancang untuk meningkatkan transparansi, efisiensi, dan profesionalisme dalam mengelola program magang.

### Komponen Utama:
- ✅ Manajemen Struktur Organisasi (Eselon 1, 2, 3)
- ✅ Workflow Lowongan Magang (Request → Verifikasi → Approve → Tayang)
- ✅ Manajemen Pendaftar (Registrasi, Upload Dokumen, Status)
- ✅ Proses Seleksi dan Approval
- ✅ Manajemen Periode Magang dan Pembimbing
- ✅ Notifikasi Email Otomatis
- ✅ Dashboard & Laporan Komprehensif

---

## 📊 TUJUAN DAN MANFAAT

### Tujuan:
1. Mengotomatisasi proses penerimaan magang dari awal hingga akhir
2. Meningkatkan transparansi dalam setiap tahap seleksi
3. Mengurangi waktu pemrosesan dan administrasi manual
4. Memastikan keadilan dan konsistensi dalam seleksi
5. Menyediakan data terintegrasi untuk pelaporan

### Manfaat:
- **Untuk Institusi**: Manajemen peserta lebih efisien, laporan real-time, tracking status clear
- **Untuk Mahasiswa**: Transparansi proses, notifikasi cepat, tracking status aplikasi
- **Untuk Admin**: Dashboard operasional, otomasi workflow, pengurangan beban manual
- **Untuk Pembimbing**: Daftar peserta yang jelas, evaluasi terstruktur

---

## 📐 ENTITY RELATIONSHIP DIAGRAM

```
┌─────────────────────────────────────────────────────────────────┐
│                    STRUKTUR ORGANISASI                          │
└─────────────────────────────────────────────────────────────────┘

        ┌──────────────┐
        │  Eselon1     │ (Badan Geologi)
        ├──────────────┤
        │ id (PK)      │
        │ nama         │
        │ kode_badan   │
        │ kepala_badan │
        │ alamat       │
        └──────────────┘
              │ 1
              │
              │ n
        ┌──────────────┐
        │  Eselon2     │ (PSDMBP, BPK, etc)
        ├──────────────┤
        │ id (PK)      │
        │ nama         │ 
        │ eselon1_id(FK)
        │ kepala_unit  │
        │ alamat       │
        └──────────────┘
              │ 1
              │
              │ n
        ┌──────────────┐
        │  Eselon3     │ (Bidang/Bagian/Subbagian)
        ├──────────────┤
        │ id (PK)      │
        │ nama         │
        │ eselon2_id(FK)
        │ kepala_unit  │
        │ alamat       │
        └──────────────┘
              │ 1
              │
              │ n
        ┌──────────────┐
        │  Pegawai     │
        ├──────────────┤
        │ id (PK)      │
        │ nama         │
        │ nip          │
        │ email        │
        │ no_telp      │
        │ eselon1_id(FK)
        │ eselon2_id(FK)
        │ eselon3_id(FK)
        │ role         │
        │ status       │
        └──────────────┘


┌─────────────────────────────────────────────────────────────────┐
│                  MANAJEMEN LOWONGAN MAGANG                       │
└─────────────────────────────────────────────────────────────────┘

        ┌──────────────┐
        │  Lowongan    │
        ├──────────────┤
        │ id (PK)      │
        │ judul        │
        │ deskripsi    │
        │ kuota        │
        │ kualifikasi  │
        │ status       │◄─── draft, verified, approved, rejected, published
        │ eselon3_id(FK)
        │ created_by(FK)│
        │ tanggal_mulai│
        │ tanggal_selesai
        │ created_at   │
        │ updated_at   │
        └──────────────┘
              │ 1
              │
              │ n
        ┌──────────────┐
        │ Pendaftaran  │
        ├──────────────┤
        │ id (PK)      │
        │ mahasiswa_id(FK)
        │ lowongan_id(FK)
        │ status       │◄─── submitted, accepted, rejected
        │ tanggal_daftar
        │ dokumen_surat│
        │ catatan      │
        └──────────────┘
              │ 1
              │
              │ n
        ┌──────────────┐
        │ PesertaAktif │
        ├──────────────┤
        │ id (PK)      │
        │ pendaftaran_id(FK)
        │ pembimbing_id(FK)
        │ periode_mulai│
        │ periode_selesai
        │ status       │◄─── aktif, selesai, batal
        │ created_at   │
        └──────────────┘


┌─────────────────────────────────────────────────────────────────┐
│                    MANAJEMEN MAHASISWA                           │
└─────────────────────────────────────────────────────────────────┘

        ┌──────────────┐
        │  Mahasiswa   │
        ├──────────────┤
        │ id (PK)      │
        │ nama         │
        │ nim          │
        │ email        │
        │ no_telp      │
        │ institusi_asal
        │ jurusan      │
        │ dokumen_surat│
        │ user_id(FK)  │
        │ status       │
        └──────────────┘

        ┌──────────────┐
        │  User        │ (dari table users Laravel)
        ├──────────────┤
        │ id (PK)      │
        │ name         │
        │ email        │
        │ password     │
        │ role         │◄─── mahasiswa, admin_eselon3, admin_eselon2, pembimbing
        │ created_at   │
        └──────────────┘
```

---

## 🔄 FLOWCHART PROSES

### 1️⃣ FLOWCHART: PEMBUATAN DAN APPROVAL LOWONGAN

```
┌────────────────────────────────────────────────────────────────┐
│          PROSES BUAT & APPROVAL LOWONGAN MAGANG                │
└────────────────────────────────────────────────────────────────┘

          KETUA URUSAN / BIDANG (Eselon 3)
                    │
                    ▼
         [Buka Form Buat Lowongan]
                    │
      ┌─────────────────────────────┐
      │ Input Data Lowongan:        │
      │ - Judul Lowongan           │
      │ - Deskripsi Tugas          │
      │ - Kuota Peserta            │
      │ - Kualifikasi & Syarat     │
      │ - Tanggal Mulai & Selesai  │
      │ - Dokumen Persyaratan      │
      └─────────────────────────────┘
                    │
                    ▼
         Status: DRAFT (Simpan)
                    │
                    ▼
        ADMIN ESELON 3 (Verifikasi)
                    │
                    ▼
        [Review Kelengkapan Data]
                    │
        ┌───────────┴───────────┐
        │                       │
       Ya                      Tidak
        │                       │
        ▼                       ▼
   Status:              Status: REJECTED
   VERIFIED            [Kembali ke Pembuat]
        │                       │
        │◄──────────────────────┘
        │
        ▼
    ADMIN ESELON 2
   (Kepala Unit/Seksi)
        │
        ▼
   [Review & Approval]
        │
    ┌───┴───┐
   Ya      Tidak
    │       │
    ▼       ▼
  APPROVED REJECTED
    │       │
    └───┬───┘
        │
        ▼
[Notifikasi via Email]
        │
        ▼
  PUBLISHED
    │
    ▼
[Lowongan Tayang di Portal]
```

### 2️⃣ FLOWCHART: PENDAFTARAN MAHASISWA

```
┌────────────────────────────────────────────────────────────────┐
│          PROSES PENDAFTARAN & SELEKSI MAHASISWA                │
└────────────────────────────────────────────────────────────────┘

             MAHASISWA / CALON PESERTA
                    │
    ┌───────────────┴───────────────┐
    │                               │
   Belum ada akun               Sudah punya akun
    │                               │
    ▼                               │
[Register Akun]                     │
  - Nama                            │
  - Email                           │
  - Password                        │
  - No Telp                         │
  - Institusi & Jurusan             │
    │                               │
    └───────────────┬───────────────┘
                    ▼
            [Login Sistem]
                    │
                    ▼
         [Lihat Daftar Lowongan]
                    │
                    ▼
          [Pilih & Apply Lowongan]
                    │
      ┌─────────────────────────────┐
      │ Upload Dokumen:             │
      │ - Surat Permohonan          │
      │ - CV / Resume               │
      │ - Surat Rekomendasi (opsional)
      │ - Dokumen Lainnya           │
      └─────────────────────────────┘
                    │
                    ▼
         Status: SUBMITTED
                    │
                    ▼
         [Notifikasi Email Konfirmasi]
                    │
    ┌───────────────────────────────┐
    │ ADMIN ESELON 3 (Seleksi)      │
    ▼                               │
[Review Dokumen & CV]               │
    │                               │
    ▼                               │
[Interview / Assessment]            │
    │                               │
    ├─────────────┬─────────────┐   │
    │             │             │   │
   DITERIMA   DITUNDA    DITOLAK   │
    │             │             │   │
    ▼             ▼             ▼   │
  ACCEPTED   PENDING       REJECTED │
    │             │             │   │
    │             │             └───┼──► [Kirim Email]
    │             │                 │
    │             └─────────────────┘
    │
    ▼
ADMIN ESELON 2 (Pengaktifan Peserta)
    │
    ├─ Set Periode Magang:
    │   - Tanggal Mulai
    │   - Tanggal Selesai
    │   - Durasi Magang
    │
    ├─ Assign Pembimbing:
    │   - Pilih dari Daftar Pegawai
    │   - Pegawai harus di Eselon 3 sama
    │
    ▼
Status: AKTIF (PesertaAktif)
    │
    ▼
[Kirim Email Notifikasi]
  - Konfirmasi Penerimaan
  - Jadwal Mulai Magang
  - Nama Pembimbing
  - Lokasi/Unit Kerja
    │
    ▼
Mahasiswa Siap Memulai Magang
```

### 3️⃣ FLOWCHART: MONITORING PERIODE MAGANG

```
┌────────────────────────────────────────────────────────────────┐
│          PROSES MONITORING & PELAPORAN MAGANG                  │
└────────────────────────────────────────────────────────────────┘

    PEMBIMBING / PENGUJI
            │
            ├─► [Lihat Daftar Peserta Bimbing]
            │
            ├─► [Input Evaluasi Bulanan]
            │    - Penilaian Kompetensi
            │    - Progress Kerja
            │    - Catatan Khusus
            │
            └─► [Isi Form Evaluasi Akhir]
                 - Nilai Akhir
                 - Rekomendasi
                 - Sertifikat (opsional)

    ADMIN ESELON 3
            │
            ├─► [Monitor Status Peserta Aktif]
            │    - Tanggal Mulai vs Hari Ini
            │    - Jumlah Hari Kerja
            │    - Sisa Hari Magang
            │
            └─► [Notifikasi H-7 Sebelum Selesai]
                 - Email ke Mahasiswa
                 - Email ke Pembimbing
                 - Email ke Admin Eselon 2

    ADMIN ESELON 2
            │
            ├─► [Dashboard Ringkasan]
            │    - Total Lowongan Aktif
            │    - Total Peserta Aktif
            │    - Status Keseluruhan Program
            │
            ├─► [Export Laporan]
            │    - Daftar Peserta Aktif
            │    - Daftar Peserta Selesai
            │    - Daftar Peserta Batal
            │
            └─► [Unduh Laporan PDF]
                 - Sertifikat Peserta
                 - Evaluasi Akhir
                 - Laporan Periode

    ADMIN ESELON 1
            │
            ├─► [Dashboard Pusat]
            │    - Data Semua Lowongan
            │    - Data Semua Peserta
            │    - Statistik Per Unit
            │
            └─► [Export Laporan Komprehensif]
                 - Laporan Tahunan
                 - Analisis Trend
                 - Rekomendasi
```

---

## 👥 ROLE DAN AKSES PENGGUNA

| Role | Deskripsi | Hak Akses |
|------|-----------|-----------|
| **Admin Eselon 1** | Admin Badan Geologi (Pusat) | • Lihat semua lowongan & peserta dari semua unit<br>• Dashboard & laporan komprehensif<br>• Export data<br>• Manajemen user (opsional) |
| **Admin Eselon 2** | Admin Unit/Kepala Seksi | • Approve lowongan dari eselon 3 nya<br>• Set periode magang & assign pembimbing<br>• Dashboard unit<br>• Laporan peserta unit |
| **Admin Eselon 3** | Admin Bidang/Bagian | • Buat & edit draft lowongan<br>• Verifikasi lowongan<br>• Seleksi pendaftar (accept/reject)<br>• Monitor peserta aktif unit |
| **Pembimbing** | Pegawai yang membimbing peserta | • Lihat daftar peserta yang dibimbing<br>• Input evaluasi peserta<br>• Catatan progres |
| **Mahasiswa** | Calon peserta magang | • Register & login<br>• Lihat lowongan yang tersedia<br>• Apply lowongan + upload dokumen<br>• Lihat status aplikasi<br>• Notifikasi via email |
| **Pegawai Biasa** | Pegawai umum (optional) | • Lihat profil sendiri<br>• (tidak ada akses khusus) |

---

## 📊 DESKRIPSI TABEL DATABASE

### 1. Tabel `eselon1`
```
- id (PK, auto increment)
- nama (string, unique) - contoh: Badan Geologi
- kode_badan (string, unique) - contoh: BG-001
- kepala_badan (string) - nama kepala badan
- alamat (text)
- no_telp (string)
- email (string)
- created_at (timestamp)
- updated_at (timestamp)
```

### 2. Tabel `eselon2`
```
- id (PK, auto increment)
- nama (string) - contoh: PSDMBP, BPK
- eselon1_id (FK) - relasi ke eselon1
- kepala_unit (string)
- alamat (text)
- no_telp (string)
- email (string)
- created_at (timestamp)
- updated_at (timestamp)
```

### 3. Tabel `eselon3`
```
- id (PK, auto increment)
- nama (string) - contoh: Bagian Umum, Bidang X
- eselon2_id (FK) - relasi ke eselon2
- kepala_unit (string)
- alamat (text)
- no_telp (string)
- email (string)
- created_at (timestamp)
- updated_at (timestamp)
```

### 4. Tabel `pegawai`
```
- id (PK, auto increment)
- nama (string)
- nip (string, unique)
- email (string, unique)
- no_telp (string)
- eselon1_id (FK)
- eselon2_id (FK)
- eselon3_id (FK)
- role (enum: admin_eselon1, admin_eselon2, admin_eselon3, pembimbing, pegawai)
- status (enum: aktif, nonaktif)
- user_id (FK) - relasi ke users
- created_at (timestamp)
- updated_at (timestamp)
```

### 5. Tabel `lowongan`
```
- id (PK, auto increment)
- judul (string)
- deskripsi (text)
- kuota (integer)
- kualifikasi (text)
- status (enum: draft, verified, approved, rejected, published) - default: draft
- eselon3_id (FK) - pembuat lowongan dari eselon 3 mana
- created_by (FK ke users/pegawai)
- tanggal_mulai (date)
- tanggal_selesai (date)
- dokumen_persyaratan (text) - list dokumen yang diperlukan
- berkas_file (string) - path file jika ada
- catatan_verifikasi (text) - catatan saat verifikasi
- catatan_approval (text) - catatan saat approval
- created_at (timestamp)
- updated_at (timestamp)
```

### 6. Tabel `mahasiswa`
```
- id (PK, auto increment)
- nama (string)
- nim (string, unique)
- email (string, unique)
- no_telp (string)
- institusi_asal (string)
- jurusan (string)
- alamat (text)
- status (enum: aktif, tidak_aktif)
- user_id (FK) - relasi ke users
- created_at (timestamp)
- updated_at (timestamp)
```

### 7. Tabel `pendaftaran`
```
- id (PK, auto increment)
- mahasiswa_id (FK)
- lowongan_id (FK)
- status (enum: submitted, accepted, rejected, withdrawn)
- tanggal_daftar (timestamp)
- dokumen_surat (string) - path file surat permohonan
- dokumen_cv (string) - path file CV
- dokumen_tambahan (string) - path file lainnya
- catatan_seleksi (text) - catatan dari admin saat seleksi
- tanggal_seleksi (timestamp)
- diseleksi_oleh (FK ke pegawai)
- created_at (timestamp)
- updated_at (timestamp)
```

### 8. Tabel `peserta_aktif`
```
- id (PK, auto increment)
- pendaftaran_id (FK) - relasi ke pendaftaran yang accepted
- pembimbing_id (FK) - relasi ke pegawai (pembimbing)
- periode_mulai (date)
- periode_selesai (date)
- status (enum: aktif, selesai, batal)
- catatan_pembatalan (text) - jika ada yang batal
- sertifikat_url (string) - path sertifikat (opsional)
- created_at (timestamp)
- updated_at (timestamp)
```

### 9. Tabel `evaluasi_peserta` (Optional)
```
- id (PK, auto increment)
- peserta_aktif_id (FK)
- pembimbing_id (FK)
- tipe_evaluasi (enum: bulanan, akhir)
- nilai_kompetensi (integer, 1-100)
- nilai_sikap (integer, 1-100)
- nilai_akhir (integer, 1-100)
- catatan (text)
- tanggal_evaluasi (date)
- created_at (timestamp)
- updated_at (timestamp)
```

---

## 🔄 ALUR PROSES BISNIS DETAIL

### FASE 1: PERSIAPAN LOWONGAN

#### Step 1.1: Ketua Urusan Buat Draft Lowongan
- Login dengan role admin_eselon3
- Buka menu "Kelola Lowongan"
- Klik "Buat Lowongan Baru"
- Isi form: judul, deskripsi, kuota, kualifikasi, tgl mulai-selesai
- Upload dokumen persyaratan (jika ada)
- Klik "Simpan Sebagai Draft"
- **Status: DRAFT**

#### Step 1.2: Admin Eselon 3 Verifikasi
- Login dengan role admin_eselon3
- Buka menu "Lowongan Menunggu Verifikasi"
- Review data lowongan
- Jika data lengkap dan sesuai:
  - Klik "Verifikasi"
  - **Status: VERIFIED**
  - Lowongan siap untuk approval
- Jika data tidak lengkap:
  - Klik "Reject"
  - Masukkan catatan perbaikan
  - **Status: REJECTED**
  - Pembuat lowongan bisa edit dan resubmit

#### Step 1.3: Admin Eselon 2 Approval
- Login dengan role admin_eselon2
- Buka menu "Lowongan Menunggu Approval"
- Review dan lakukan approval final
- Jika disetujui:
  - Klik "Approve"
  - **Status: APPROVED**
  - Lowongan dipublikasikan
  - Kirim notifikasi ke pembuat
- Jika tidak disetujui:
  - Klik "Reject"
  - Masukkan alasan
  - **Status: REJECTED**

#### Step 1.4: Publikasi Lowongan
- Lowongan dengan status APPROVED secara otomatis PUBLISHED
- Lowongan muncul di portal untuk calon peserta
- Email notifikasi dikirim ke pembuat

---

### FASE 2: PENDAFTARAN MAHASISWA

#### Step 2.1: Mahasiswa Register
- Buka portal, klik "Daftar Sebagai Peserta Baru"
- Isi form registrasi: nama, nim, email, no telp, institusi, jurusan
- Buat password
- Verifikasi email
- **Account created → Status: aktif**

#### Step 2.2: Mahasiswa Login dan Apply
- Login dengan email & password
- Buka menu "Lowongan Tersedia"
- Filter/Cari lowongan yang diminati
- Klik lowongan → "Apply Sekarang"
- Isi detail aplikasi dan upload dokumen:
  - Surat Permohonan (wajib)
  - CV/Resume (wajib)
  - Surat Rekomendasi (opsional)
  - Dokumen lainnya (opsional)
- Klik "Kirim Aplikasi"
- **Pendaftaran created → Status: SUBMITTED**
- Notifikasi email konfirmasi dikirim ke mahasiswa

#### Step 2.3: Mahasiswa Monitor Status
- Login dan buka "Status Aplikasi Saya"
- Lihat status: submitted, accepted, atau rejected
- Notifikasi email akan dikirim saat ada perubahan status

---

### FASE 3: SELEKSI OLEH ADMIN ESELON 3

#### Step 3.1: Verifikasi Dokumen
- Admin Eselon 3 login
- Buka menu "Aplikasi Masuk" / "Pendaftar"
- Lihat daftar aplikasi dengan status SUBMITTED
- Click aplikasi → Review dokumen yang di-upload
- Validasi:
  - Dokumen lengkap?
  - Dokumen valid?
  - Kualifikasi sesuai?

#### Step 3.2: Seleksi (Accept/Reject)
- Jika lolos verifikasi dokumen:
  - Bisa lanjut ke tahap assessment/interview atau langsung accept
  - Klik "Terima" (ACCEPT)
  - Input catatan seleksi
  - **Status: ACCEPTED**
  - Email notifikasi dikirim ke mahasiswa
  
- Jika tidak lolos:
  - Klik "Tolak" (REJECT)
  - Input alasan penolakan
  - **Status: REJECTED**
  - Email notifikasi dikirim ke mahasiswa

#### Step 3.3: Seleksi Bertahap (Opsional)
- Jika ingin ada tahap interview:
  - Status: PENDING (untuk menunjukkan sedang diproses)
  - Admin input jadwal interview
  - Email reminder dikirim ke mahasiswa
  - Setelah interview → decide accept/reject

---

### FASE 4: PENGAKTIFAN PESERTA (Admin Eselon 2)

#### Step 4.1: Review Peserta yang Diterima
- Admin Eselon 2 login
- Buka menu "Peserta Diterima" atau "Aktivasi Peserta"
- Lihat list aplikasi yang di-accept oleh Eselon 3

#### Step 4.2: Tentukan Periode Magang
- Klik peserta → "Aktifkan Peserta"
- Isi informasi:
  - Tanggal Mulai Magang
  - Tanggal Selesai Magang
  - Durasi (otomatis dihitung)

#### Step 4.3: Assign Pembimbing
- Pilih pembimbing dari daftar pegawai di Eselon 3
- Pembimbing harus pegawai yang aktif & qualified
- Klik "Assign"

#### Step 4.4: Aktivasi
- Klik "Aktivasi Peserta"
- **PesertaAktif created → Status: AKTIF**
- Email notifikasi dikirim ke:
  - Mahasiswa (konfirmasi periode & pembimbing)
  - Pembimbing (info peserta baru yang dibimbing)
  - Admin Eselon 3 (info peserta aktif di unitnya)

---

### FASE 5: MONITORING PERIODE MAGANG

#### Step 5.1: Monitoring Harian (Pembimbing)
- Pembimbing login
- Buka menu "Peserta Binaan Saya"
- Lihat daftar peserta yang sedang aktif
- Input progress/catatan harian (optional)

#### Step 5.2: Evaluasi Berkala (Pembimbing)
- Admin/Pembimbing buka "Evaluasi Peserta"
- Input evaluasi bulanan:
  - Penilaian kompetensi (1-100)
  - Penilaian sikap (1-100)
  - Catatan evaluasi
- Simpan evaluasi

#### Step 5.3: Notifikasi Akhir Magang (Otomatis)
- System akan mengirim notifikasi saat H-7 sebelum magang berakhir
- Email ke: Mahasiswa, Pembimbing, Admin Eselon 3, Admin Eselon 2

#### Step 5.4: Finalisasi Peserta Selesai
- Saat tanggal selesai tercapai:
  - Manual: Admin klik "Selesaikan Peserta" → Status: SELESAI
  - Otomatis: System ubah status ke SELESAI (bisa scheduled task)
- Hasilkan/upload sertifikat (opsional)
- Update status di `peserta_aktif` table

---

### FASE 6: PELAPORAN & DASHBOARD

#### Dashboard Admin Eselon 1 (Pusat)
- Total lowongan (per status)
- Total peserta (per status)
- Grafik trend per bulan
- Export laporan komprehensif

#### Dashboard Admin Eselon 2
- Lowongan dari unit (per status)
- Peserta aktif di unit
- Peserta selesai (bulan ini)
- Export laporan unit

#### Dashboard Admin Eselon 3
- Lowongan yang dibuat (per status)
- Aplikasi yang diterima/ditolak
- Peserta aktif sekarang
- Notifikasi deadline

#### Dashboard Pembimbing
- Daftar peserta binaan aktif
- Daftar peserta binaan selesai
- Evaluasi yang perlu diisi

---

## ✉️ FITUR NOTIFIKASI EMAIL

### Email yang Dikirim Otomatis:

| # | Event | Penerima | Konten |
|---|-------|----------|--------|
| 1 | Lowongan verified | Pembuat lowongan | Lowongan sudah verified, menunggu approval eselon 2 |
| 2 | Lowongan approved | Pembuat lowongan | Lowongan sudah di-approve dan published di portal |
| 3 | Lowongan rejected (verifikasi) | Pembuat lowongan | Lowongan ditolak, silahkan perbaiki catatan berikut... |
| 4 | Lowongan rejected (approval) | Pembuat lowongan | Lowongan ditolak oleh eselon 2, alasan: ... |
| 5 | Aplikasi submitted | Mahasiswa | Aplikasi sudah dikirim, kami akan review dalam 5-7 hari kerja |
| 6 | Aplikasi accepted | Mahasiswa | Selamat! Anda diterima. Periode magang & pembimbing akan dikonfirmasi |
| 7 | Aplikasi rejected | Mahasiswa | Mohon maaf, Anda tidak diterima dalam tahap seleksi ini |
| 8 | Peserta activated | Mahasiswa | Periode magang Anda sudah ditetapkan (tgl mulai-selesai), pembimbing: ... |
| 9 | Peserta activated | Pembimbing | Ada peserta baru yang akan Anda bimbing, nama: ..., tgl mulai: ... |
| 10 | H-7 magang berakhir | Mahasiswa, Pembimbing, Admin | Magang Anda akan berakhir dalam 7 hari, silahkan siapkan evaluasi final |
| 11 | Peserta selesai | Mahasiswa | Magang Anda telah selesai, terima kasih! Sertifikat dapat diunduh di sistem |
| 12 | Registrasi success | Mahasiswa | Selamat bergabung! Akun Anda berhasil dibuat, silahkan login |

---

## 📈 DASHBOARD DAN LAPORAN

### 1. Dashboard Ringkas (Home)
Setiap user lihat dashboard sesuai role:
- **Eselon 1**: Total lowongan, total peserta, statistik per unit, grafik trend
- **Eselon 2**: Lowongan unit, peserta aktif, peserta selesai (bulan ini)
- **Eselon 3**: Lowongan draft, lowongan pending approval, peserta aktif
- **Pembimbing**: Peserta aktif, peserta selesai, evaluasi pending
- **Mahasiswa**: Status aplikasi, hasil seleksi, jadwal magang

### 2. Laporan Standar
- **Laporan Lowongan**: Jumlah, status, tanggal tayang, deadline
- **Laporan Pendaftar**: Jumlah per lowongan, accepted, rejected, pending
- **Laporan Peserta Aktif**: Periode, pembimbing, progress evaluasi
- **Laporan Peserta Selesai**: Histori magang, nilai akhir, sertifikat
- **Laporan Trend**: Analisis bulan ke bulan, insight

### 3. Export & Print
- Export ke PDF
- Export ke Excel (CSV)
- Print-friendly templates

---

## 📌 SUMMARY ALUR SINGKAT

```
KETUA URUSAN (Eselon 3)
    ↓
[Buat Lowongan Draft]
    ↓
ADMIN ESELON 3
    ↓
[Verifikasi Data]
    ↓
ADMIN ESELON 2
    ↓
[Approve & Publish]
    ↓
MAHASISWA
    ↓
[Register & Apply + Upload Dokumen]
    ↓
ADMIN ESELON 3
    ↓
[Seleksi: Accept / Reject]
    ↓
ADMIN ESELON 2
    ↓
[Aktivasi Peserta + Assign Pembimbing]
    ↓
PEMBIMBING & MAHASISWA
    ↓
[Magang: Monitoring & Evaluasi]
    ↓
ADMIN ESELON 2/3
    ↓
[Finalisasi: Peserta Selesai + Sertifikat]
    ↓
END
```

---

## 🔐 KEAMANAN & VALIDASI

- ✅ Autentikasi dengan email & password (atau SSO)
- ✅ Otorisasi berbasis role
- ✅ Validasi dokumen upload (type, size)
- ✅ Rate limiting untuk mencegah abuse
- ✅ Audit log untuk setiap perubahan status
- ✅ Enkripsi password dengan hashing
- ✅ CSRF protection

---

## 📝 CATATAN IMPLEMENTASI

1. **Database**: PostgreSQL atau MySQL
2. **Framework**: Laravel 11 (sudah ada di proyek)
3. **Frontend**: Blade + Tailwind CSS (sudah ada di proyek)
4. **Queue**: Redis (untuk email notifikasi async)
5. **Validation**: Laravel validation + custom rules
6. **Testing**: Unit & Feature tests dengan PHPUnit

---

## 🎯 NEXT STEPS

1. ✅ Buat migration untuk semua tabel
2. ✅ Buat model Eloquent dengan relasi
3. ✅ Setup role-based access control (Spatie/Laravel-Permission)
4. ✅ Buat controller & routes untuk setiap fitur
5. ✅ Buat Blade templates untuk UI
6. ✅ Setup email queue & notification
7. ✅ Testing dan deployment

---

**Dokumen ini adalah spesifikasi teknis untuk pengembangan Sistem Informasi Manajemen Pendaftaran Magang ESDM.**

*Versi: 1.0*  
*Tanggal: 13 November 2025*  
*Status: Draft untuk Review*
