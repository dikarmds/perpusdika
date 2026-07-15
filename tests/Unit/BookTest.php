<?php

namespace Tests\Unit;

use App\Models\Book;
use PHPUnit\Framework\TestCase;

class BookTest extends TestCase
{
    public function test_book_returns_type_label_and_ebook_status(): void
    {
        $book = new Book([
            'cover_path' => 'covers/test-book.jpg',
            'book_type' => 'ebook',
        ]);

        $this->assertSame('Ebook', $book->getTypeLabel());
        $this->assertTrue($book->isEbook());
    }
}
