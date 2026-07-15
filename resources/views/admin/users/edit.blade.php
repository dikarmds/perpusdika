@extends('layouts.app')

@section('title', 'Edit Mahasiswa - ' . $user->name)

@section('content')
<div class="container">
    <h2 class="mb-4">✏️ Edit Mahasiswa: {{ $user->name }}</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap *</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM *</label>
                            <input type="text" name="nim" id="nim" class="form-control @error('nim') is-invalid @enderror" 
                                   value="{{ old('nim', $user->nim) }}" required>
                            @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password (Kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Telepon</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea name="address" id="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role *</label>
                            <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                                <option value="student" @selected(old('role', $user->role) === 'student')>Mahasiswa</option>
                                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_member" id="is_member" class="form-check-input" 
                                       value="1" @checked(old('is_member', $user->is_member))>
                                <label for="is_member" class="form-check-label">
                                    Member (akses penuh e-book)
                                </label>
                            </div>
                        </div>

                        @if($user->is_member && $user->member_until)
                            <div class="mb-3">
                                <label for="member_until" class="form-label">Membership Hingga</label>
                                <input type="date" name="member_until" id="member_until" class="form-control" 
                                       value="{{ old('member_until', $user->member_until->format('Y-m-d')) }}">
                            </div>
                        @endif

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">📊 Statistik User</h6>
                </div>
                <div class="card-body">
                    <p><strong>Total Peminjaman:</strong> {{ $user->loans->count() }}</p>
                    <p><strong>Peminjaman Aktif:</strong> {{ $user->loans()->whereNull('returned_at')->count() }}</p>
                    <p><strong>Denda Belum Bayar:</strong> Rp {{ number_format($user->getTotalUnpaidFines(), 0, ',', '.') }}</p>
                    <p><strong>Komentar:</strong> {{ $user->comments()->count() }}</p>
                    <p><strong>Terdaftar:</strong> {{ $user->created_at->format('d-m-Y H:i') }}</p>
                    <p><strong>Terakhir Update:</strong> {{ $user->updated_at->format('d-m-Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
