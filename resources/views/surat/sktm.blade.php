<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 2cm 2.5cm 2cm 3cm; size: A4; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; line-height: 1.6; }
        .kop { display: flex; align-items: center; border-bottom: 3px solid #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop-logo { width: 80px; text-align: center; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text .desa { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .kop-text .kab { font-size: 12pt; font-weight: bold; }
        .kop-text .alamat { font-size: 9pt; }
        .judul { text-align: center; margin: 20px 0 4px; }
        .judul h2 { font-size: 14pt; font-weight: bold; text-transform: uppercase; margin: 0; text-decoration: underline; }
        .nomor { text-align: center; font-size: 11pt; margin-bottom: 20px; }
        table.data { width: 100%; border-collapse: collapse; margin: 12px 0; }
        table.data td { padding: 3px 6px; vertical-align: top; font-size: 11pt; }
        table.data td:first-child { width: 35%; }
        table.data td:nth-child(2) { width: 5%; text-align: center; }
        .ttd { margin-top: 24px; }
        .ttd-kanan { float: right; text-align: center; width: 220px; }
        .ttd-nama { font-weight: bold; text-decoration: underline; margin-top: 60px; }
        .clearfix::after { content: ''; display: table; clear: both; }
    </style>
</head>
<body>
    <div class="kop">
        <div class="kop-logo">
            <div style="width:70px;height:70px;border:2px solid #000;display:flex;align-items:center;justify-content:center;font-size:8pt;text-align:center">LOGO KAB</div>
        </div>
        <div class="kop-text">
            <div>PEMERINTAH {{ strtoupper($desa['provinsi'] ?? 'PROVINSI JAWA BARAT') }}</div>
            <div class="kab">{{ strtoupper($desa['kabupaten'] ?? 'KABUPATEN BANDUNG') }}</div>
            <div>KECAMATAN {{ strtoupper($desa['kecamatan'] ?? 'KECAMATAN SEJAHTERA') }}</div>
            <div class="desa">DESA {{ strtoupper($desa['nama_desa'] ?? 'DESA MAJU') }}</div>
            <div class="alamat">{{ $desa['alamat_kantor'] ?? 'Jl. Desa No. 1' }} | Kode Pos {{ $desa['kode_pos'] ?? '40000' }}</div>
        </div>
    </div>

    <div class="judul"><h2>Surat Keterangan Tidak Mampu</h2></div>
    <div class="nomor">Nomor: {{ $pengajuan->nomor_surat }}</div>

    <p>Yang bertanda tangan di bawah ini, Kepala Desa {{ $desa['nama_desa'] ?? 'Maju' }}, Kecamatan {{ $desa['kecamatan'] ?? 'Sejahtera' }}, Kabupaten {{ $desa['kabupaten'] ?? 'Bandung' }}, menerangkan dengan sesungguhnya bahwa:</p>

    <table class="data">
        <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $warga->nama }}</strong></td></tr>
        <tr><td>NIK</td><td>:</td><td>{{ $warga->nik }}</td></tr>
        <tr><td>Tempat / Tgl. Lahir</td><td>:</td><td>{{ $warga->tempat_lahir }}, {{ $warga->tanggal_lahir?->isoFormat('D MMMM Y') }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $warga->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
        <tr><td>Agama</td><td>:</td><td>{{ $warga->agama }}</td></tr>
        <tr><td>Pekerjaan</td><td>:</td><td>{{ $warga->pekerjaan }}</td></tr>
        <tr><td>Alamat</td><td>:</td><td>{{ $warga->alamat }}, RT {{ $warga->rt }}/RW {{ $warga->rw }}</td></tr>
        <tr><td>No. KK</td><td>:</td><td>{{ $warga->no_kk }}</td></tr>
    </table>

    <p>
        Adalah benar merupakan warga yang <strong>TIDAK MAMPU / KURANG MAMPU</strong> secara ekonomi dan berdomisili di Desa {{ $desa['nama_desa'] ?? 'Maju' }}.
        Surat keterangan ini dibuat untuk keperluan: <strong>{{ $pengajuan->data_tambahan['keperluan_sktm'] ?? $pengajuan->keperluan }}</strong>.
    </p>
    <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="ttd clearfix">
        <div class="ttd-kanan">
            {{ $desa['nama_desa'] ?? 'Desa Maju' }}, {{ now()->isoFormat('D MMMM Y') }}<br>
            <strong>Kepala Desa {{ $desa['nama_desa'] ?? 'Maju' }}</strong>
            <div class="ttd-nama">{{ $desa['nama_kepala_desa'] ?? '(................................)' }}</div>
        </div>
    </div>
</body>
</html>
