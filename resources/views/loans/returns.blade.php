@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Pengembalian</h2>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Mahasiswa</th>
                    <th>Buku</th>
                    <th>Jatuh Tempo</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td>{{ $loan->id }}</td>
                        <td>{{ $loan->user->name }}</td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->due_date->format('d M Y') }}</td>
                        <td>Rp {{ number_format($loan->isOverdue() ? $loan->fineAmount() : 0) }}</td>
                        <td>
                            <form action="{{ route('loans.return', $loan) }}" method="POST" onsubmit="return confirm('Tandai pengembalian?');" style="display:inline;">
                                @csrf
                                <button class="btn btn-sm btn-success">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.loans.lost', $loan) }}" method="POST" onsubmit="return confirm('Catat buku sebagai hilang dan beri denda Rp 100.000?');" style="display:inline; margin-left: 0.5rem;">
                                @csrf
                                <button class="btn btn-sm btn-danger">Hilang</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
