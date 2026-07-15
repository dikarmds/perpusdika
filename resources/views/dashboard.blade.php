@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4">Selamat datang, {{ $user->name }}!</h1>
                <p class="text-muted">Modul Dashboard menampilkan ringkasan buku, peminjaman, pengembalian, denda, dan notifikasi.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-primary shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Buku</h5>
                <p class="display-6 mb-0">{{ $booksCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-warning shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Peminjaman Aktif</h5>
                <p class="display-6 mb-0">{{ $activeLoans }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Terlambat</h5>
                <p class="display-6 mb-0">{{ $overdueLoans }}</p>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Notifikasi</h5>
                <p class="mb-0">Ada {{ $dueSoon }} transaksi jatuh tempo dalam 3 hari ke depan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
