# 🚀 SETUP & RUN QUICK GUIDE

## Prerequisites
- PHP 8.1+
- MySQL/MariaDB
- Composer
- Laravel 11

---

## 1️⃣ Database Migration

```bash
php artisan migrate
```

**Migrations yang akan jalan:**
- Users table (extended with nim, is_member, phone, address, member_until)
- Books table (extended with file_path, description, isbn, is_active)
- Comments table
- Fines table
- Reading_sessions table
- Fine_rates table

---

## 2️⃣ Seed Initial Data

### Create Fine Rate (Konfigurasi Denda):
```bash
php artisan tinker
```

Paste in tinker:
```php
App\Models\FineRate::create([
    'name' => 'Daily Overdue Fine',
    'amount_per_day' => 5000,     // 5,000 rupiah per day
    'max_fine' => 500000,         // Max 500,000 rupiah
    'is_active' => true,
    'description' => 'Tarif denda keterlambatan peminjaman buku'
]);
exit;
```

### Create Admin User:
```bash
php artisan tinker
```

Paste:
```php
App\Models\User::create([
    'name' => 'Admin Perpustakaan',
    'email' => 'admin@perpus.local',
    'nim' => 'ADMIN001',
    'password' => bcrypt('password123'),
    'role' => 'admin',
    'is_member' => true
]);

App\Models\User::create([
    'name' => 'Mahasiswa Test',
    'email' => 'student@perpus.local',
    'nim' => 'MHS001',
    'password' => bcrypt('password123'),
    'role' => 'student',
    'is_member' => false
]);

exit;
```

---

## 3️⃣ Setup Storage for PDF

```bash
php artisan storage:link
```

This creates symlink: `public/storage` → `storage/app/public`

PDFs akan disimpan di: `storage/app/public/books/pdfs/`

---

## 4️⃣ Create Tests (Optional)

```bash
php artisan tinker
```

Create test book with PDF:
```php
$book = App\Models\Book::create([
    'title' => 'Laravel Tutorial',
    'author' => 'John Doe',
    'publisher' => 'Tech Books',
    'year' => 2024,
    'isbn' => '978-1234567890',
    'description' => 'Belajar Laravel dari dasar',
    'copies' => 5,
    'available' => 5,
    'is_active' => true
]);

exit;
```

Upload PDF via web:
- Go to: `http://localhost:8000/admin/books`
- Click "Tambah Buku"
- Fill form & upload PDF file
- Click "Tambah Buku"

---

## 5️⃣ Run Development Server

```bash
php artisan serve
```

Access di: `http://localhost:8000`

---

## 🔑 Login Credentials

### Admin Account:
- Email: `admin@perpus.local`
- Password: `password123`
- Role: Admin
- Access: Semua fitur admin

### Student Account:
- Email: `student@perpus.local`
- Password: `password123`
- Role: Mahasiswa
- Status: Non-member (baca max 5 halaman)

---

## 📋 Fitur yang Bisa Dicoba

### Admin Features:
1. ✅ **Dashboard Admin** - Lihat statistik, charts, trends
2. ✅ **Manage Buku** - CRUD books + upload PDF
3. ✅ **Manage Mahasiswa** - CRUD users + toggle membership
4. ✅ **Manage Denda** - Lihat daftar denda, mark as paid, waive
5. ✅ **Manage Peminjaman** - Buat peminjaman, proses return
6. ✅ **Manage Fine Rate** - Set tarif denda (via DB)

### Student Features:
1. ✅ **Dashboard Student** - Lihat peminjaman aktif, denda, history
2. ✅ **Browse Books** - Search, filter, lihat detail + comments
3. ✅ **Borrow Book** - Pinjam buku (kalau available)
4. ✅ **Read PDF** - Baca PDF (limited 5 pages jika non-member)
5. ✅ **Add Comment** - Beri rating & review ke buku
6. ✅ **Manage Loans** - Lihat peminjaman aktif, perpanjang, kembalikan
7. ✅ **View Fines** - Lihat denda & bayar

---

## 🧪 Testing Scenario

### Scenario 1: Non-Member PDF Access Limit

1. Login sebagai `student@perpus.local`
2. Browse ke buku dengan PDF
3. Klik "Baca PDF"
4. Baca halaman 1-5 (✅ OK)
5. Coba buka halaman 6 (❌ BLOCKED)
6. Lihat message: "Upgrade membership untuk lanjut membaca"

