@extends('layouts.app')

@section('content')

<style>
    :root {
        --ink: #1C2541;
        --slate: #3A506B;
        --amber: #F4A300;
        --amber-dark: #C97F00;
        --paper: #F8F7F4;
        --line: #E6E3DA;
    }

    .catalog-sticky {
        position: sticky;
        top: 0;
        z-index: 1040;
        background: rgba(248, 247, 244, 0.95);
        backdrop-filter: blur(8px);
        padding: 0.75rem 0 1rem;
        margin-bottom: 1.25rem;
    }

    .catalog-hero {
        background: linear-gradient(135deg, var(--ink) 0%, var(--slate) 100%);
        border-radius: 20px;
        padding: 2.5rem clamp(1.25rem, 4vw, 3rem);
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .catalog-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            repeating-linear-gradient(90deg, rgba(255,255,255,0.05) 0 2px, transparent 2px 26px);
        pointer-events: none;
    }

    .catalog-hero h2 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(1.75rem, 3vw, 2.5rem);
        letter-spacing: -0.01em;
    }

    .catalog-hero p {
        color: rgba(255,255,255,0.75);
        max-width: 42ch;
    }

    .hero-actions .btn {
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.5rem 1.15rem;
        border: 1.5px solid rgba(255,255,255,0.35);
        color: #fff;
        transition: all .18s ease;
    }

    .hero-actions .btn:hover {
        background: #fff;
        color: var(--ink);
        border-color: #fff;
    }

    .hero-actions .btn.active-filter {
        background: var(--amber);
        border-color: var(--amber);
        color: var(--ink);
    }

    .search-panel {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 1rem;
        box-shadow: 0 4px 18px rgba(28, 37, 65, 0.05);
        margin-bottom: 0;
    }

    .search-panel .form-control,
    .search-panel .form-select {
        border-radius: 10px;
        border-color: var(--line);
        padding: 0.6rem 0.9rem;
    }

    .search-panel .form-control:focus,
    .search-panel .form-select:focus {
        border-color: var(--amber);
        box-shadow: 0 0 0 3px rgba(244, 163, 0, 0.15);
    }

    .search-panel .btn-search {
        background: var(--ink);
        border: none;
        border-radius: 10px;
        color: #fff;
        font-weight: 600;
        transition: background .18s ease;
    }

    .search-panel .btn-search:hover {
        background: var(--slate);
        color: #fff;
    }

    .book-card {
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        transition: transform .2s ease, box-shadow .2s ease;
        position: relative;
    }

    .book-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 28px rgba(28, 37, 65, 0.12);
    }

    .book-cover-wrap {
        position: relative;
        height: 230px;
        background: var(--paper);
        overflow: hidden;
    }

    .book-cover-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .book-card:hover .book-cover-wrap img {
        transform: scale(1.05);
    }

    .book-cover-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--slate);
        font-size: 0.85rem;
        background: repeating-linear-gradient(45deg, var(--paper), var(--paper) 10px, #f0eee7 10px, #f0eee7 20px);
    }

    .badge-genre {
        background: rgba(58, 80, 107, 0.1);
        color: var(--slate);
        font-weight: 600;
        font-size: 0.72rem;
        letter-spacing: .02em;
        padding: 0.4em 0.7em;
        border-radius: 999px;
    }

    .badge-type {
        font-weight: 600;
        font-size: 0.72rem;
        letter-spacing: .02em;
        padding: 0.4em 0.7em;
        border-radius: 999px;
    }

    .badge-type.ebook { background: #E4F5EA; color: #1E7A46; }
    .badge-type.fisik { background: #EEECE6; color: var(--slate); }

    .book-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.08rem;
        line-height: 1.35;
        color: var(--ink);
    }

    .book-meta {
        font-size: 0.82rem;
        color: var(--slate);
    }

    .book-meta li {
        display: flex;
        justify-content: space-between;
        padding: 0.15rem 0;
        border-bottom: 1px dashed var(--line);
    }

    .book-meta li:last-child { border-bottom: none; }

    .stock-pill {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.15em 0.55em;
        border-radius: 999px;
    }

    .stock-pill.in-stock { background: #E4F5EA; color: #1E7A46; }
    .stock-pill.out-of-stock { background: #FBE9E7; color: #C0392B; }

    .btn-read {
        background: var(--amber);
        border: none;
        color: var(--ink);
        font-weight: 700;
        border-radius: 10px;
        transition: background .18s ease;
    }

    .btn-read:hover { background: var(--amber-dark); color: #fff; }

    .btn-detail {
        border: 1.5px solid var(--ink);
        color: var(--ink);
        font-weight: 600;
        border-radius: 10px;
        background: transparent;
        transition: all .18s ease;
    }

    .btn-detail:hover { background: var(--ink); color: #fff; }

    .empty-state {
        text-align: center;
        padding: 4rem 1.5rem;
        background: #fff;
        border: 1px dashed var(--line);
        border-radius: 16px;
        color: var(--slate);
    }

    .empty-state .icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    @media (max-width: 575.98px) {
        .catalog-hero { text-align: center; }
        .hero-actions { justify-content: center; }
    }
</style>

<div class="py-2">

    <div class="catalog-sticky">
        <div class="catalog-hero d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h2 class="fw-bold mb-2">Perpus Digital by Dika</h2>
                <p class="mb-0">Temukan koleksi buku favorit Anda, termasuk pilihan ebook yang siap dibaca kapan saja.</p>
            </div>
            <div class="d-flex flex-wrap gap-2 hero-actions">
                <a href="{{ route('catalog') }}" class="btn btn-sm {{ !request('type') ? 'active-filter' : '' }}">Semua Buku</a>
                <a href="{{ route('catalog', ['type' => 'ebook']) }}" class="btn btn-sm {{ request('type') === 'ebook' ? 'active-filter' : '' }}">Ebook</a>
            </div>
        </div>

        <form method="GET" action="{{ route('catalog') }}" class="search-panel">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-7">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul, penulis, penerbit, atau ISBN&hellip;" value="{{ request('search') }}">
                </div>
                <div class="col-7 col-md-3">
                    <select name="type" class="form-select">
                        <option value="">Semua tipe</option>
                        <option value="ebook" {{ request('type') === 'ebook' ? 'selected' : '' }}>Ebook</option>
                    </select>
                </div>
                <div class="col-5 col-md-2">
                    <button type="submit" class="btn btn-search w-100">Cari</button>
                </div>
            </div>
        </form>
    </div>

    @if($recommendedBooks->isNotEmpty())
        <section class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0" style="color: var(--ink);">Buku Rekomendasi</h4>
                <span class="text-muted small">Berdasarkan jumlah peminjaman & pembacaan</span>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach($recommendedBooks as $book)
                    <div class="col">
                        <div class="card book-card h-100">
                            <div class="book-cover-wrap">
                                @if($book->hasCover())
                                    <img src="{{ $book->getCoverUrl() }}" alt="Cover {{ $book->title }}" loading="lazy">
                                @else
                                    <div class="book-cover-placeholder">Cover belum tersedia</div>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                                    <span class="badge-genre">{{ $book->getGenreLabelAttribute() }}</span>
                                    <span class="badge-type {{ $book->isEbook() ? 'ebook' : 'fisik' }}">{{ $book->getTypeLabel() }}</span>
                                </div>
                                <h5 class="book-title fw-bold mb-2">{{ $book->title }}</h5>
                                <p class="text-muted small mb-3">{{ Str::limit($book->description ?? 'Tidak ada deskripsi', 80) }}</p>
                                <div class="small text-muted mb-3">
                                    <div>Dipinjam: {{ $book->loans_count }}x</div>
                                    <div>Dibaca: {{ $book->reading_sessions_count }}x</div>
                                </div>
                                <div class="mt-auto">
                                    @if($book->hasPDF())
                                        <a href="{{ route('books.pdf', $book) }}" class="btn btn-read btn-sm w-100">Baca Sekarang</a>
                                    @else
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-detail btn-sm w-100">Lihat Detail</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($books->isEmpty())
        <div class="empty-state">
            <span class="icon">&#128218;</span>
            <h5 class="fw-bold mb-1" style="color: var(--ink);">Belum ada buku ditemukan</h5>
            <p class="mb-0">Coba ubah kata kunci pencarian atau pilih filter tipe lain.</p>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
            @foreach($books as $book)
                <div class="col">
                    <div class="card book-card h-100">
                        <div class="book-cover-wrap">
                            @if($book->hasCover())
                                <img src="{{ $book->getCoverUrl() }}" alt="Cover {{ $book->title }}" loading="lazy">
                            @else
                                <div class="book-cover-placeholder">Cover belum tersedia</div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                                <span class="badge-genre">{{ $book->getGenreLabelAttribute() }}</span>
                                <span class="badge-type {{ $book->isEbook() ? 'ebook' : 'fisik' }}">{{ $book->getTypeLabel() }}</span>
                            </div>

                            <h5 class="book-title fw-bold mb-2">{{ $book->title }}</h5>
                            <p class="text-muted small mb-3">{{ Str::limit($book->description ?? 'Tidak ada deskripsi', 90) }}</p>

                            <ul class="list-unstyled book-meta mb-3">
                                <li><span>Penulis</span> <strong class="text-end">{{ $book->author }}</strong></li>
                                <li><span>Penerbit</span> <strong class="text-end">{{ $book->publisher ?? '-' }}</strong></li>
                                <li>
                                    <span>Ketersediaan</span>
                                    <span class="stock-pill {{ $book->available > 0 ? 'in-stock' : 'out-of-stock' }}">
                                        {{ $book->available }} / {{ $book->copies }} ready
                                    </span>
                                </li>
                            </ul>

                            <div class="mt-auto">
                                @if($book->hasPDF())
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('books.pdf', $book) }}" class="btn btn-read btn-sm">Baca Sekarang</a>
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-detail btn-sm">Lihat Detail</a>
                                    </div>
                                @else
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-detail btn-sm w-100">Lihat Detail</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($books instanceof \Illuminate\Contracts\Pagination\Paginator || method_exists($books, 'links'))
            <div class="mt-4 d-flex justify-content-center">
                {{ $books->links() ?? '' }}
            </div>
        @endif
    @endif
</div>
@endsection