<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Aset;

class PublicController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::published()->take(6)->get();
        return view('public.index', compact('pengumuman'));
    }

    public function pengumuman()
    {
        $pengumuman = Pengumuman::published()->paginate(9);
        return view('public.pengumuman', compact('pengumuman'));
    }

    public function pengumumanShow(Pengumuman $pengumuman)
    {
        abort_if(!$pengumuman->is_published, 404);
        return view('public.pengumuman-show', compact('pengumuman'));
    }

    public function katalogAset()
    {
        $aset = Aset::where('status', 'tersedia')->paginate(12);
        return view('public.katalog-aset', compact('aset'));
    }
}
