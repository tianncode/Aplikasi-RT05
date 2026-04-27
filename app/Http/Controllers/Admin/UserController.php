<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        $data = User::with('penduduk')
            ->latest()
            ->paginate(10);

        return Inertia::render('Admin/User/Index', [
            'users' => $data,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/User/Create', [
            'penduduk' => Penduduk::select('id', 'nama', 'nik')->get(),
            'roles'    => ['admin', 'petugas', 'warga'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|string|min:8|confirmed',
            'role'         => 'required|in:admin,petugas,warga',
            'penduduk_id'  => 'nullable|exists:penduduk,id',
            'is_active'    => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load('penduduk');

        return Inertia::render('Admin/User/Show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user)
    {
        return Inertia::render('Admin/User/Edit', [
            'user'     => $user,
            'penduduk' => Penduduk::select('id', 'nama', 'nik')->get(),
            'roles'    => ['admin', 'petugas', 'warga'],
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $user->id,
            'password'    => 'nullable|string|min:8|confirmed',
            'role'        => 'required|in:admin,petugas,warga',
            'penduduk_id' => 'nullable|exists:penduduk,id',
            'is_active'   => 'boolean',
        ]);

        // Password hanya diupdate kalau diisi
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Cegah admin hapus dirinya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
