# 📚 Sistem Perpustakaan Digital - Dokumentasi Teknis

## 🎯 Ringkasan Fitur

Sistem perpustakaan digital dengan arsitektur MVC clean, Laravel 11, dan dukungan lengkap untuk manajemen buku digital dengan pembatasan akses premium.

### Fitur Utama:
1. **Multi-User System** - Admin & Mahasiswa dengan role-based access
2. **E-Book Management** - Upload dan tampilkan PDF dengan PDF.js
3. **Premium Access Limit** - Non-member terbatas 5 halaman, member unlimited
4. **Loan Management** - Peminjaman, pengembalian, perpanjangan
5. **Fine System** - Denda otomatis untuk keterlambatan dengan konfigurasi flexible
6. **Comment System** - Mahasiswa dapat memberikan rating dan review
7. **Dynamic Dashboard** - Dashboard berbeda untuk admin dan mahasiswa
8. **Reading Progress Tracking** - Track halaman yang dibaca per user

---

## 🗄️ Database Schema

### Tables Created:

#### 1. **users** (extended)
- `nim` - Nomor Induk Mahasiswa (unique)
- `is_member` - Status membership (bool)
- `phone` - Nomor telepon
- `address` - Alamat
- `member_until` - Tanggal berakhir membership

#### 2. **books** (extended)
- `file_path` - Path ke file PDF
- `description` - Deskripsi buku
- `isbn` - ISBN (unique)
- `is_active` - Status ketersediaan

#### 3. **comments** (new)
- `book_id` - Foreign key ke books
- `user_id` - Foreign key ke users
- `content` - Isi komentar
- `rating` - Rating 1-5

#### 4. **fines** (new)
- `loan_id` - Foreign key ke loans
- `user_id` - Foreign key ke users
- `amount` - Jumlah denda (dalam rupiah)
- `overdue_days` - Jumlah hari terlambat
- `reason` - Alasan denda (e.g., 'overdue')
- `status` - Status (unpaid/paid/waived)
- `paid_at` - Waktu pembayaran
- `notes` - Catatan admin

#### 5. **reading_sessions** (new)
- `user_id` - Foreign key ke users
- `book_id` - Foreign key ke books
- `pages_read` - Total halaman yang dibaca
- `current_page` - Halaman terakhir diakses
- `total_pages` - Total halaman PDF
- `last_accessed_at` - Waktu terakhir akses
- Unique index: (user_id, book_id)

#### 6. **fine_rates** (new)
- `name` - Nama konfigurasi denda
- `amount_per_day` - Tarif per hari keterlambatan
- `max_fine` - Batas maksimal denda
- `is_active` - Aktif/non-aktif

---

## 🔑 Key Models & Relationships

### Model: User
```
- hasMany: loans
- hasMany: comments
- hasMany: fines
- hasMany: readingSessions
```

**Helper Methods:**
- `isAdmin()` - Cek apakah user adalah admin
- `isStudent()` - Cek apakah user adalah mahasiswa
- `canReadFullPDF()` - Cek apakah bisa baca full PDF (member atau admin)
- `getUnpaidFines()` - Dapatkan denda belum bayar
- `getTotalUnpaidFines()` - Total denda belum bayar

### Model: Book
```
- hasMany: loans
- hasMany: comments (dengan eager load user)
- hasMany: readingSessions
```

**Helper Methods:**
- `isAvailable()` - Apakah buku tersedia dipinjam
- `hasPDF()` - Apakah ada file PDF
- `getPDFUrl()` - URL ke file PDF
- `getAverageRating()` - Rating rata-rata dari komentar
- `getTotalLoans()` - Total peminjaman
- `getActiveLoanCount()` - Jumlah peminjaman aktif

### Model: Loan
```
- belongsTo: user
- belongsTo: book
- hasMany: fines
```

**Helper Methods:**
- `isReturned()` - Apakah sudah dikembalikan
- `isOverdue()` - Apakah terlambat
- `overdueDays()` - Jumlah hari terlambat
- `calculateFineAmount()` - Hitung jumlah denda berdasarkan tarif
- `createOrUpdateFine()` - Buat/update denda saat return

### Model: ReadingSession
- Tracks: Halaman yang dibaca, progres, waktu akses terakhir
- Method: `getReadingProgress()` - Hitung persentase progress

---

## 🎮 Controller Actions

