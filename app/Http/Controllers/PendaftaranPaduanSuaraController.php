<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\PendaftaranPaduanSuara;
use App\Models\PeriodePendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class PendaftaranPaduanSuaraController extends Controller
{
    public function index()
    {

        $pendaftar_baru = PendaftaranPaduanSuara::latest()->with('user')->get();
        // dd($pendaftar_baru);
        return view('paduan-suara.index', compact('pendaftar_baru'));
    }
    public function create()
    {
        // Cek apakah ada periode pendaftaran aktif
        $today = Carbon::now('Asia/Jakarta')->toDateString(); // sekarang WIB

        $activePeriod = PeriodePendaftaran::whereDate('mulai', '<=', $today)
            ->whereDate('berakhir', '>=', $today)
            ->first();

        // dd($today, $activePeriod);

        if (!$activePeriod) {
            return redirect()->route('home')
                ->with('error', 'Pendaftaran sedang ditutup. Tidak ada periode pendaftaran yang aktif.');
        }

        // Ambil pendaftaran terakhir user untuk periode aktif
        if ($activePeriod) {
            $registered = PendaftaranPaduanSuara::where('user_id', Auth::id())
                ->where('periode_id', $activePeriod->id)
                ->latest('id')
                ->first();
        }

        $showForm = true;
        $message = null;

        if ($registered) {
            if (in_array($registered->status, ['pending', 'diterima', 'ditolak'])) {
                $showForm = false;

                // Pesan sesuai status
                switch ($registered->status) {
                    case 'pending':
                        $message = 'Anda sudah mendaftar pada periode ini. Status: Menunggu review.';
                        break;
                    case 'diterima':
                        $message = 'Selamat! Pendaftaran Anda telah diterima.';
                        break;
                    case 'ditolak':
                        $message = 'Pendaftaran Anda pada periode ini ditolak.';
                        break;
                }
            }

            // Kalau status terakhir dikeluarkan, boleh daftar ulang
            if ($registered->status === 'dikeluarkan') {
                $showForm = true;
                $message = 'Anda dapat mendaftar ulang untuk periode ini.';
            }
        }

        return view('paduan-suara.create', compact(
            'registered',
            'showForm',
            'message',
            'activePeriod'
        ));
    }


    public function store(Request $request)
    {
        // Cek apakah ada periode aktif
        $today = Carbon::now('Asia/Jakarta')->toDateString(); // sekarang WIB

        $activePeriod = PeriodePendaftaran::whereDate('mulai', '<=', $today)
            ->whereDate('berakhir', '>=', $today)
            ->first();

        // dd($activePeriod);
        if (!$activePeriod) {
            return redirect()->route('home')
                ->with('error', 'Pendaftaran sedang ditutup. Tidak ada periode pendaftaran yang aktif.');
        }

        $request->validate([
            'alasan' => 'required|string|min:10|max:1000',
        ]);
        // dd($request->all());
        // Cek apakah sudah mendaftar di periode aktif
        $existing = PendaftaranPaduanSuara::where('user_id', Auth::user()->id)
            ->where('periode_id', $activePeriod->id)
            ->first();

        if ($existing && in_array($existing->status, ['pending', 'diterima'])) {
            return redirect()->route('user.pendaftaran.status')
                ->with('error', 'Anda sudah melakukan pendaftaran pada periode ini.');
        }

        // Jika status sebelumnya 'ditolak' atau 'dikeluarkan', update datanya
        if ($existing && in_array($existing->status, ['ditolak', 'dikeluarkan'])) {
            $existing->update([
                'alasan_daftar' => $request->alasan_daftar,
                'status' => 'pending',
                'updated_at' => now()
            ]);

            return redirect()->route('user.pendaftaran.status')
                ->with('success', 'Pendaftaran ulang berhasil dikirim. Tunggu konfirmasi admin.');
        }

        // Buat pendaftaran baru
        $pendaftaran = PendaftaranPaduanSuara::create([
            'user_id' => Auth::id(),
            'periode_id' => $activePeriod->id,
            'alasan_daftar' => $request->alasan,
            'status' => 'pending'
        ]);

        return redirect()->back()
            ->with('success', 'Pendaftaran berhasil dikirim. Tunggu konfirmasi admin.');
    }

    public function updateStatus(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $pendaftaran = PendaftaranPaduanSuara::findOrFail($id);

            // Update status
            $pendaftaran->update([
                "status" => $request->status
            ]);

            // Jika status diterima, tambahkan ke tabel anggota
            if ($request->status === 'diterima') {
                // Pastikan tidak ganda
                $exists = Anggota::where('user_id', $pendaftaran->user_id)->exists();
                if (! $exists) {
                    Anggota::create([
                        "user_id" => $pendaftaran->user_id,
                        'pendaftaran_id' => $pendaftaran->id
                    ]);
                }
            }
        });

        return redirect()->route('admin.pendaftar-baru')
            ->with('success', 'Pendaftaran berhasil diubah');
    }

    public function status()
    {
        $pendaftaran = PendaftaranPaduanSuara::with(['user', 'periode'])
            ->where('user_id', Auth::id())
            ->latest('id')
            ->first();

        $activePeriod = PeriodePendaftaran::getActivePeriod();

        return view('pendaftaran.status', compact('pendaftaran', 'activePeriod'));
    }
    public function destroy($id)
    {
        PendaftaranPaduanSuara::destroy($id);
        return redirect()->back()->with('delete', 'Data anggota berhasil dihapus.');
    }
}
