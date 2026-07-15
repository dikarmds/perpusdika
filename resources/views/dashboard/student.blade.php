@extends('layouts.app')

@section('title', 'Dashboard - ' . auth()->user()->name)

@section('content')
<div class="container">
    <h2 class="mb-4">👋 Selamat datang, {{ $user->name }}!</h2>

    {{-- User Status Cards --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Status Membership</h6>
                    @if($isMember)
                        <h5><span class="badge bg-success">✓ MEMBER</span></h5>
                        @if($memberUntil)
                            <small class="text-muted">Hingga: {{ $memberUntil->format('d-m-Y') }}</small>
                        @endif
                    @else
                        <h5><span class="badge bg-warning">Non-Member</span></h5>
                        <small class="text-muted">Batas akses buku digital</small>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Peminjaman Aktif</h6>
                    <h3 class="text-primary">{{ $activeLoans->count() }}</h3>
                    @if($dueSoon->count() > 0)
                        <small class="text-warning">{{ $dueSoon->count() }} akan jatuh tempo</small>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h6 class="card-title text-muted">Denda Belum Bayar</h6>
                    <h3 class="text-danger">Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }}</h3>
                    @if($unpaidFines->count() > 0)
                        <small>{{ $unpaidFines->count() }} denda aktif</small>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Buku Dipinjam</h6>
                    <h3 class="text-info">{{ $stats['total_books_borrowed'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- NIM & Contact Info --}}
    @if($user->nim)
        <div class="alert alert-info mb-4">
            <strong>NIM:</strong> {{ $user->nim }}
            @if($user->phone)
                | <strong>Telepon:</strong> {{ $user->phone }}
            @endif
        </div>
    @endif

    {{-- Alert for Unpaid Fines --}}
    @if($unpaidFines->count() > 0)
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️ Anda memiliki denda yang belum dibayar!</strong>
            <p class="mb-2">Total: <strong>Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }}</strong></p>
            <a href="{{ route('fines.user') }}" class="btn btn-sm btn-danger">Lihat Denda</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alert for Overdue Books --}}
    @if($overdue->count() > 0)
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️ Anda memiliki buku yang terlambat!</strong>
            <p class="mb-0">{{ $overdue->count() }} buku sudah melampaui tanggal jatuh tempo.</p>
            <a href="{{ route('loans.index') }}" class="btn btn-sm btn-danger">Lihat Peminjaman</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Active Loans Section --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">📚 Buku Sedang Dipinjam ({{ $activeLoans->count() }})</h6>
                    <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Buku</th>
                                <th>Pengarang</th>
                                <th>Dipinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeLoans as $loan)
                                <tr @if($loan->isOverdue()) class="table-danger" @elseif($dueSoon->contains($loan)) class="table-warning" @endif>
                                    <td><strong>{{ $loan->book->title }}</strong></td>
                                    <td>{{ $loan->book->author }}</td>
                                    <td>{{ $loan->loaned_at->format('d-m-Y') }}</td>
                                    <td>
                                        <strong>{{ $loan->due_date->format('d-m-Y') }}</strong>
                                        @if($loan->isOverdue())
                                            <br><small class="text-danger">Terlambat {{ $loan->overdueDays() }} hari</small>
                                        @elseif($dueSoon->contains($loan))
                                            <br><small class="text-warning">Dalam {{ $loan->daysUntilDue() }} hari</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($loan->isOverdue())
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-success">Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('books.show', $loan->book) }}" class="btn btn-xs btn-outline-info" title="Lihat Buku">
                                            📖
                                        </a>
                                        @if($loan->book->hasPDF() && !auth()->user()->is_member && $loan->book->getTotalLoans() > 0)
                                            <a href="{{ route('books.pdf', $loan->book) }}" class="btn btn-xs btn-outline-primary" title="Baca PDF">
                                                📄
                                            </a>
                                        @endif
                                        <button class="btn btn-xs btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#actionModal{{ $loan->id }}" title="Aksi">
                                            ⋮
                                        </button>

                                        {{-- Action Modal --}}
                                        <div class="modal fade" id="actionModal{{ $loan->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-sm">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title">Aksi Peminjaman</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @if(!$loan->isOverdue())
                                                            <form action="{{ route('loans.extend', $loan) }}" method="POST" class="mb-2">
                                                                @csrf
                                                                <button type="submit" class="btn btn-warning btn-sm w-100">
                                                                    ⏱️ Perpanjang 7 Hari
                                                                </button>
                                                            </form>
                                                        @endif
                                                        <form action="{{ route('loans.return', $loan) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                                                ↩️ Kembalikan Buku
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        Anda tidak sedang meminjam buku. 
                                        <a href="{{ route('books.index') }}">Jelajahi Koleksi Buku →</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Unpaid Fines Section --}}
    @if($unpaidFines->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h6 class="mb-0">💰 Denda Belum Dibayar ({{ $unpaidFines->count() }})</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Alasan</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unpaidFines as $fine)
                                    <tr>
                                        <td>{{ ucfirst($fine->reason) }} ({{ $fine->overdue_days }} hari)</td>
                                        <td><strong>{{ $fine->getFormattedAmount() }}</strong></td>
                                        <td>{{ $fine->created_at->format('d-m-Y') }}</td>
                                        <td>
                                            <a href="{{ route('fines.payment', $fine) }}" class="btn btn-sm btn-warning">
                                                💳 Bayar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Reading History --}}
    @if($readingHistory->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">📖 Aktivitas Membaca Terbaru</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul Buku</th>
                                    <th>Halaman Terakhir</th>
                                    <th>Progres</th>
                                    <th>Waktu Terakhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($readingHistory as $session)
                                    <tr>
                                        <td>{{ $session->book->title }}</td>
                                        <td>{{ $session->current_page }} / {{ $session->total_pages ?? '?' }}</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar" style="width: {{ $session->getReadingProgress() }}%"></div>
                                            </div>
                                            <small>{{ round($session->getReadingProgress(), 1) }}%</small>
                                        </td>
                                        <td>{{ $session->last_accessed_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Denda Sudah Dibayar</h6>
                    <h4>Rp {{ number_format($stats['total_fines_paid'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Komentar Dibuat</h6>
                    <h4>{{ $stats['comments_made'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Aksi Cepat</h6>
                    <a href="{{ route('books.index') }}" class="btn btn-sm btn-primary">🔍 Cari Buku</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
