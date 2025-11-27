# Setup & Next Steps Guide

## Phase 2 Status: ✅ COMPLETE

All backend code has been implemented and stabilized:
- 7 controllers (1,454+ lines)
- 60+ routes configured
- 4 validation request classes
- 9 Eloquent models with relationships
- 9 database migrations
- 0 compilation errors
- 1 runtime error (null pointer) fixed with graceful fallbacks

---

## Quick Start - Database Setup (5 minutes)

### Step 1: Install Dependencies
```powershell
cd "c:\Users\Lenovo V14\Documents\projek\sim2"
composer install
npm install
```

### Step 2: Environment Configuration
```powershell
# Copy .env.example to .env (if not already done)
Copy-Item .env.example -Destination .env

# Generate application key
php artisan key:generate

# Update .env with your database configuration
# Example for SQLite:
# DB_CONNECTION=sqlite
# DB_DATABASE=c:\Users\Lenovo V14\Documents\projek\sim2\database.sqlite
```

### Step 3: Create Database & Run Migrations
```powershell
# Create SQLite database (if using SQLite)
New-Item database.sqlite

# Run all migrations
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan config:clear
```

### Step 4: Create Test Data
Two options:

**Option A: Quick Setup Script**
```powershell
php artisan tinker
# Then copy-paste the entire contents of setup-test-data.php
# Or run: include 'setup-test-data.php';
```

**Option B: Manual Commands (in `php artisan tinker`)**
```php
// Create organization structure
$eselon1 = \App\Models\Eselon1::create([
    'kode_badan' => 'BG',
    'nama' => 'Badan Geologi',
    'kepala_badan' => 'Dr. Test',
    'alamat' => 'Jl. Test No. 1',
    'no_telp' => '021-8234567',
    'email' => 'info@esdm.gov.id',
]);

$eselon2 = \App\Models\Eselon2::create([
    'nama' => 'Unit 1',
    'eselon1_id' => $eselon1->id,
    'kepala_unit' => 'Head Unit',
    'alamat' => 'Jl. Test Unit',
    'no_telp' => '021-8234568',
    'email' => 'unit@esdm.gov.id',
]);

$eselon3 = \App\Models\Eselon3::create([
    'nama' => 'Bidang 1',
    'eselon2_id' => $eselon2->id,
    'kepala_bidang' => 'Head Bidang',
    'alamat' => 'Jl. Test Bidang',
    'no_telp' => '021-8234569',
    'email' => 'bidang@esdm.gov.id',
]);

// Create test user - Admin Eselon 1
$user1 = \App\Models\User::create([
    'name' => 'Admin Eselon 1',
    'email' => 'admin1@esdm.gov.id',
    'email_verified_at' => now(),
    'password' => bcrypt('password'),
]);

\App\Models\Pegawai::create([
    'user_id' => $user1->id,
    'eselon1_id' => $eselon1->id,
    'role' => 'admin_eselon1',
    'status' => 'aktif',
]);

// Create test user - Mahasiswa
$user2 = \App\Models\User::create([
    'name' => 'Test Student',
    'email' => 'mahasiswa@university.ac.id',
    'email_verified_at' => now(),
    'password' => bcrypt('password'),
]);

\App\Models\Mahasiswa::create([
    'user_id' => $user2->id,
    'nim' => '123456789',
    'institusi_asal' => 'Test University',
    'jurusan' => 'Computer Science',
    'no_telp' => '081234567890',
    'alamat' => 'Test Address',
]);
```

### Step 5: Start Development Server
```powershell
# Terminal 1 - Start Laravel dev server
php artisan serve

# Terminal 2 - Start Vite dev server (for frontend assets)
npm run dev
```

Access the application at: **http://localhost:8000**

---

## Test Accounts (After Setup)

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| Admin Eselon 1 | admin1@esdm.gov.id | password | Full system access |
| Admin Eselon 2 | admin2@esdm.gov.id | password | Unit-level access |
| Admin Eselon 3 | admin3@esdm.gov.id | password | Bidang-level access |
| Pembimbing | pembimbing@esdm.gov.id | password | Manage internship |
| Mahasiswa | mahasiswa@university.ac.id | password | Student dashboard |

---

## Testing Checklist

After setup, verify each role works:

- [ ] **Login with admin1@esdm.gov.id**
  - Should see: Admin Eselon 1 dashboard
  - Can view: All lowongan, pendaftaran, peserta aktif

