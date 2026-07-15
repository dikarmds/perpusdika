@extends('layouts.app')

@section('title', 'Kelola Mahasiswa')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>👥 Manajemen Mahasiswa</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">➕ Tambah Mahasiswa</a>
    </div>

    {{-- Search & Filter --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, email, NIM..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-control">
                        <option value="">Semua Role</option>
                        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                        <option value="student" @selected(request('role') === 'student')>Mahasiswa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="membership" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="member" @selected(request('membership') === 'member')>Member</option>
                        <option value="non-member" @selected(request('membership') === 'non-member')>Non-Member</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">🔍 Cari</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Membership</th>
                        <th>Telepon</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->nim }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->isAdmin())
                                    <span class="badge bg-danger">Admin</span>
                                @else
                                    <span class="badge bg-info">Mahasiswa</span>
                                @endif
                            </td>
                            <td>
                                @if($user->is_member)
                                    <span class="badge bg-success">✓ Member</span>
                                    @if($user->member_until)
                                        <br><small class="text-muted">{{ $user->member_until->format('d-m-Y') }}</small>
                                    @endif
                                @else
                                    <span class="badge bg-warning">Non-Member</span>
                                @endif
                            </td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td><small>{{ $user->created_at->format('d-m-Y') }}</small></td>
                            <td>
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">✏️</a>
                                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" 
                                        data-bs-target="#membershipModal{{ $user->id }}" title="Toggle Membership">
                                    💳
                                </button>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin hapus user?')" title="Hapus">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- Membership Modal --}}
                        <div class="modal fade" id="membershipModal{{ $user->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title">Ubah Status Membership</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Ubah status membership untuk {{ $user->name }}?</p>
                                        <p class="small text-muted">
                                            Status saat ini: <strong>{{ $user->is_member ? 'Member' : 'Non-Member' }}</strong>
                                        </p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <form action="{{ route('admin.users.toggle-member', $user) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">
                                                Ubah Status
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">Tidak ada data mahasiswa</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
