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

    @auth
        @if(!auth()->user()->is_member && !auth()->user()->isAdmin())
            <div class="alert alert-warning">
                <strong>⚠️ AKSES TERBATAS</strong><br>
                Anda adalah pengguna non-member. Anda hanya dapat membaca halaman pertama <strong>5 halaman</strong>.<br>
                <a href="#" class="alert-link">Upgrade membership sekarang</a> untuk membaca seluruh buku.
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
                    <strong>Akses Ditolak!</strong> Anda sudah mencapai batas halaman maksimal untuk non-member (5 halaman).
                    <a href="#" class="alert-link">Upgrade ke member sekarang</a>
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
                            <strong>Status Membership:</strong><br>
                            @if(auth()->user()->is_member)
                                <span class="badge bg-success">✓ Member</span>
                                @if(auth()->user()->member_until)
                                    <br><small>Hingga: {{ auth()->user()->member_until->format('d-m-Y') }}</small>
                                @endif
                            @else
                                <span class="badge bg-warning">Non-Member</span>
                                <br><small class="text-danger">Terbatas 5 halaman</small>
                            @endif
                        </p>

                        <hr>

                        <p class="mb-0">
                            <strong>Batas Halaman Bacaan:</strong><br>
                            @if(auth()->user()->is_member || auth()->user()->isAdmin())
                                <span class="badge bg-success">Tidak Terbatas</span>
                            @else
                                <span class="badge bg-warning">Maksimal 5 Halaman</span>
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
    @else
        <div class="alert alert-danger">
            <a href="{{ route('login') }}">Login</a> untuk membaca PDF
        </div>
    @endauth
</div>

{{-- PDF.js Library --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    // Set worker for PDF.js
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    const pdfUrl = @json($pdfUrl);
    const isMember = @json(auth()->user()->is_member || auth()->user()->isAdmin());
    const maxPagesNonMember = 5;
    let currentPage = {{ $readingSession->current_page ?? 1 }};
    let pdfDoc = null;
    let totalPages = 0;

    // Load PDF
    pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
        pdfDoc = pdf;
        totalPages = pdf.numPages;
        document.getElementById('page-count').textContent = totalPages;
        renderPage(currentPage);

        // Update server with total pages
        updateReadingProgress(currentPage, totalPages);
    }).catch(err => {
        console.error('Error loading PDF:', err);
        alert('Gagal memuat PDF. Silakan coba lagi.');
    });

    function renderPage(pageNum) {
        // Check access limit for non-members
        if (!isMember && pageNum > maxPagesNonMember) {
            document.getElementById('premium-warning').style.display = 'block';
            document.getElementById('prev-page').disabled = true;
            document.getElementById('next-page').disabled = true;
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
                pages_read: Math.max(pageNum, {{ $readingSession->pages_read ?? 0 }}),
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

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') document.getElementById('prev-page').click();
        if (e.key === 'ArrowRight') document.getElementById('next-page').click();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