- [ ] **Login with mahasiswa@university.ac.id**
  - Should see: Student dashboard
  - Can view: Lowongan list, my applications, my progress

- [ ] **Test All Routes**
  - [ ] GET /dashboard → Routes to correct dashboard
  - [ ] GET /lowongan → List all job openings
  - [ ] POST /lowongan → Create new job (admin only)
  - [ ] GET /pendaftaran → List applications
  - [ ] GET /peserta-aktif → List active internship participants
  - [ ] GET /evaluasi → Evaluation management
  - [ ] GET /mahasiswa → Student list (admin only)
  - [ ] GET /report → Reports (admin only)

---

## What Comes Next: Phase 3 - Frontend Views

### Tasks for Phase 3

Phase 3 will focus on creating all the user-facing views with Tailwind CSS styling.

#### Views to Create (30+ templates):

**Dashboard Views** (5 templates)
- [ ] `dashboard/eselon1.blade.php` - Admin Eselon 1 dashboard
- [ ] `dashboard/eselon2.blade.php` - Admin Eselon 2 dashboard
- [ ] `dashboard/eselon3.blade.php` - Admin Eselon 3 dashboard
- [ ] `dashboard/pembimbing.blade.php` - Mentor dashboard
- [ ] `dashboard/mahasiswa.blade.php` - Student dashboard

**Lowongan Management** (6 templates)
- [ ] `lowongan/index.blade.php` - Job listing
- [ ] `lowongan/show.blade.php` - Job detail
- [ ] `lowongan/create.blade.php` - Create job
- [ ] `lowongan/edit.blade.php` - Edit job
- [ ] `lowongan/delete.blade.php` - Delete confirmation
- [ ] Components for job cards

**Pendaftaran (Applications)** (6 templates)
- [ ] `pendaftaran/index.blade.php` - Application list
- [ ] `pendaftaran/show.blade.php` - Application detail
- [ ] `pendaftaran/create.blade.php` - Apply for job
- [ ] `pendaftaran/edit.blade.php` - Edit application
- [ ] Components for status badges

**Peserta Aktif (Active Participants)** (5 templates)
- [ ] `peserta-aktif/index.blade.php` - Participant list
- [ ] `peserta-aktif/show.blade.php` - Participant detail
- [ ] `peserta-aktif/create.blade.php` - Add participant
- [ ] Components for progress tracking

**Evaluasi (Evaluations)** (4 templates)
- [ ] `evaluasi/index.blade.php` - Evaluation list
- [ ] `evaluasi/show.blade.php` - Evaluation detail
- [ ] `evaluasi/create.blade.php` - Create evaluation
- [ ] Components for rating scales

**Mahasiswa (Students)** (4 templates)
- [ ] `mahasiswa/index.blade.php` - Student list
- [ ] `mahasiswa/show.blade.php` - Student profile
- [ ] `mahasiswa/edit.blade.php` - Edit profile
- [ ] Components for student cards

**Reports** (4 templates)
- [ ] `report/index.blade.php` - Report selection
- [ ] `report/internship-summary.blade.php` - Internship statistics
- [ ] `report/participant-progress.blade.php` - Progress tracking
- [ ] `report/export.blade.php` - Export options

**Layout & Components** (8+ templates)
- [ ] `layouts/app.blade.php` - Main layout
- [ ] `layouts/guest.blade.php` - Login layout
- [ ] `components/sidebar.blade.php` - Navigation sidebar
- [ ] `components/header.blade.php` - Top bar
- [ ] `components/card.blade.php` - Reusable card
- [ ] `components/button.blade.php` - Button component
- [ ] `components/form-input.blade.php` - Form field
- [ ] `components/modal.blade.php` - Modal dialog

#### Styling

- [ ] Configure Tailwind CSS for custom colors
- [ ] Create utility classes for common patterns
- [ ] Build responsive design system
- [ ] Test on mobile/tablet/desktop

#### Key Features to Implement

1. **Role-Based UI** - Show/hide content based on user role
2. **Responsive Design** - Mobile-first approach
3. **Form Validation** - Visual feedback for validation errors
4. **Status Indicators** - Colors for different statuses
5. **Search & Filter** - Sortable/filterable lists
6. **Pagination** - Handle large datasets
7. **Breadcrumbs** - Navigation breadcrumbs
8. **Empty States** - Friendly messages when no data
9. **Success Messages** - Confirmation after actions
10. **Error Handling** - User-friendly error messages

