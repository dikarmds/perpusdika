@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Buku</h2>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">Tambah Buku</a>
    @endif
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Available</th>
                    @if(auth()->user()->isAdmin())<th>Aksi</th>@endif
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->publisher ?? '-' }}</td>
                        <td>{{ $book->year ?? '-' }}</td>
                        <td>{{ $book->copies }}</td>
                        <td>{{ $book->available }}</td>
                        @if(auth()->user()->isAdmin())
                        <td>
                            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus buku ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
