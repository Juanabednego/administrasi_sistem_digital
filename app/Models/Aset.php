<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aset extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'deskripsi', 'foto', 'jumlah', 'satuan',
        'kondisi', 'status', 'catatan',
    ];

    const STATUS = [
        'tersedia' => 'Tersedia',
        'dipinjam' => 'Dipinjam',
        'rusak'    => 'Rusak',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function isAvailable(string $dari, string $sampai): bool
    {
        return !$this->peminjaman()
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->where(function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal_mulai', [$dari, $sampai])
                  ->orWhereBetween('tanggal_selesai', [$dari, $sampai])
                  ->orWhere(function ($q2) use ($dari, $sampai) {
                      $q2->where('tanggal_mulai', '<=', $dari)
                         ->where('tanggal_selesai', '>=', $sampai);
                  });
            })->exists();
    }
}
