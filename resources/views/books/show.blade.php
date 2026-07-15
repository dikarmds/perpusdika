@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $book->title }}</h1>
            <p class="text-muted">{{ $book->author }} @if($book->year)• {{ $book->year }}@endif</p>
            @if($book->isbn)
                <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
            @endif
            
            <div class="mt-3">
                @if($book->description)
                    <p>{{ $book->description }}</p>
                @endif
            </div>

            <div class="mt-4">
                <p><strong>Status:</strong> 
                    @if($isAvailable)
                        <span class="badge bg-success">Tersedia ({{ $book->available }} dari {{ $book->copies }} eksemplar)</span>
                    @else
                        <span class="badge bg-danger">Tidak Tersedia</span>
                    @endif
                </p>
                <p><strong>Rata-rata Rating:</strong> ⭐ {{ $book->getAverageRating() }}/5</p>
                <p><strong>Total Peminjaman:</strong> {{ $book->getTotalLoans() }}</p>
                <p><strong>Biaya Peminjaman:</strong> Rp 10.000 per buku</p>
                <p><strong>Denda Keterlambatan:</strong> Rp 2.000 / hari</p>
                <p><strong>Denda Kehilangan:</strong> Rp 100.000</p>
            </div>

            {{-- Loan/Borrow Section --}}
            <div class="mt-4">
                @auth
                    @if(auth()->user()->isAdmin())
                        <div class="alert alert-info">Anda adalah admin</div>
                    @else
                        @if($userLoan)
                            <div class="alert alert-success">
                                <p class="mb-2"><strong>Anda sedang meminjam buku ini!</strong></p>
                                <p class="mb-2">Pengembalian maksimal: <strong>{{ $userLoan->due_date->format('d-m-Y') }}</strong></p>
                                @if($userLoan->isOverdue())
                                    <p class="mb-2 text-danger">⚠️ Buku ini TERLAMBAT! Keterlambatan: {{ $userLoan->overdueDays() }} hari</p>
                                @elseif($userLoan->daysUntilDue() <= 3)
                                    <p class="mb-2 text-warning">⚠️ Buku akan jatuh tempo dalam {{ $userLoan->daysUntilDue() }} hari</p>
                                @endif
                                <div class="mt-2">
                                    @if($canReadPDF && $book->hasPDF())
                                        <a href="{{ route('books.pdf', $book) }}" class="btn btn-primary btn-sm">
                                            📄 Baca PDF
                                        </a>
                                    @endif
                                    @if(!$userLoan->isOverdue())
                                        <form action="{{ route('loans.extend', $userLoan) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">Perpanjang 7 Hari</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('loans.return', $userLoan) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Kembalikan</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            @if($isAvailable)
                                <form action="{{ route('loans.borrow', $book) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg">
                                        📚 Pinjam Buku
                                    </button>
                                </form>
                            @endif
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login untuk Meminjam</a>
                @endauth
            </div>
        </div>

        <div class="col-md-4">
            @if($book->hasPDF())
                <div class="alert alert-info">
                    📄 PDF tersedia untuk buku ini
                </div>
            @endif
            @if($readingSession)
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Progres Membaca</h6>
                        <div class="progress mb-2">
                            <div class="progress-bar" role="progressbar" 
                                 style="width: {{ $readingSession->getReadingProgress() }}%">
                            </div>
                        </div>
                        <p class="small text-muted">
                            Halaman {{ $readingSession->pages_read }} dari {{ $readingSession->total_pages ?? '?' }}
                            ({{ round($readingSession->getReadingProgress(), 1) }}%)
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Comments Section --}}
    <div class="row mt-5">
        <div class="col-md-8">
            <h3>Komentar & Rating ({{ $comments->total() }})</h3>

            @auth
                <div class="card mb-4">
                    <div class="card-body">
                        <h6>Tulis Komentar</h6>
                        <form action="{{ route('comments.store', $book) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating</label>
                                <select name="rating" id="rating" class="form-control">
                                    <option value="">Pilih rating (opsional)</option>
                                    <option value="1">⭐ (1)</option>
                                    <option value="2">⭐⭐ (2)</option>
                                    <option value="3">⭐⭐⭐ (3)</option>
                                    <option value="4">⭐⭐⭐⭐ (4)</option>
                                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Komentar</label>
                                <textarea name="content" id="content" class="form-control" rows="3" 
                                          placeholder="Bagikan pendapat Anda tentang buku ini..." required></textarea>
                                @error('content')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
                        </form>
                    </div>
                </div>
            @else
                <p class="alert alert-info"><a href="{{ route('login') }}">Login</a> untuk menulis komentar</p>
            @endauth

            {{-- Display Comments --}}
            <div>
                @forelse($comments as $comment)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="card-title mb-1">{{ $comment->user->name }}</h6>
                                    @if($comment->rating)
                                        <p class="mb-2">
                                            @for($i = 0; $i < $comment->rating; $i++)
                                                ⭐
                                            @endfor
                                        </p>
                                    @endif
                                    <p class="card-text">{{ $comment->content }}</p>
                                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                @if(auth()->user()?->id === $comment->user_id || auth()->user()?->isAdmin())
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown">
                                            ⋮
                                        </button>
                                        <ul class="dropdown-menu">
                                            @if(auth()->user()?->id === $comment->user_id)
                                                <li>
                                                    <form action="{{ route('comments.update', $comment) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="dropdown-item">Edit</button>
                                                    </form>
                                                </li>
                                            @endif
                                            <li>
                                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('Yakin hapus komentar?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($comments->hasPages())
                <div class="mt-3">
                    {{ $comments->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
