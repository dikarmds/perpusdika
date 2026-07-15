@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">📊 Admin Dashboard</h2>

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-primary">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Buku</h6>
                    <h3 class="text-primary">{{ $totalBooks }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-success">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Mahasiswa</h6>
                    <h3 class="text-success">{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h6 class="card-title text-muted">Peminjaman Aktif</h6>
                    <h3 class="text-warning">{{ $totalActiveLoans }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h6 class="card-title text-muted">Terlambat</h6>
                    <h3 class="text-danger">{{ $totalOverdueLoans }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Member Statistics --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Member</h6>
                    <h3 class="text-info">{{ $memberStats['members'] }}</h3>
                    <p class="small text-muted mb-0">Pengguna dengan akses premium</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Non-Member</h6>
                    <h3 class="text-secondary">{{ $memberStats['non_members'] }}</h3>
                    <p class="small text-muted mb-0">Terbatas 5 halaman</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h6 class="card-title text-muted">Denda Belum Bayar</h6>
                    <h3 class="text-warning">Rp {{ number_format($totalUnpaidFines, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-success">
                <div class="card-body">
                    <h6 class="card-title text-muted">Denda Terbayar</h6>
                    <h3 class="text-success">Rp {{ number_format($totalPaidFines, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">📈 Tren Peminjaman (30 Hari Terakhir)</h6>
                </div>
                <div class="card-body">
                    <canvas id="loanTrendsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">📚 Buku Paling Banyak Dipinjam</h6>
                </div>
                <div class="card-body">
                    <canvas id="topBooksChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Loans Table --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">📋 Peminjaman Terbaru</h6>
                    <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Buku</th>
                                <th>Dipinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLoans as $loan)
                                <tr>
                                    <td>{{ $loan->user->name }}</td>
                                    <td>{{ $loan->book->title }}</td>
                                    <td>{{ $loan->loaned_at->format('d-m-Y') }}</td>
                                    <td>{{ $loan->due_date->format('d-m-Y') }}</td>
                                    <td>
                                        @if($loan->isReturned())
                                            <span class="badge bg-secondary">Dikembalikan</span>
                                        @elseif($loan->isOverdue())
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-success">Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Tidak ada data peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Overdue Books Warning --}}
    @if($overdueLoans->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h6 class="mb-0">⚠️ Buku Terlambat ({{ $overdueLoans->count() }})</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mahasiswa</th>
                                    <th>Buku</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Hari Terlambat</th>
                                    <th>Estimasi Denda</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overdueLoans as $loan)
                                    <tr>
                                        <td>{{ $loan->user->name }}</td>
                                        <td>{{ $loan->book->title }}</td>
                                        <td>{{ $loan->due_date->format('d-m-Y') }}</td>
                                        <td><strong class="text-danger">{{ $loan->overdueDays() }} hari</strong></td>
                                        <td>Rp {{ number_format($loan->calculateFineAmount(), 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-danger">Lihat</a>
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

    {{-- Management Links --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">⚙️ Manajemen</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">➕ Tambah Buku</a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary">👥 Kelola Mahasiswa</a>
                    <a href="{{ route('admin.fines.index') }}" class="btn btn-warning">💰 Kelola Denda</a>
                    <a href="{{ route('admin.loans.create') }}" class="btn btn-success">📚 Buat Peminjaman</a>
                    <a href="{{ route('admin.loans.return-form') }}" class="btn btn-danger">↩️ Proses Pengembalian</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Loan Trends Chart
    const loanTrendsCtx = document.getElementById('loanTrendsChart').getContext('2d');
    new Chart(loanTrendsCtx, {
        type: 'line',
        data: {
            labels: @json($loanTrends['labels']),
            datasets: [{
                label: 'Peminjaman',
                data: @json($loanTrends['data']),
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: '#0d6efd',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Top Books Chart
    const topBooksCtx = document.getElementById('topBooksChart').getContext('2d');
    new Chart(topBooksCtx, {
        type: 'doughnut',
        data: {
            labels: @json($mostBorrowedBooks->pluck('title')),
            datasets: [{
                data: @json($mostBorrowedBooks->pluck('loans_count')),
                backgroundColor: [
                    '#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
