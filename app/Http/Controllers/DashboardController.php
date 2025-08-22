<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $anggota = Anggota::count();
        $kegiatan = Kegiatan::count();
        $materi = Materi::count();
        $ukmMhs = User::where('role', 'anggota')->get()->count();
        return view('admin.home', compact('kegiatan', 'anggota', 'materi', 'ukmMhs'));
    }
}
