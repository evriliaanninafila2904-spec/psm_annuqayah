<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Auth;

class KegiatanController extends Controller
{
    //
    public function index()
    {
        $kegiatan = Kegiatan::with('creator')->get();
        // dd($kegiatan);
        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'required|string|max:255',
            'jenis_kegiatan' => 'required|in:Latihan,Penampilan,Rapat,Lainnya',
            'deskripsi' => 'nullable|string',
        ]);

        // dd($request->all());

        Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lokasi' => $request->lokasi,
            'created_by' => Auth::user()->id,
            'jenis_kegiatan' => $request->jenis_kegiatan,
            'deskripsi' => $request->deskripsi,

        ]);

        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return response()->json($kegiatan);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'required',
            'jenis_kegiatan' => 'required',
            'deskripsi' => 'nullable'
        ]);

        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update($request->only([
            'nama_kegiatan',
            'tanggal_mulai',
            'tanggal_selesai',
            'lokasi',
            'jenis_kegiatan',
            'deskripsi'
        ]));

        return redirect()->back()->with('success', 'Kegiatan berhasil diupdate.');
    }

    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->delete();

        return redirect()->back()->with('delete', 'Kegiatan berhasil dihapus.');
    }
}
