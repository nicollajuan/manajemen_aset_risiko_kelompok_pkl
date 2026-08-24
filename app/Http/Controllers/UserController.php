<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna (Khusus Admin SPBE)
     */
    public function index()
    {
        // Hanya Admin yang boleh mengakses halaman ini
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Tim Pengelola SPBE.');
        }

        $users = User::orderBy('role', 'asc')->orderBy('name', 'asc')->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Menyimpan pengguna baru buatan Admin
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'username'   => ['required', 'string', 'max:50', 'unique:users,username'],
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'nip_nik'    => ['nullable', 'string', 'max:50'],
            'unit_kerja' => ['required', 'string', 'max:255'],
            'role'       => ['required', Rule::in(['admin', 'user'])],
            'password'   => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'username'   => strtolower(trim($request->username)),
            'name'       => $request->name,
            'email'      => strtolower(trim($request->email)),
            'nip_nik'    => $request->nip_nik,
            'unit_kerja' => $request->unit_kerja,
            'role'       => $request->role,
            'password'   => Hash::make($request->password),
            'is_active'  => true,
        ]);

        return redirect()->route('users.index')->with('success', 'Akun pengguna unit kerja berhasil didaftarkan!');
    }

    /**
     * Memperbarui data pengguna
     */
    public function update(Request $request, $id)
{
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    $user = User::findOrFail($id);

    $validated = $request->validate([
        'username'   => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
        'name'       => ['required', 'string', 'max:255'],
        'email'      => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        'unit_kerja' => ['required', 'string', 'max:255'],
        'role'       => ['required', Rule::in(['admin', 'user'])],
        'is_active'  => ['required', 'boolean'],
        'password'   => ['nullable', 'string', 'min:6'],
    ]);

    // Simpan nilai baru ke database
    $user->username   = strtolower(trim($request->username));
    $user->name       = $request->name;
    $user->email      = strtolower(trim($request->email));
    $user->unit_kerja = $request->unit_kerja;
    $user->role       = $request->role;
    $user->is_active  = $request->is_active;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }
}