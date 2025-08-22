<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifikasi;
use App\Models\User;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class NotifikasiController extends Controller
{
    protected $wa;

    public function __construct(WhatsappService $wa)
    {
        $this->wa = $wa;
    }

    public function index()
    {
        $users = User::all();

        $response = Http::get(env('WA_GATEWAY_URL') . '/get-qr');

        $qr = null;
        if ($response->successful() && $response['status']) {
            $qr = $response['qr']; // ambil base64 QR
        }

        return view('admin.notifikasi.index', compact('users', 'qr'));
    }


    // public function kirim(Request $request)
    // {
    //     $request->validate([
    //         'judul' => 'required',
    //         'isi_pesan' => 'required',
    //         'jenis' => 'required',
    //         'via' => 'required',
    //         'user_id' => 'nullable|exists:users,id',
    //     ]);

    //     $user = $request->filled('user_id')
    //         ? User::where('id', $request->user_id)->first()
    //         : User::all();

    //     // dd($request);
    //     if ($request->via === 'email') {
    //         if ($user) {
    //             // kirim ke user tertentu
    //             Mail::raw($request->isi_pesan, function ($message) use ($user, $request) {
    //                 $message->to($user->email)
    //                     ->subject($request->judul);
    //             });

    //             Notifikasi::create([
    //                 'user_id' => $user->id,
    //                 'judul' => $request->judul,
    //                 'isi_pesan' => $request->isi_pesan,
    //                 'jenis' => $request->jenis,
    //                 'via' => $request->via,
    //                 'dikirim_pada' => now(),
    //             ]);
    //         } else {
    //             // broadcast ke semua user
    //             $users = User::all();
    //             foreach ($users as $u) {
    //                 Mail::raw($request->isi_pesan, function ($message) use ($u, $request) {
    //                     $message->to($u->email)
    //                         ->subject($request->judul);
    //                 });

    //                 Notifikasi::create([
    //                     'user_id' => $u->id,
    //                     'judul' => $request->judul,
    //                     'isi_pesan' => $request->isi_pesan,
    //                     'jenis' => $request->jenis,
    //                     'via' => $request->via,
    //                     'dikirim_pada' => now(),
    //                 ]);
    //             }
    //         }
    //     }

    //     if ($request->via === 'whatsapp') {
    //         Notifikasi::create([
    //             'user_id' => $user->id,
    //             'judul' => $request->judul,
    //             'isi_pesan' => $request->isi_pesan,
    //             'jenis' => $request->jenis,
    //             'via' => $request->via,
    //             'dikirim_pada' => now(),
    //         ]);

    //         try {
    //             $this->wa->kirimPesan($user->no_whatsapp, $request->isi_pesan);
    //         } catch (\Exception $e) {
    //             dd($e);
    //         }
    //     }
    //     dd($user);
    //     foreach ($user as $u) {
    //         // Buat notifikasi
    //         Notifikasi::create([
    //             'user_id' => $u->id,
    //             'judul' => $request->judul,
    //             'isi_pesan' => $request->isi_pesan,
    //             'jenis' => $request->jenis,
    //             'via' => $request->via,
    //             'dikirim_pada' => now(),
    //         ]);

    //         // Kirim via WhatsApp jika dipilih

    //     }

    //     return back()->with('success', 'Notifikasi berhasil dikirim.');
    // }

    public function kirim(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi_pesan' => 'required',
            'jenis' => 'required',
            'via' => 'required',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Ambil user: selalu Collection
        $users = $request->filled('user_id')
            ? User::where('id', $request->user_id)->get()   // Collection meski 1 user
            : User::all();                                  // Semua user

        foreach ($users as $u) {
            // Kirim via email
            if ($request->via === 'email') {
                Mail::raw($request->isi_pesan, function ($message) use ($u, $request) {
                    $message->to($u->email)
                        ->subject($request->judul);
                });
            }

            // Kirim via WhatsApp
            if ($request->via === 'whatsapp') {
                try {
                    $this->wa->kirimPesan($u->no_whatsapp, $request->isi_pesan);
                } catch (\Exception $e) {
                    dd($e);
                }
            }

            // Simpan notifikasi
            Notifikasi::create([
                'user_id' => $u->id,
                'judul' => $request->judul,
                'isi_pesan' => $request->isi_pesan,
                'jenis' => $request->jenis,
                'via' => $request->via,
                'dikirim_pada' => now(),
            ]);
        }

        return back()->with('success', 'Notifikasi berhasil dikirim.');
    }
}
