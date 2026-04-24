<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index()
    {
        $aset = Aset::latest()->paginate(15);
        return view('admin.aset.index', compact('aset'));
    }

    public function create()
    {
        return view('admin.aset.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'jumlah'    => 'required|integer|min:1',
            'satuan'    => 'required|string|max:20',
            'kondisi'   => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'    => 'required|in:tersedia,rusak',
            'foto'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aset', 'public');
        }

        Aset::create($data);
        return redirect()->route('admin.aset.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Aset $aset)
    {
        return view('admin.aset.form', compact('aset'));
    }

    public function update(Request $request, Aset $aset)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'jumlah'    => 'required|integer|min:1',
            'satuan'    => 'required|string|max:20',
            'kondisi'   => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'    => 'required|in:tersedia,rusak',
            'foto'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aset', 'public');
        }

        $aset->update($data);
        return redirect()->route('admin.aset.index')->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete();
        return back()->with('success', 'Aset berhasil dihapus.');
    }
}
