<?php

namespace App\Services;

use App\Models\PengajuanSurat;
use App\Models\NomorSurat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class SuratService
{
    public function generate(PengajuanSurat $pengajuan): string
    {
        if (!$pengajuan->nomor_surat) {
            $pengajuan->update([
                'nomor_surat' => NomorSurat::generate($pengajuan->jenis_surat),
            ]);
        }

        $view = 'surat.' . $pengajuan->jenis_surat;

        if (!view()->exists($view)) {
            $view = 'surat.default';
        }

        $pdf = Pdf::loadView($view, [
            'pengajuan' => $pengajuan,
            'warga'     => $pengajuan->user,
            'desa'      => config('desa'),
        ])->setPaper('a4');

        $filename = 'surat/' . $pengajuan->id . '_' . $pengajuan->jenis_surat . '.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }
}