### BookController
- `index()` - List buku dengan search & filter
- `create()` - Form tambah buku (admin)
- `store()` - Simpan buku baru + PDF upload (admin)
- `show()` - Detail buku + comments + PDF viewer
- `viewPDF()` - Tampilkan PDF dengan batasan halaman
- `updateReadingProgress()` - Track halaman yang dibaca (AJAX)
- `edit()` - Form edit buku (admin)
- `update()` - Update buku (admin)
- `destroy()` - Hapus buku (admin)

### LoanController
- `index()` - List peminjaman (admin lihat semua, user lihat milik sendiri)
- `create()` - Form buat peminjaman (admin)
- `store()` - Simpan peminjaman (admin)
- `borrow()` - Student meminjam buku
- `returnForm()` - Form return buku (admin)
- `return()` - Kembalikan buku + hitung denda otomatis
- `extend()` - Perpanjang 7 hari (jika belum terlambat)
- `show()` - Detail peminjaman

### FineController
- `index()` - List semua denda (admin)
- `userFines()` - List denda user
- `markAsPaid()` - Tandai denda lunas (admin)
- `waive()` - Hapuskan denda dengan catatan (admin)
- `payment()` - Form pembayaran denda
- `processPayment()` - Proses pembayaran denda

### CommentController
- `store()` - Buat komentar baru
- `update()` - Edit komentar (user sendiri atau admin)
- `destroy()` - Hapus komentar (user sendiri atau admin)

### AdminUserController
- `index()` - List mahasiswa dengan search & filter
- `create()` - Form tambah user
- `store()` - Simpan user baru
- `edit()` - Form edit user
- `update()` - Update user
- `destroy()` - Hapus user
- `toggleMember()` - Toggle member status + set member_until

### DashboardController
- `index()` - Route ke admin atau student dashboard
- `adminDashboard()` - Dashboard admin (stats, charts, trends)
- `studentDashboard()` - Dashboard mahasiswa (loans, fines, reading history)

---

## 🔐 Middleware & Authorization

### Middleware Registered:
- `admin` → `EnsureUserIsAdmin`
- `student` → `EnsureUserIsStudent`

### Route Protection:
```
Public Routes:
- /login, /register

Authenticated Routes:
- /dashboard, /books, /loans, /fines, /comments

Admin Routes (prefix: /admin):
- /admin/books/*, /admin/users/*, /admin/loans/*, /admin/fines/*
```

---

## 📋 Premium Access Logic

### Non-Member Limitation:
```
- Dapat meminjam buku
- Dapat membaca PDF HANYA 5 halaman pertama
- Halaman ke-6 dan seterusnya BLOCKED
- Ditampilkan pesan: "Upgrade membership untuk lanjut membaca"
```

### Member:
```
- Dapat membaca seluruh PDF tanpa batasan
- Status: is_member = true + member_until date
```

### Implementation in PDF Viewer:
1. Client-side JS check: Jika halaman > 5 dan non-member → disable next button
2. Server-side API validation: POST ke `/books/{id}/reading-progress` rejected jika halaman > 5 dan non-member
3. Alert ditampilkan dengan link upgrade

---

## 💰 Denda System

### Auto Fine Calculation:
1. Ketika book di-return dan `returned_at > due_date`:
   ```php
   $loan->createOrUpdateFine();
   ```

2. Fine dihitung dari `FineRate`:
   ```
   amount = overdue_days × amount_per_day
   Jika max_fine set → amount = min(amount, max_fine)
   ```

3. Default rate dapat dikonfigurasi via `fine_rates` table

### Status Flow:
```
unpaid → paid (via processPayment)
unpaid → waived (via admin waive action)
```

---

## 🎨 Views Structure

```
resources/views/
├── dashboard/
│   ├── admin.blade.php       # Admin dashboard dengan charts
│   └── student.blade.php     # Student dashboard dengan loans & fines
├── books/
│   ├── index.blade.php       # List buku dengan search
│   ├── show.blade.php        # Detail buku + comments
│   ├── pdf-viewer.blade.php  # PDF viewer dengan PDF.js
│   ├── create.blade.php      # Form tambah buku
│   └── edit.blade.php        # Form edit buku
├── admin/users/
│   ├── index.blade.php       # List mahasiswa
│   ├── create.blade.php      # Form tambah user
│   └── edit.blade.php        # Form edit user
├── fines/
│   ├── index.blade.php       # Admin: list denda
│   ├── user.blade.php        # User: denda saya
│   └── payment.blade.php     # Form pembayaran denda
├── loans/
│   ├── index.blade.php       # List peminjaman
│   ├── show.blade.php        # Detail peminjaman
│   └── ...
└── layouts/
    └── app.blade.php         # Main layout
```