### Scenario 2: Auto Fine Calculation

1. Login sebagai admin
2. Buat peminjaman dengan due_date kemarin
3. Proses return buku
4. Cek di Admin Fines → akan ada denda otomatis
5. Calculation: `overdue_days × 5000 rupiah`

### Scenario 3: Member PDF Access

1. Login sebagai admin
2. Edit mahasiswa → toggle member status
3. Set member_until = 1 tahun ke depan
4. Login sebagai mahasiswa
5. Baca PDF → bisa unlimited halaman! ✅

### Scenario 4: Comment System

1. Login sebagai mahasiswa
2. Lihat detail buku
3. Scroll ke bawah → Comment section
4. Isi rating & komentar
5. Submit
6. Lihat komentar Anda tampil di bawah

---

## 🐛 Troubleshooting

### 1. "File not found" saat upload PDF
```bash
# Pastikan storage link sudah dibuat
php artisan storage:link

# Check permissions
chmod -R 775 storage/
chmod -R 775 public/storage/
```

### 2. PDF tidak tampil di viewer
```bash
# Check file exists
ls storage/app/public/books/pdfs/

# If not, re-upload from admin panel
```

### 3. Fine tidak otomatis generate
```bash
# Check FineRate exists & is_active = 1
php artisan tinker
App\Models\FineRate::all();
exit;

# If not exists, create one (lihat step 2️⃣)
```

### 4. Dashboard empty/no data
```bash
# Create some test loans first
# Go to Admin → Loans → Create Loan

# Or check relationships are working
php artisan tinker
$user = App\Models\User::with(['loans', 'fines', 'readingSessions'])->first();
$user->loans;
exit;
```

---

## 📁 Key Directory Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── BookController.php
│   │   ├── LoanController.php
│   │   ├── FineController.php
│   │   ├── CommentController.php
│   │   ├── AdminUserController.php
│   │   └── DashboardController.php
│   └── Middleware/
│       ├── EnsureUserIsAdmin.php
│       └── EnsureUserIsStudent.php
├── Models/
│   ├── User.php
│   ├── Book.php
│   ├── Loan.php
│   ├── Comment.php
│   ├── Fine.php
│   ├── ReadingSession.php
│   └── FineRate.php

resources/views/
├── dashboard/
│   ├── admin.blade.php
│   └── student.blade.php
├── books/
│   ├── index.blade.php
│   ├── show.blade.php
│   ├── pdf-viewer.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── admin/users/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── fines/
│   ├── index.blade.php
│   └── user.blade.php
└── layouts/
    └── app.blade.php

database/migrations/
├── 2024_01_01_000006_update_users_table.php
├── 2024_01_01_000007_update_books_table.php
├── 2024_01_01_000008_create_comments_table.php
├── 2024_01_01_000009_create_fines_table.php
├── 2024_01_01_000010_create_reading_sessions_table.php
└── 2024_01_01_000011_create_fine_rates_table.php
```

---

## 🎯 Next Steps / Enhancement Ideas

1. **Payment Gateway Integration**
   - Integrate Midtrans/GoPay untuk pembayaran denda
   - Update FineController::processPayment()

2. **Email Notifications**
   - Ingatkan user ketika buku akan jatuh tempo
   - Notifikasi denda otomatis

3. **Advanced Reporting**
   - Export laporan peminjaman ke Excel/PDF
   - Analytics dashboard lebih detail

4. **Mobile App**
   - Build mobile app (Flutter/React Native)
   - API endpoints sudah siap

5. **Search Enhancement**
   - Full-text search
   - Elasticsearch integration

6. **Soft Deletes**
   - Add soft delete ke models
   - Preserve data history

---

## ✅ Checklist Before Production

- [ ] Set `.env` variables (APP_ENV=production)
- [ ] Set proper database credentials
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan optimize`
- [ ] Set proper file permissions
- [ ] Enable HTTPS
- [ ] Setup backup strategy
- [ ] Setup monitoring
- [ ] Test all critical flows
- [ ] Setup email notifications
- [ ] Create admin users with strong password

---

## 📞 Support

Untuk pertanyaan atau bug, silakan buka issue atau hubungi development team.

---

**Happy Coding! 🎉**
