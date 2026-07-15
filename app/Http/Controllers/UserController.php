<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected function ensureAdmin()
    {
        if (! Auth::check() || ! Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index()
    {
        $this->ensureAdmin();
        $users = User::where('role', 'student')->orderBy('name')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->ensureAdmin();
        return view('users.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
        ]);

        return redirect()->route('users.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }
}