---

## 🚀 Setup & Running

### 1. Run Migrations:
```bash
php artisan migrate
```

### 2. Create Fine Rate (seed):
```bash
# Create via tinker atau seeder
php artisan tinker
FineRate::create([
    'name' => 'Daily Overdue Fine',
    'amount_per_day' => 5000,
    'max_fine' => 500000,
    'is_active' => true
]);
```

### 3. Create Admin User:
```bash
php artisan tinker
User::create([
    'name' => 'Admin User',
    'email' => 'admin@perpus.local',
    'nim' => 'ADM001',
    'password' => bcrypt('password'),
    'role' => 'admin',
    'is_member' => true
]);
```

### 4. Create Storage Symlink:
```bash
php artisan storage:link
```

### 5. Start Development Server:
```bash
php artisan serve
```

### 6. Upload PDF:
- Go to admin/books/create
- Upload PDF file (max 50MB)
- Stored in: storage/app/public/books/pdfs/

---

## 📱 Key Features Usage

### 1. Upload Book with PDF:
```
Admin → Tambah Buku → Isi form → Upload file PDF → Save
File tersimpan di: storage/app/public/books/pdfs/{filename}
```

### 2. Borrow & Read Book:
```
Student → Browse Books → Click "Pinjam" 
→ Go to "Buku Sedang Dipinjam" → Click "Baca PDF"
→ Can read max 5 pages (if non-member) or unlimited (if member)
```

### 3. Return & Calculate Fine:
```
Student clicks "Kembalikan Buku"
→ If late: fine created automatically
→ Fine appears in "Denda Belum Bayar"
→ Admin can mark as paid or waive
```

### 4. Member Management:
```
Admin → Kelola Mahasiswa → Select user → Click "💳" button
→ Toggle member status + set member_until date
```

---

## 🔧 Customization

### Change Non-Member Preview Pages:
File: `app/Models/ReadingSession.php`
```php
public static function getPreviewPages(): int
{
    return 5; // Change this value
}
```

### Change Fine Rate:
Database: `fine_rates` table
```php
FineRate::where('is_active', true)->update([
    'amount_per_day' => 10000, // 10k per day
    'max_fine' => 1000000, // Max 1jt
]);
```

### Change Loan Period:
File: `app/Http/Controllers/LoanController.php`
```php
'due_date' => now()->addDays(7), // Change 7 to desired days
```

---

## 🎯 Testing Checklist

- [ ] Admin login & access admin features
- [ ] Create book with PDF upload
- [ ] Student login & browse books
- [ ] Student borrow book
- [ ] Check 5-page limit for non-member
- [ ] Member can read full PDF
- [ ] Return book & check fine calculation
- [ ] Mark fine as paid
- [ ] Waive fine with notes
- [ ] Toggle user membership
- [ ] Search & filter features
- [ ] Pagination works
- [ ] Comment system works
- [ ] Dashboard charts render

---

## 📊 Chart Libraries Used

- **chart.js** - Loan trends, top books chart
- **PDF.js** - PDF viewer with page navigation

---

## ✅ Best Practices Implemented

1. ✅ Clean MVC architecture
2. ✅ Model relationships & eager loading
3. ✅ Route middleware protection
4. ✅ Validation on both frontend & backend
5. ✅ CSRF protection
6. ✅ File storage security (public disk)
7. ✅ Soft deletes optional (can be added)
8. ✅ Query scopes for complex queries
9. ✅ Helper methods in models
10. ✅ Pagination for large datasets
11. ✅ Responsive Bootstrap 5 UI
12. ✅ Blade template inheritance & components

---

## 🐛 Troubleshooting

### PDF not displaying:
- Check if file exists: `storage/app/public/books/pdfs/{filename}`
- Ensure storage link exists: `php artisan storage:link`
- Check file permissions

### Fine not calculating:
- Ensure `FineRate` with `is_active=true` exists
- Check loan `due_date` vs current date

### Comments not showing:
- Check relationship is loaded: `with('user')`
- Verify comment exists and is linked to book

---

Generated: 2024
Laravel Version: 11.x
