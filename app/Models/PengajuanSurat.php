<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat';

    protected $fillable = [
        'user_id', 'jenis_surat', 'nomor_surat', 'keperluan',
        'data_tambahan', 'berkas_ktp', 'berkas_kk', 'berkas_lain',
        'status', 'catatan_admin', 'diproses_oleh', 'diproses_at',
        'file_output',
    ];

    protected function casts(): array
    {
        return [
            'data_tambahan' => 'array',
            'diproses_at' => 'datetime',
        ];
    }

    // Jenis surat yang tersedia
    const JENIS = [
        'pengantar_skck'    => 'Surat Pengantar SKCK',
        'pengantar_kk'      => 'Surat Pengantar Kartu Keluarga',
        'pengantar_pindah'  => 'Surat Pengantar Pindah',
        'sku'               => 'Surat Keterangan Usaha',
        'sktm'              => 'Surat Keterangan Tidak Mampu',
        'domisili'          => 'Surat Keterangan Domisili',
        'pengantar_nikah'   => 'Surat Pengantar Nikah (N1-N4)',
    ];

    const STATUS = [
        'menunggu'   => 'Menunggu',
        'diproses'   => 'Diproses',
        'disetujui'  => 'Disetujui',
        'ditolak'    => 'Ditolak',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diprosesoleh()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function getNamaJenisSuratAttribute(): string
    {
        return self::JENIS[$this->jenis_surat] ?? $this->jenis_surat;
    }

    public function getNamaStatusAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'menunggu'  => 'warning',
            'diproses'  => 'info',
            'disetujui' => 'success',
            'ditolak'   => 'danger',
            default     => 'secondary',
        };
    }
}
