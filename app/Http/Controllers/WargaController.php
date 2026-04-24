<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use App\Models\Peminjaman;
use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WargaController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $stats = [
            'total_pengajuan' => $user->pengajuanSurat()->count(),
            'menunggu'        => $user->pengajuanSurat()->where('status', 'menunggu')->count(),
            'disetujui'       => $user->pengajuanSurat()->where('status', 'disetujui')->count(),
            'peminjaman'      => $user->peminjaman()->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])->count(),
        ];

        $pengajuan = $user->pengajuanSurat()->latest()->take(5)->get();
        $peminjaman = $user->peminjaman()->latest()->take(5)->get();

        return view('warga.dashboard', compact('stats', 'pengajuan', 'peminjaman'));
    }

    public function pengajuanIndex()
    {
        $pengajuan = auth()->user()->pengajuanSurat()->latest()->paginate(10);
        return view('warga.pengajuan.index', compact('pengajuan'));
    }

    public function pengajuanCreate()
    {
        return view('warga.pengajuan.create');
    }

    public function pengajuanStore(Request $request)
    {
        $request->validate([
            'jenis_surat'   => 'required|in:' . implode(',', array_keys(PengajuanSurat::JENIS)),
            'keperluan'     => 'required|string|max:255',
            'berkas_ktp'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'berkas_kk'     => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'berkas_lain'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'data_tambahan' => 'nullable|array',
        ]);

        $data = $request->only(['jenis_surat', 'keperluan', 'data_tambahan']);
        $data['user_id'] = auth()->id();
        $data['status'] = 'menunggu';

        if ($request->hasFile('berkas_ktp')) {
            $data['berkas_ktp'] = $request->file('berkas_ktp')->store('berkas/ktp', 'public');
        }
        if ($request->hasFile('berkas_kk')) {
            $data['berkas_kk'] = $request->file('berkas_kk')->store('berkas/kk', 'public');
        }
        if ($request->hasFile('berkas_lain')) {
            $data['berkas_lain'] = $request->file('berkas_lain')->store('berkas/lain', 'public');
        }

        PengajuanSurat::create($data);

        return redirect()->route('warga.pengajuan.index')->with('success', 'Pengajuan surat berhasil diajukan!');
    }

    public function pengajuanShow(PengajuanSurat $pengajuan)
    {
        abort_if($pengajuan->user_id !== auth()->id(), 403);
        return view('warga.pengajuan.show', compact('pengajuan'));
    }

    public function peminjamanIndex()
    {
        $peminjaman = auth()->user()->peminjaman()->latest()->paginate(10);
        return view('warga.peminjaman.index', compact('peminjaman'));
    }

    public function peminjamanCreate()
    {
        $aset = Aset::where('status', 'tersedia')->get();
        return view('warga.peminjaman.create', compact('aset'));
    }

    public function peminjamanStore(Request $request)
    {
        $request->validate([
            'aset_id'         => 'required|exists:asets,id',
            'tanggal_mulai'   => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'keperluan'       => 'required|string|max:255',
            'jumlah_pinjam'   => 'required|integer|min:1',
        ]);

        $aset = Aset::findOrFail($request->aset_id);

        if (!$aset->isAvailable($request->tanggal_mulai, $request->tanggal_selesai)) {
            return back()->withErrors(['aset_id' => 'Aset tidak tersedia pada tanggal tersebut.'])->withInput();
        }

        if ($request->jumlah_pinjam > $aset->jumlah) {
            return back()->withErrors(['jumlah_pinjam' => 'Jumlah melebihi stok tersedia.'])->withInput();
        }

        Peminjaman::create([
            'user_id'         => auth()->id(),
            'aset_id'         => $request->aset_id,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'keperluan'       => $request->keperluan,
            'jumlah_pinjam'   => $request->jumlah_pinjam,
            'status'          => 'menunggu',
        ]);

        return redirect()->route('warga.peminjaman.index')->with('success', 'Peminjaman berhasil diajukan!');
    }
}
