<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\FineRate;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Perpus',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => bcrypt('admin123'),
        ]);

        $student = User::factory()->create([
            'name' => 'Mahasiswa Contoh',
            'email' => 'mahasiswa@example.com',
            'role' => 'student',
            'password' => bcrypt('password'),
        ]);

        User::factory()->count(3)->create([ 'role' => 'student' ]);

        $books = [
            ['title' => 'Pemrograman Laravel', 'author' => 'Budi', 'publisher' => 'PT Teknologi', 'year' => 2023, 'copies' => 5],
            ['title' => 'Dasar Basis Data', 'author' => 'Siti', 'publisher' => 'Edu Press', 'year' => 2022, 'copies' => 3],
            ['title' => 'Algoritma dan Struktur Data', 'author' => 'Andi', 'publisher' => 'Informatika', 'year' => 2021, 'copies' => 4],
            // 20 Buku Teknik Informatika
            ['title' => 'Fundamental of Computer Architecture', 'author' => 'William Stallings', 'publisher' => 'Pearson', 'year' => 2023, 'copies' => 3],
            ['title' => 'Introduction to Algorithms', 'author' => 'CLRS', 'publisher' => 'MIT Press', 'year' => 2022, 'copies' => 4],
            ['title' => 'Clean Code: A Handbook of Agile Software Craftsmanship', 'author' => 'Robert C. Martin', 'publisher' => 'Prentice Hall', 'year' => 2021, 'copies' => 3],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Hunt & Thomas', 'publisher' => 'Addison-Wesley', 'year' => 2022, 'copies' => 3],
            ['title' => 'Design Patterns: Elements of Reusable OOP', 'author' => 'Gang of Four', 'publisher' => 'Addison-Wesley', 'year' => 2021, 'copies' => 2],
            ['title' => 'Operating Systems: Three Easy Pieces', 'author' => 'Arpaci-Dusseau', 'publisher' => 'CreateSpace', 'year' => 2023, 'copies' => 3],
            ['title' => 'Database Design Manual', 'author' => 'Matthew Norman', 'publisher' => 'Tech Books', 'year' => 2022, 'copies' => 2],
            ['title' => 'Web Development with Node and Express', 'author' => 'Ethan Brown', 'publisher' => 'O\'Reilly', 'year' => 2023, 'copies' => 4],
            ['title' => 'Python for Data Analysis', 'author' => 'Wes McKinney', 'publisher' => 'O\'Reilly', 'year' => 2022, 'copies' => 5],
            ['title' => 'Compiler Design Manual', 'author' => 'Alfred Aho', 'publisher' => 'Pearson', 'year' => 2021, 'copies' => 2],
            ['title' => 'Computer Networking: A Top-Down Approach', 'author' => 'Kurose & Ross', 'publisher' => 'Pearson', 'year' => 2022, 'copies' => 3],
            ['title' => 'Security Engineering', 'author' => 'Ross J. Anderson', 'publisher' => 'Wiley', 'year' => 2023, 'copies' => 2],
            ['title' => 'Artificial Intelligence: A Modern Approach', 'author' => 'Russell & Norvig', 'publisher' => 'Pearson', 'year' => 2022, 'copies' => 3],
            ['title' => 'Software Architecture in Practice', 'author' => 'Bass, Clements & Kazman', 'publisher' => 'Addison-Wesley', 'year' => 2021, 'copies' => 2],
            ['title' => 'Mobile Application Development with Java', 'author' => 'Harley Myler', 'publisher' => 'Tech Academy', 'year' => 2023, 'copies' => 3],
            ['title' => 'Cloud Computing and Virtualization', 'author' => 'Kenneth Markland', 'publisher' => 'Springer', 'year' => 2022, 'copies' => 2],
            ['title' => 'Game Development Fundamentals', 'author' => 'Keith Storm', 'publisher' => 'Cengage', 'year' => 2023, 'copies' => 3],
            ['title' => 'Machine Learning in Action', 'author' => 'Peter Harrington', 'publisher' => 'Manning', 'year' => 2022, 'copies' => 3],
            ['title' => 'Advanced Java Programming', 'author' => 'Ivor Horton', 'publisher' => 'Wrox', 'year' => 2021, 'copies' => 2],
            ['title' => 'Cryptography and Network Security', 'author' => 'William Stallings', 'publisher' => 'Pearson', 'year' => 2023, 'copies' => 2],
        ];

        foreach ($books as $bookData) {
            Book::create([ ...$bookData, 'available' => $bookData['copies'] ]);
        }

        FineRate::firstOrCreate([
            'name' => 'Denda Keterlambatan Harian',
        ], [
            'amount_per_day' => 2000,
            'max_fine' => null,
            'description' => 'Denda keterlambatan per hari',
            'is_active' => true,
        ]);

        $book = Book::first();
        if ($book) {
            Loan::create([
                'user_id' => $student->id,
                'book_id' => $book->id,
                'loaned_at' => now()->subDays(5),
                'due_date' => now()->addDays(2)->toDateString(),
                'returned_at' => null,
                'fine' => 0,
                'loan_fee' => Loan::LOAN_FEE,
            ]);

            $book->decrement('available');
        }
    }
}