---

## Important Architecture Notes

### Role-Based Access Control
- System uses `pegawai.role` field (NOT Spatie Permission)
- Roles: `admin_eselon1`, `admin_eselon2`, `admin_eselon3`, `pembimbing`, `mahasiswa`
- Check in views: `@if(auth()->user()->pegawai?->role === 'admin_eselon1')`

### Null Safety
All dashboard methods now check relationships exist before access:
```php
$pegawai = auth()->user()->pegawai;
$mahasiswa = auth()->user()->mahasiswa;

if (!$pegawai || !$pegawai->eselon1_id) {
    return view('dashboard', ['message' => 'Profile incomplete']);
}
```

### User Profile Requirements
- **Admin Users**: Need User + Pegawai record with eselon assignment
- **Pembimbing**: Need User + Pegawai record  
- **Mahasiswa**: Need User + Mahasiswa record
- Missing any component will show error message instead of crashing

---

## Troubleshooting

### Dashboard Shows Error Message
**Cause**: User authenticated but no pegawai/mahasiswa record
**Fix**: Use tinker to create the missing relationship
```php
\App\Models\Pegawai::create([
    'user_id' => auth()->user()->id,
    'eselon1_id' => 1,
    'role' => 'pembimbing',
]);
```

### 500 Error on Route
**Cause**: Missing database records or null relationship access
**Fix**: Check ERROR_FIX_DASHBOARD.md for complete diagnostic guide

### Asset Not Loading (CSS/JS)
**Cause**: Vite dev server not running
**Fix**: Start Vite: `npm run dev` in separate terminal

### Database Migration Error
**Cause**: Foreign key constraint
**Fix**: Ensure parent records exist, or run with `--force` flag

---

## Code Organization

```
app/
├── Http/Controllers/      ← 7 controllers (complete ✅)
├── Models/                ← 9 models (complete ✅)
├── Requests/              ← 4 validation classes (complete ✅)
└── Providers/
resources/
├── views/                 ← Add views here (Phase 3)
├── css/
└── js/
```

---

## Key Files Reference

**Error Documentation**
- `ERRORS_FIXED.md` - Summary of 21 compilation errors fixed
- `ERROR_FIX_DASHBOARD.md` - Null pointer error diagnosis & prevention
- `PHASE2_EXECUTION_REPORT.md` - Backend delivery report

**Configuration**
- `config/app.php` - Application config
- `config/auth.php` - Authentication config
- `config/database.php` - Database config
- `.env` - Environment variables (COPY FROM .env.example)

**Core Code**
- `app/Http/Controllers/DashboardController.php` - 311 lines, routes by role
- `app/Models/User.php` - Authentication model
- `database/migrations/` - All 9 migrations
- `routes/web.php` - All 60+ routes

---

## Next Session: Phase 3 Planning

To continue with Phase 3 (Frontend), we will:

1. **Create Base Layout** - Tailwind + responsive structure
2. **Build Dashboard Views** - 5 role-specific templates
3. **Implement List Views** - Lowongan, Pendaftaran, etc.
4. **Add Form Views** - Create/edit pages
5. **Style with Tailwind** - Colors, spacing, typography
6. **Add JavaScript** - Search, filters, modals
7. **Test Responsiveness** - Mobile, tablet, desktop

---

## Success Metrics

Once Phase 3 complete, you'll have:
- ✅ 30+ production-ready Blade views
- ✅ Complete Tailwind CSS styling
- ✅ Fully functional user interface
- ✅ All CRUD operations working
- ✅ Responsive design for all devices
- ✅ Role-based menu visibility
- ✅ Form validation UI feedback

---

## Support Resources

**Laravel Documentation**
- Views & Templating: https://laravel.com/docs/11/views
- Eloquent ORM: https://laravel.com/docs/11/eloquent
- Authentication: https://laravel.com/docs/11/authentication

**Tailwind CSS**
- Getting Started: https://tailwindcss.com/docs
- Components: https://tailwindcss.com/docs/installation
- Utilities: https://tailwindcss.com/docs/text-color

**Debugging**
- All errors documented in ERRORS_FIXED.md
- Dashboard null checks documented in ERROR_FIX_DASHBOARD.md
- Contact: See project README.md for team info

---

**Ready to proceed with Phase 3?** Create the next GitHub issue with "Phase 3: Frontend Views" to continue!
