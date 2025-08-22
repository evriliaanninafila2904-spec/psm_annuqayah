<?php

namespace App\Http\Controllers;

use App\Models\Struktur;
use App\Models\Devisi;
use App\Models\User;
use Illuminate\Http\Request;

class StrukturController extends Controller
{
    public function index()
    {
        $struktur = Struktur::with('devisi')->get();

        $devisi = Devisi::all();

        $anggota = User::where('role', 'Anggota')->get();
        // dd($anggota);

        return view('admin.struktur.index', compact('struktur', 'devisi', 'anggota'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'user_id' => 'required|string|max:255',
            'devisi_id' => 'required|exists:devisi,id',
            'status' => 'required|in:Ketua,Anggota',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        // dd($request->all());

        $data = $request->only(['user_id', 'devisi_id', 'status']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/struktur'), $filename);
            $data['gambar'] = 'uploads/struktur/' . $filename;
        }

        Struktur::create($data);

        return redirect()->back()->with('success', 'Struktur berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $struktur = Struktur::findOrFail($id);
        return response()->json($struktur);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'devisi_id' => 'required|exists:devisi,id',
            'status' => 'required|in:Ketua,Anggota',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $struktur = Struktur::findOrFail($id);
        $data = $request->only(['devisi_id', 'status']);

        if ($request->hasFile('gambar')) {
            // Optional: unlink($struktur->gambar) if you want to delete the old one
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/struktur'), $filename);
            $data['gambar'] = 'uploads/struktur/' . $filename;
        }

        $struktur->update($data);

        return redirect()->back()->with('success', 'Struktur berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $struktur = Struktur::findOrFail($id);
        if ($struktur->gambar && file_exists(public_path($struktur->gambar))) {
            unlink(public_path($struktur->gambar));
        }
        $struktur->delete();

        return redirect()->back()->with('delete', 'Struktur berhasil dihapus.');
    }
}
