<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManajemenUser extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.manajamen-user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.manajamen-user.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nim' => 'required|string|max:20|unique:users,nim',
            'pondok' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
            'fakultas' => 'required|string|max:100',
            'password' => 'required|string|min:8|confirmed',
            'alamat' => 'required|string',
            'no_whatsapp' => 'required|string|max:20',
            'role' => 'required|in:admin,anggota,staff,dosen,mahasiswa', // sesuaikan dengan role yang ada
        ]);

        // 2. Simpan ke database
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nim' => $validated['nim'],
            'pondok' => $validated['pondok'],
            'prodi' => $validated['prodi'],
            'fakultas' => $validated['fakultas'],
            'status_aktif' => 1,
            'password' => Hash::make($validated['password']),
            'alamat' => $validated['alamat'],
            'no_whatsapp' => $validated['no_whatsapp'],
            'role' => $validated['role'],
        ]);

        // 3. Redirect / response
        return redirect()->route('admin.user-manajemen')->with('success', 'User berhasil ditambahkan');
    }


    public function edit(User $user)
    {
        return view('admin.manajamen-user.edit', compact('user'));
    }
    public function update(Request $request, User $user)
    {
        // Validasi input
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $user->id, // email unik kecuali email user sendiri
            'nim'               => 'required|string|max:50|unique:users,nim,' . $user->id,
            'pondok'            => 'nullable|string|max:100',
            'prodi'             => 'nullable|string|max:100',
            'fakultas'          => 'nullable|string|max:100',
            'alamat'            => 'nullable|string|max:255',
            'no_whatsapp'       => 'nullable|string|max:20',
            'role'              => 'required|string',
            'password'          => 'nullable|confirmed|min:6', // boleh kosong kalau tidak ganti password
        ]);

        // Jika ada password baru, enkripsi. Kalau tidak, hapus dari array
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Update data user
        $user->update($validated);

        return redirect()->route('admin.user-manajemen')->with('success', 'Data user berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        // Tambahkan kode untuk redirect atau menampilkan pesan sukses
        return redirect()->route('admin.user-manajemen')->with('success', 'Pengguna berhasil dihapus');
    }
}
