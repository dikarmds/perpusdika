@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Peminjaman</h2>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.loans.create') }}" class="btn btn-primary">Buat Peminjaman</a>
    @endif
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    @if(auth()->user()->isAdmin())<th>Mahasiswa</th>@endif
                    <th>Buku</th>
                    <th>Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Biaya</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td>{{ $loan->id }}</td>
                        @if(auth()->user()->isAdmin())<td>{{ $loan->user->name }}</td>@endif
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->loaned_at->format('d M Y') }}</td>
                        <td>{{ $loan->due_date->format('d M Y') }}</td>
                        <td>
                            @if($loan->isReturned())
                                <span class="badge bg-success">Kembali</span>
                            @elseif($loan->isOverdue())
                                <span class="badge bg-danger">Terlambat</span>
                            @else
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($loan->loan_fee ?? \App\Models\Loan::LOAN_FEE) }}</td>
                        <td>Rp {{ number_format($loan->fine ?: $loan->fineAmount()) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
