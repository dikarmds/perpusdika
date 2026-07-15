@extends('layouts.app')

@section('title', 'Edit Buku - ' . $book->title)

@section('content')
<div class="container">
    <h2 class="mb-4">✏️ Edit Buku: {{ $book->title }}</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Buku *</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $book->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label">Pengarang *</label>
                            <input type="text" name="author" id="author" class="form-control @error('author') is-invalid @enderror" 
                                   value="{{ old('author', $book->author) }}" required>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="publisher" class="form-label">Penerbit</label>
                            <input type="text" name="publisher" id="publisher" class="form-control" 
                                   value="{{ old('publisher', $book->publisher) }}">
                        </div>

                        <div class="mb-3">
                            <label for="year" class="form-label">Tahun Terbit</label>
                            <input type="number" name="year" id="year" class="form-control" 
                                   value="{{ old('year', $book->year) }}" min="1900">
                        </div>

                        <div class="mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" name="isbn" id="isbn" class="form-control" 
                                   value="{{ old('isbn', $book->isbn) }}" maxlength="20">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea name="description" id="description" class="form-control" rows="4" 
                                      maxlength="1000">{{ old('description', $book->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="book_type" class="form-label">Tipe Buku</label>
                            <select name="book_type" id="book_type" class="form-select">
                                <option value="book" {{ old('book_type', $book->book_type ?? 'book') === 'book' ? 'selected' : '' }}>Buku Cetak</option>
                                <option value="ebook" {{ old('book_type', $book->book_type ?? 'book') === 'ebook' ? 'selected' : '' }}>Ebook</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="cover" class="form-label">Upload Cover Buku</label>
                            @if($book->hasCover())
                                <div class="mb-2">
                                    <img src="{{ $book->getCoverUrl() }}" alt="Cover saat ini" class="img-thumbnail" style="max-height: 140px;">
                                </div>
                            @endif
                            <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah cover.</small>
                        </div>

                        <div class="mb-3">
                            <label for="copies" class="form-label">Jumlah Eksemplar *</label>
                            <input type="number" name="copies" id="copies" class="form-control @error('copies') is-invalid @enderror" 
                                   value="{{ old('copies', $book->copies) }}" min="1" required>
                            @error('copies')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Saat ini tersedia: {{ $book->available }}</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File PDF</label>
                            @if($book->hasPDF())
                                <div class="alert alert-info small mb-2">
                                    ✓ File PDF sudah ada: 
                                    <a href="{{ $book->getPDFUrl() }}" target="_blank" class="alert-link">Lihat PDF</a>
                                </div>
                            @else
                                <div class="alert alert-warning small mb-2">
                                    ⚠️ Belum ada file PDF
                                </div>
                            @endif
                            <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" 
                                   accept=".pdf">
                            <small class="form-text text-muted">Format: PDF, Maksimal 50MB. Kosongkan jika tidak mengubah.</small>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" 
                                       value="1" @checked(old('is_active', $book->is_active))>
                                <label for="is_active" class="form-check-label">
                                    Buku Aktif (dapat dipinjam)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0">📊 Statistik Buku</h6>
                </div>
                <div class="card-body small">
                    <p><strong>Total Peminjaman:</strong> {{ $book->getTotalLoans() }}</p>
                    <p><strong>Sedang Dipinjam:</strong> {{ $book->getActiveLoanCount() }}</p>
                    <p><strong>Rating Rata-rata:</strong> ⭐ {{ $book->getAverageRating() }}/5</p>
                    <p><strong>Total Komentar:</strong> {{ $book->comments()->count() }}</p>
                    <p><strong>Dibuat:</strong> {{ $book->created_at->format('d-m-Y') }}</p>
                </div>
            </div>

            @if($book->is_active && $book->hasPDF())
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">⚙️ Aksi</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm w-100">🗑️ Hapus Buku</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
