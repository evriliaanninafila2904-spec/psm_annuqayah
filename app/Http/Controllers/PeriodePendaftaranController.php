<?php

namespace App\Http\Controllers;

use App\Models\PeriodePendaftaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeriodePendaftaranController extends Controller
{
    public function index()
    {
        $periods = PeriodePendaftaran::orderBy('mulai', 'desc')->get();
        $activePeriod = PeriodePendaftaran::getActivePeriod();

        return view('admin.pendaftaran.index', compact('periods', 'activePeriod'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'mulai' => 'required|date',
            'berakhir' => 'required|date|after:mulai',
        ]);

        // Cek apakah ada periode yang overlapping
        // $overlapping = PeriodePendaftaran::where(function ($query) use ($request) {
        //     $query->whereBetween('mulai', [$request->mulai, $request->berakhir])
        //         ->orWhereBetween('berakhir', [$request->mulai, $request->berakhir])
        //         ->orWhere(function ($query) use ($request) {
        //             $query->where('mulai', '<=', $request->mulai)
        //                 ->where('berakhir', '>=', $request->berakhir);
        //         });
        // })->exists();
        $overlapping = PeriodePendaftaran::where('berakhir', '>=', $request->mulai)
            ->where('mulai', '<=', $request->berakhir)
            ->exists();


        if ($overlapping) {
            return back()->with('error', 'Periode pendaftaran overlapping dengan periode yang sudah ada.');
        }

        PeriodePendaftaran::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'mulai' => $request->mulai,
            'berakhir' => $request->berakhir,
            'status' => true
        ]);

        return back()->with('success', 'Periode pendaftaran berhasil dibuat');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'mulai' => 'required|date',
            'berakhir' => 'required|date|after:mulai',
        ]);

        $period = PeriodePendaftaran::findOrFail($id);

        // Cek overlapping kecuali dengan periode sendiri
        $overlapping = PeriodePendaftaran::where('id', '!=', $id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('mulai', [$request->mulai, $request->berakhir])
                    ->orWhereBetween('berakhir', [$request->mulai, $request->berakhir])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('mulai', '<=', $request->mulai)
                            ->where('berakhir', '>=', $request->berakhir);
                    });
            })->exists();

        if ($overlapping) {
            return back()->with('error', 'Periode pendaftaran overlapping dengan periode yang sudah ada.');
        }

        $period->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'mulai' => $request->mulai,
            'berakhir' => $request->berakhir
        ]);

        return back()->with('success', 'Periode pendaftaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $period = PeriodePendaftaran::findOrFail($id);

        // Cek jika periode sedang aktif
        if ($period->isActive()) {
            return back()->with('error', 'Tidak dapat menghapus periode yang sedang aktif.');
        }

        $period->delete();

        return back()->with('success', 'Periode pendaftaran berhasil dihapus');
    }

    public function toggleStatus($id)
    {
        $period = PeriodePendaftaran::findOrFail($id);

        // Jika mengaktifkan periode, nonaktifkan semua periode lain
        if (!$period->status) {
            PeriodePendaftaran::where('id', '!=', $id)->update(['status' => false]);
        }

        $period->status = !$period->status;
        $period->save();

        $action = $period->status ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Periode pendaftaran berhasil $action");
    }

    // API untuk mengecek status pendaftaran
    public function checkStatus()
    {
        $activePeriod = PeriodePendaftaran::getActivePeriod();

        return response()->json([
            'is_open' => !is_null($activePeriod),
            'period' => $activePeriod,
            'message' => $activePeriod
                ? 'Pendaftaran sedang dibuka'
                : 'Pendaftaran sedang ditutup'
        ]);
    }
}
