<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Aset;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_warga'          => User::role('warga')->count(),
            'pengajuan_menunggu'   => PengajuanSurat::where('status', 'menunggu')->count(),
            'pengajuan_bulan_ini'  => PengajuanSurat::whereMonth('created_at', now()->month)->count(),
            'peminjaman_menunggu'  => Peminjaman::where('status', 'menunggu')->count(),
            'total_aset'           => Aset::count(),
        ];

        $pengajuan_terbaru = PengajuanSurat::with('user')->where('status', 'menunggu')->latest()->take(8)->get();
        $peminjaman_terbaru = Peminjaman::with(['user', 'aset'])->where('status', 'menunggu')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pengajuan_terbaru', 'peminjaman_terbaru'));
    }
}
