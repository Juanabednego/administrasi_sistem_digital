<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Notifications\SuratDiproses;
use App\Services\SuratService;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function __construct(private SuratService $suratService) {}

    public function index(Request $request)
    {
        $query = PengajuanSurat::with('user')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->jenis) {
            $query->where('jenis_surat', $request->jenis);
        }

        $pengajuan = $query->paginate(15);
        return view('admin.surat.index', compact('pengajuan'));
    }

    public function show(PengajuanSurat $surat)
    {
        $surat->load('user');
        return view('admin.surat.show', compact('surat'));
    }

    public function approve(Request $request, PengajuanSurat $surat)
    {
        abort_if(!in_array($surat->status, ['menunggu', 'diproses']), 422, 'Status tidak valid.');

        $fileOutput = $this->suratService->generate($surat);

        $surat->update([
            'status'       => 'disetujui',
            'diproses_oleh'=> auth()->id(),
            'diproses_at'  => now(),
            'file_output'  => $fileOutput,
        ]);

        $surat->user->notify(new SuratDiproses($surat));

        return back()->with('success', 'Surat berhasil disetujui dan PDF telah dibuat.');
    }

    public function reject(Request $request, PengajuanSurat $surat)
    {
        $request->validate(['catatan_admin' => 'required|string|max:500']);

        $surat->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'diproses_oleh' => auth()->id(),
            'diproses_at'   => now(),
        ]);

        $surat->user->notify(new SuratDiproses($surat));

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }
}
