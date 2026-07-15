@extends('layouts.app')

@section('title', 'Denda Saya')

@section('content')
<div class="container">
    <h2 class="mb-4">💰 Daftar Denda Saya</h2>

    @if($fines->total() === 0)
        <div class="alert alert-success">
            ✅ Anda tidak memiliki denda! Semua kewajiban Anda sudah terpenuhi.
        </div>
    @else
        {{-- Summary Cards --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title text-muted">Total Denda</h6>
                        <h4>{{ $fines->total() }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="card-title text-muted">Belum Dibayar</h6>
                        <h4 class="text-warning">
                            Rp {{ number_format($fines->where('status', 'unpaid')->sum('amount'), 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="card-title text-muted">Sudah Dibayar</h6>
                        <h4 class="text-success">
                            Rp {{ number_format($fines->where('status', 'paid')->sum('amount'), 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-secondary">
                    <div class="card-body">
                        <h6 class="card-title text-muted">Dihapuskan</h6>
                        <h4 class="text-secondary">
                            Rp {{ number_format($fines->where('status', 'waived')->sum('amount'), 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Fines Table --}}
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Alasan</th>
                            <th>Hari Terlambat</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fines as $fine)
                            <tr>
                                <td>
                                    <strong>{{ ucfirst($fine->reason) }}</strong>
                                    @if($fine->loan)
                                        <br><small class="text-muted">Buku: {{ $fine->loan->book->title }}</small>
                                    @endif
                                </td>
                                <td>{{ $fine->overdue_days }} hari</td>
                                <td><strong>{{ $fine->getFormattedAmount() }}</strong></td>
                                <td>
                                    @if($fine->isPaid())
                                        <span class="badge bg-success">✓ Lunas</span>
                                    @elseif($fine->isWaived())
                                        <span class="badge bg-secondary">Dihapuskan</span>
                                    @else
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    @endif
                                </td>
                                <td>{{ $fine->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if($fine->isUnpaid())
                                        <a href="{{ route('fines.payment', $fine) }}" class="btn btn-sm btn-warning">
                                            💳 Bayar
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($fines->hasPages())
            <div class="mt-4">
                {{ $fines->links() }}
            </div>
        @endif
    @endif

    <div class="mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
