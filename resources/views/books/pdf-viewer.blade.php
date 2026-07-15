@extends('layouts.app')

@section('title', 'Baca: ' . $book->title)

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col">
            <h4>📖 {{ $book->title }}</h4>
            <p class="text-muted">{{ $book->author }}</p>
        </div>
        <div class="col text-end">
            <a href="{{ route('books.show', $book) }}" class="btn btn-outline-secondary btn-sm">Kembali ke Detail</a>
        </div>
    </div>

    @if(!Auth::check())
    <div class="alert alert-warning">
        <strong>⚠️ AKSES PRAKTIK</strong><br>
        Anda dapat membaca preview ebook sampai <strong>1/4 halaman</strong>. Login sebagai mahasiswa untuk membuka akses penuh.
    </div>
@elseif(!auth()->user()->isStudent() && !auth()->user()->isAdmin())
    <div class="alert alert-warning">
        <strong>⚠️ AKSES TERBATAS</strong><br>
        Anda hanya dapat membaca preview ebook sampai <strong>1/4 halaman</strong>. Login sebagai mahasiswa untuk membuka akses penuh.
    </div>
@endif

<div class="row">
            <div class="col-md-9">
                {{-- PDF Viewer using PDF.js --}}
                <div class="card">
                    <div class="card-body p-0">
                        <div id="pdf-container" style="height: 600px; overflow: auto; border: 1px solid #ddd;">
                            <canvas id="pdf-canvas"></canvas>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <button id="prev-page" class="btn btn-sm btn-outline-primary">← Halaman Sebelumnya</button>
                        <span>Halaman <span id="page-num">1</span> dari <span id="page-count">?</span></span>
                        <button id="next-page" class="btn btn-sm btn-outline-primary">Halaman Selanjutnya →</button>
                    </div>
                </div>

                {{-- Premium Access Warning --}}
                <div id="premium-warning" class="alert alert-danger mt-3" style="display: none;">
                    <strong>Akses Ditolak!</strong> Anda sudah mencapai batas preview 1/4 halaman.
                    <div class="mt-2">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login Mahasiswa</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Informasi Bacaan</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Progres:</strong><br>
                            <div class="progress">
                                <div class="progress-bar" id="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted" id="progress-text">0%</small>
                        </p>

                        <hr>

                        <p class="mb-2">
                            <strong>Status Akses:</strong><br>
                            @if(Auth::check() && (auth()->user()->isStudent() || auth()->user()->isAdmin()))
                                <span class="badge bg-success">✓ Akses Penuh</span>
                            @else
                                <span class="badge bg-warning">Preview 1/4 Halaman</span>
                            @endif
                        </p>

                        <hr>

                        <p class="mb-0">
                            <strong>Batas Halaman Bacaan:</strong><br>
                            @if(Auth::check() && (auth()->user()->isStudent() || auth()->user()->isAdmin()))
                                <span class="badge bg-success">Tidak Terbatas</span>
                            @else
                                <span class="badge bg-warning">Maksimal 1/4 Total Halaman</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">Detail Buku</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Pengarang:</strong> {{ $book->author }}</p>
                        <p class="mb-2"><strong>Penerbit:</strong> {{ $book->publisher ?? '-' }}</p>
                        <p class="mb-2"><strong>Tahun:</strong> {{ $book->year ?? '-' }}</p>
                        @if($book->isbn)
                            <p class="mb-0"><strong>ISBN:</strong> {{ $book->isbn }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="loginModalLabel">Akses Penuh Ebook</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Batas preview telah tercapai. Login sebagai mahasiswa untuk membaca seluruh halaman ebook ini.</p>
                <form id="loginForm" method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Login</button>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary">Daftar Akun</a>
                    </div>
                </form>
                <div id="loginError" class="alert alert-danger mt-3" style="display:none;"></div>
            </div>
        </div>
    </div>
</div>

{{-- PDF.js Library --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    // Set worker for PDF.js
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    const pdfUrl = @json($pdfUrl);
    const canReadFull = @json($canReadFull ?? false);
    let currentPage = {{ $readingSession?->current_page ?? 1 }};
    let pdfDoc = null;
    let totalPages = 0;
    let maxPagesPreview = 1;

    // Load PDF
    pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
        pdfDoc = pdf;
        totalPages = pdf.numPages;
        maxPagesPreview = Math.max(1, Math.ceil(totalPages / 4));
        document.getElementById('page-count').textContent = totalPages;
        renderPage(currentPage);

        // Update server with total pages
        updateReadingProgress(currentPage, totalPages);
    }).catch(err => {
        console.error('Error loading PDF:', err);
        alert('Gagal memuat PDF. Silakan coba lagi.');
    });

    function renderPage(pageNum) {
        if (!canReadFull && pageNum > maxPagesPreview) {
            document.getElementById('premium-warning').style.display = 'block';
            document.getElementById('prev-page').disabled = false;
            document.getElementById('next-page').disabled = true;
            const modal = new bootstrap.Modal(document.getElementById('loginModal'));
            modal.show();
            return;
        }

        document.getElementById('premium-warning').style.display = 'none';
        document.getElementById('prev-page').disabled = false;
        document.getElementById('next-page').disabled = false;

        pdfDoc.getPage(pageNum).then(page => {
            const scale = 1.5;
            const viewport = page.getViewport({ scale });
            const canvas = document.getElementById('pdf-canvas');
            const ctx = canvas.getContext('2d');

            canvas.width = viewport.width;
            canvas.height = viewport.height;

            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };

            page.render(renderContext);
        });

        document.getElementById('page-num').textContent = pageNum;
        
        // Update progress
        const progress = Math.round((pageNum / totalPages) * 100);
        document.getElementById('progress-bar').style.width = progress + '%';
        document.getElementById('progress-text').textContent = progress + '%';

        // Update server
        updateReadingProgress(pageNum, totalPages);
    }

    function updateReadingProgress(pageNum, totalPages) {
        fetch('{{ route("books.update-reading-progress", $book) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify({
                current_page: pageNum,
                pages_read: Math.max(pageNum, {{ $readingSession?->pages_read ?? 0 }}),
                total_pages: totalPages
            })
        }).catch(err => console.error('Error updating progress:', err));
    }

    document.getElementById('prev-page').addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderPage(currentPage);
        }
    });

    document.getElementById('next-page').addEventListener('click', () => {
        if (currentPage < totalPages) {
            currentPage++;
            renderPage(currentPage);
        }
    });

    document.getElementById('loginForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const form = e.currentTarget;
        const errorBox = document.getElementById('loginError');

        fetch('{{ route("login.post") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: new URLSearchParams(new FormData(form))
        }).then(response => {
            if (response.ok) {
                window.location.reload();
                return;
            }

            return response.text().then(() => {
                errorBox.textContent = 'Email atau password salah.';
                errorBox.style.display = 'block';
            });
        }).catch(() => {
            errorBox.textContent = 'Login gagal. Coba lagi.';
            errorBox.style.display = 'block';
        });
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') document.getElementById('prev-page').click();
        if (e.key === 'ArrowRight') document.getElementById('next-page').click();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
