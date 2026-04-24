<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat roles
        $roles = ['warga', 'admin', 'kepala_desa'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Kepala Desa
        $kepala = User::firstOrCreate(['nik' => '3201010101010001'], [
            'nama'              => 'Budi Santoso',
            'email'             => 'kepala@desa.go.id',
            'no_hp'             => '081234567890',
            'tempat_lahir'      => 'Bandung',
            'tanggal_lahir'     => '1975-05-10',
            'jenis_kelamin'     => 'L',
            'agama'             => 'Islam',
            'pekerjaan'         => 'Kepala Desa',
            'status_perkawinan' => 'kawin',
            'alamat'            => 'Jl. Desa No. 1',
            'rt'                => '001',
            'rw'                => '001',
            'no_kk'             => '3201010101010001',
            'password'          => Hash::make('kepala123'),
        ]);
        $kepala->assignRole('kepala_desa');

        // Admin Desa
        $admin = User::firstOrCreate(['nik' => '3201010101010002'], [
            'nama'              => 'Siti Rahayu',
            'email'             => 'admin@desa.go.id',
            'no_hp'             => '081234567891',
            'tempat_lahir'      => 'Bandung',
            'tanggal_lahir'     => '1990-03-15',
            'jenis_kelamin'     => 'P',
            'agama'             => 'Islam',
            'pekerjaan'         => 'Staf Desa',
            'status_perkawinan' => 'kawin',
            'alamat'            => 'Jl. Desa No. 2',
            'rt'                => '001',
            'rw'                => '001',
            'no_kk'             => '3201010101010002',
            'password'          => Hash::make('admin123'),
        ]);
        $admin->assignRole('admin');

        // Warga contoh
        $warga = User::firstOrCreate(['nik' => '3201010101010003'], [
            'nama'              => 'Ahmad Fauzi',
            'email'             => 'warga@example.com',
            'no_hp'             => '081234567892',
            'tempat_lahir'      => 'Bandung',
            'tanggal_lahir'     => '1995-07-20',
            'jenis_kelamin'     => 'L',
            'agama'             => 'Islam',
            'pekerjaan'         => 'Wiraswasta',
            'status_perkawinan' => 'kawin',
            'alamat'            => 'Jl. Warga No. 5',
            'rt'                => '002',
            'rw'                => '001',
            'dusun'             => 'Dusun Barat',
            'no_kk'             => '3201010101010003',
            'password'          => Hash::make('warga123'),
        ]);
        $warga->assignRole('warga');

        // Aset desa
        $asets = [
            ['nama' => 'Tenda Pesta', 'deskripsi' => 'Tenda ukuran 4x6 meter', 'jumlah' => 3, 'satuan' => 'unit', 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['nama' => 'Kursi Plastik', 'deskripsi' => 'Kursi plastik warna putih', 'jumlah' => 200, 'satuan' => 'buah', 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['nama' => 'Meja Lipat', 'deskripsi' => 'Meja lipat serbaguna', 'jumlah' => 20, 'satuan' => 'buah', 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['nama' => 'Sound System', 'deskripsi' => 'Sound system lengkap dengan mic wireless', 'jumlah' => 1, 'satuan' => 'set', 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['nama' => 'Generator Listrik', 'deskripsi' => 'Genset 5000 watt', 'jumlah' => 1, 'satuan' => 'unit', 'kondisi' => 'baik', 'status' => 'tersedia'],
            ['nama' => 'Proyektor', 'deskripsi' => 'Proyektor untuk presentasi', 'jumlah' => 1, 'satuan' => 'unit', 'kondisi' => 'baik', 'status' => 'tersedia'],
        ];

        foreach ($asets as $aset) {
            Aset::firstOrCreate(['nama' => $aset['nama']], $aset);
        }

        // Pengumuman contoh
        Pengumuman::firstOrCreate(['judul' => 'Selamat Datang di Sistem Administrasi Desa'], [
            'isi'          => '<p>Sistem Administrasi Desa hadir untuk memudahkan warga dalam mengurus berbagai keperluan administrasi secara online. Silakan daftar dan manfaatkan layanan yang tersedia.</p>',
            'kategori'     => 'pengumuman',
            'is_published' => true,
            'published_at' => now(),
            'user_id'      => $admin->id,
        ]);
    }
}
