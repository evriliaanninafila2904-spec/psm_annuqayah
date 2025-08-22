<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnggotaController extends Controller
{
    //
    public function index()
    {
        $users = User::all();
        $anggota = Anggota::with('user')->get();
        return view('admin.anggota.index', compact('users', 'anggota'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.anggota.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nim' => 'required|unique:anggota,nim',
            'jurusan' => 'required',
            'angkatan' => 'required',
            'posisi_suara' => 'required|in:Sopran,Alto,Tenor,Bass',
        ]);

        Anggota::create($request->all());


        return redirect()->back()->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = Anggota::with('user')->findOrFail($id);
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nim' => 'required|unique:anggota,nim,' . $anggota->id,
            'jurusan' => 'required',
            'angkatan' => 'required',
            'posisi_suara' => 'required|in:Sopran,Alto,Tenor,Bass',
        ]);

        $anggota->update($request->all());

        return redirect()->back()->with('success', 'Data anggota berhasil diperbarui.');
    }

    // public function destroy($id)
    // {
    //     Anggota::destroy($id);
    //     return redirect()->back()->with('delete', 'Data anggota berhasil dihapus.');
    // }
    public function keluarkan($id)
    {
        // dd($anggota);
        DB::transaction(function () use ($id) {
            $anggota = Anggota::findOrFail($id)->with('pendaftaran')->first();

            // update status di pendaftaran
            $anggota->pendaftaran->update(['status' => 'dikeluarkan']);

            // hapus dari tabel anggota
            $anggota->delete();
        });

        return  redirect()->back()->with('success', 'Anggota dikeluarkan!');
    }
}
