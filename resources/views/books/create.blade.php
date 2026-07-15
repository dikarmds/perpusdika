@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="container">
    <h2 class="mb-4">➕ Tambah Buku Baru</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Buku *</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label">Pengarang *</label>
                            <input type="text" name="author" id="author" class="form-control @error('author') is-invalid @enderror" 
                                   value="{{ old('author') }}" required>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="publisher" class="form-label">Penerbit</label>
                            <input type="text" name="publisher" id="publisher" class="form-control" value="{{ old('publisher') }}">
                        </div>

                        <div class="mb-3">
                            <label for="year" class="form-label">Tahun Terbit</label>
                            <input type="number" name="year" id="year" class="form-control" value="{{ old('year', now()->year) }}" min="1900">
                        </div>

                        <div class="mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" name="isbn" id="isbn" class="form-control" value="{{ old('isbn') }}" maxlength="20">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea name="description" id="description" class="form-control" rows="4" 
                                      maxlength="1000">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="copies" class="form-label">Jumlah Eksemplar *</label>
                            <input type="number" name="copies" id="copies" class="form-control @error('copies') is-invalid @enderror" 
                                   value="{{ old('copies', 1) }}" min="1" required>
                            @error('copies')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">File PDF</label>
                            <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" 
                                   accept=".pdf" help-text="Maksimal 50MB">
                            <small class="form-text text-muted">Format: PDF, Maksimal 50MB</small>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">✅ Tambah Buku</button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">ℹ️ Panduan</h6>
                </div>
                <div class="card-body">
                    <ul class="small">
                        <li>Isi semua field yang bertanda *</li>
                        <li>ISBN harus unik untuk setiap buku</li>
                        <li>File PDF opsional tapi disarankan</li>
                        <li>Member dapat membaca full PDF</li>
                        <li>Non-member hanya bisa membaca 5 halaman</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
