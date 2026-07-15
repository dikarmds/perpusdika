@extends('layouts.app')

@section('title', 'Admin - Kelola Denda')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">💰 Kelola Denda Mahasiswa</h2>

    {{-- Summary --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Denda Belum Dibayar</h6>
                    <h3 class="text-danger">
                        Rp {{ number_format(\App\Models\Fine::where('status', 'unpaid')->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Sudah Terbayar</h6>
                    <h3 class="text-success">
                        Rp {{ number_format(\App\Models\Fine::where('status', 'paid')->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Dihapuskan</h6>
                    <h3 class="text-secondary">
                        Rp {{ number_format(\App\Models\Fine::where('status', 'waived')->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Fines Table --}}
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">📋 Daftar Denda</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Buku</th>
                        <th>Alasan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fines as $fine)
                        <tr>
                            <td>
                                <strong>{{ $fine->user->name }}</strong>
                            </td>
                            <td>{{ $fine->user->nim }}</td>
                            <td>
                                {{ $fine->loan->book->title ?? '-' }}
                            </td>
                            <td>{{ ucfirst($fine->reason) }} ({{ $fine->overdue_days }} hari)</td>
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
                                    <form action="{{ route('admin.fines.mark-paid', $fine) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success"
                                                onclick="return confirm('Tandai denda sebagai lunas?')">
                                            ✓ Lunas
                                        </button>
                                    </form>
                                @endif
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                        data-bs-target="#waiveModal{{ $fine->id }}">
                                    🗑️ Hapuskan
                                </button>
                            </td>
                        </tr>

                        {{-- Waive Modal --}}
                        <div class="modal fade" id="waiveModal{{ $fine->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title">Hapuskan Denda</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.fines.waive', $fine) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p>Hapuskan denda untuk {{ $fine->user->name }}?</p>
                                            <div class="mb-3">
                                                <label for="notes{{ $fine->id }}" class="form-label">Catatan (Opsional)</label>
                                                <textarea name="notes" id="notes{{ $fine->id }}" class="form-control" rows="2"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger btn-sm">Hapuskan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">Tidak ada denda</td>
                        </tr>
                    @endforelse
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
