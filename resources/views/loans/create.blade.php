@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">Tambah Transaksi Peminjaman</div>
    <div class="card-body">
        <form action="{{ route('admin.loans.store') }}" method="POST">
            @csrf
            <div class="alert alert-info">
                📌 Biaya peminjaman: <strong>Rp 10.000</strong> per buku.
            </div>
            <div class="mb-3">
                <label class="form-label">Mahasiswa</label>
                <select name="user_id" class="form-select" required>
                    <option value="">Pilih mahasiswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>{{ $student->name }} ({{ $student->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Buku</label>
                <select name="book_id" class="form-select" required>
                    <option value="">Pilih buku</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>{{ $book->title }} - Tersedia {{ $book->available }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Jatuh Tempo</label>
                <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}" required>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

