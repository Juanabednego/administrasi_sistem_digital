<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id', 'aset_id', 'tanggal_mulai', 'tanggal_selesai',
        'keperluan', 'jumlah_pinjam', 'status', 'catatan_admin',
        'diproses_oleh', 'diproses_at', 'dikembalikan_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'    => 'date',
            'tanggal_selesai'  => 'date',
            'diproses_at'      => 'datetime',
            'dikembalikan_at'  => 'datetime',
        ];
    }

    const STATUS = [
        'menunggu'    => 'Menunggu',
        'disetujui'   => 'Disetujui',
        'ditolak'     => 'Ditolak',
        'dipinjam'    => 'Sedang Dipinjam',
        'dikembalikan'=> 'Dikembalikan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }

    public function diprosesoleh()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'menunggu'     => 'warning',
            'disetujui'    => 'info',
            'dipinjam'     => 'primary',
            'dikembalikan' => 'success',
            'ditolak'      => 'danger',
            default        => 'secondary',
        };
    }
}
