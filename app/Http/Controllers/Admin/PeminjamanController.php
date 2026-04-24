<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Notifications\PeminjamanDiproses;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'aset'])->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->paginate(15);
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'aset']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->status !== 'menunggu', 422);

        $peminjaman->update([
            'status'        => 'disetujui',
            'diproses_oleh' => auth()->id(),
            'diproses_at'   => now(),
        ]);

        $peminjaman->user->notify(new PeminjamanDiproses($peminjaman));

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $request->validate(['catatan_admin' => 'required|string|max:500']);

        $peminjaman->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'diproses_oleh' => auth()->id(),
            'diproses_at'   => now(),
        ]);

        $peminjaman->user->notify(new PeminjamanDiproses($peminjaman));

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function konfirmasiKembali(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->status !== 'disetujui', 422);

        $peminjaman->update([
            'status'          => 'dikembalikan',
            'dikembalikan_at' => now(),
        ]);

        return back()->with('success', 'Aset dikonfirmasi telah dikembalikan.');
    }
}
