<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NomorSurat extends Model
{
    protected $table = 'nomor_surat';

    protected $fillable = ['jenis_surat', 'tahun', 'urutan'];

    public static function generate(string $jenisSurat): string
    {
        $tahun = date('Y');
        $kode = self::kodeKlasifikasi($jenisSurat);

        $nomor = self::lockForUpdate()->firstOrCreate(
            ['jenis_surat' => $jenisSurat, 'tahun' => $tahun],
            ['urutan' => 0]
        );
        $nomor->increment('urutan');

        return sprintf('%03d/%s/DS/%s', $nomor->urutan, $kode, $tahun);
    }

    private static function kodeKlasifikasi(string $jenis): string
    {
        return match ($jenis) {
            'pengantar_skck'   => '470',
            'pengantar_kk'     => '474',
            'pengantar_pindah' => '475',
            'sku'              => '503',
            'sktm'             => '474.3',
            'domisili'         => '474.1',
            'pengantar_nikah'  => '474.2',
            default            => '000',
        };
    }
}
