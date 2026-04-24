<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 2cm 2.5cm 2cm 3cm; size: A4; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; line-height: 1.5; }

        /* KOP SURAT */
        .kop { display: flex; align-items: center; border-bottom: 3px solid #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop-logo { width: 80px; text-align: center; }
        .kop-logo img { width: 70px; height: 70px; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text .prov { font-size: 11pt; }
        .kop-text .kab { font-size: 12pt; font-weight: bold; }
        .kop-text .kec { font-size: 11pt; }
        .kop-text .desa { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .kop-text .alamat { font-size: 9pt; }

        /* JUDUL SURAT */
        .judul { text-align: center; margin: 20px 0 8px; }
        .judul h2 { font-size: 14pt; font-weight: bold; text-transform: uppercase; margin: 0; text-decoration: underline; }
        .nomor { text-align: center; font-size: 11pt; margin-bottom: 20px; }

        /* ISI */
        .pembuka { margin-bottom: 12px; }
        table.data { width: 100%; border-collapse: collapse; margin: 12px 0; }
        table.data td { padding: 3px 6px; vertical-align: top; font-size: 11pt; }
        table.data td:first-child { width: 35%; }
        table.data td:nth-child(2) { width: 5%; text-align: center; }

        /* PENUTUP & TTD */
        .penutup { margin-top: 16px; }
        .ttd { margin-top: 24px; }
        .ttd-kanan { float: right; text-align: center; width: 220px; }
        .ttd-kiri { float: left; text-align: center; width: 220px; }
        .ttd-nama { font-weight: bold; text-decoration: underline; margin-top: 60px; }
        .ttd-nip { font-size: 10pt; }
        .clearfix::after { content: ''; display: table; clear: both; }
    </style>
</head>
<body>
    {{-- KOP SURAT --}}
    <div class="kop">
        <div class="kop-logo">
            <div style="width:70px;height:70px;border:2px solid #000;display:flex;align-items:center;justify-content:center;font-size:8pt;text-align:center">
                LOGO<br>KAB
            </div>
        </div>
        <div class="kop-text">
            <div class="prov">PEMERINTAH {{ strtoupper($desa['provinsi'] ?? 'PROVINSI JAWA BARAT') }}</div>
            <div class="kab">{{ strtoupper($desa['kabupaten'] ?? 'KABUPATEN BANDUNG') }}</div>
            <div class="kec">KECAMATAN {{ strtoupper($desa['kecamatan'] ?? 'KECAMATAN SEJAHTERA') }}</div>
            <div class="desa">DESA {{ strtoupper($desa['nama_desa'] ?? 'DESA MAJU') }}</div>
            <div class="alamat">{{ $desa['alamat_kantor'] ?? 'Jl. Desa No. 1' }} &nbsp;|&nbsp; Kode Pos {{ $desa['kode_pos'] ?? '40000' }} &nbsp;|&nbsp; Telp. {{ $desa['telp'] ?? '-' }}</div>
        </div>
    </div>

    {{-- JUDUL --}}
    <div class="judul">
        <h2>{{ strtoupper($pengajuan->nama_jenis_surat) }}</h2>
    </div>
    <div class="nomor">Nomor: {{ $pengajuan->nomor_surat }}</div>

    {{-- PEMBUKA --}}
    <div class="pembuka">
        Yang bertanda tangan di bawah ini, Kepala Desa {{ $desa['nama_desa'] ?? 'Maju' }}, Kecamatan {{ $desa['kecamatan'] ?? 'Sejahtera' }},
        Kabupaten {{ $desa['kabupaten'] ?? 'Bandung' }}, dengan ini menerangkan bahwa:
    </div>

    {{-- DATA WARGA --}}
    <table class="data">
        <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $warga->nama }}</strong></td></tr>
        <tr><td>NIK</td><td>:</td><td>{{ $warga->nik }}</td></tr>
        <tr><td>Tempat / Tgl. Lahir</td><td>:</td><td>{{ $warga->tempat_lahir }}, {{ $warga->tanggal_lahir?->isoFormat('D MMMM Y') }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $warga->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
        <tr><td>Agama</td><td>:</td><td>{{ $warga->agama }}</td></tr>
        <tr><td>Pekerjaan</td><td>:</td><td>{{ $warga->pekerjaan }}</td></tr>
        <tr><td>Status Perkawinan</td><td>:</td><td>{{ ucwords(str_replace('_', ' ', $warga->status_perkawinan)) }}</td></tr>
        <tr><td>Alamat</td><td>:</td><td>{{ $warga->alamat }}, RT {{ $warga->rt }}/RW {{ $warga->rw }}, Desa {{ $desa['nama_desa'] ?? '' }}</td></tr>
        <tr><td>No. KK</td><td>:</td><td>{{ $warga->no_kk }}</td></tr>
        @if($pengajuan->data_tambahan)
            @foreach($pengajuan->data_tambahan as $key => $val)
            <tr><td>{{ ucwords(str_replace('_', ' ', $key)) }}</td><td>:</td><td>{{ $val }}</td></tr>
            @endforeach
        @endif
    </table>

    {{-- ISI SURAT --}}
    <div class="penutup">
        <p>
            Adalah benar warga Desa {{ $desa['nama_desa'] ?? 'Maju' }} yang mengajukan <strong>{{ $pengajuan->nama_jenis_surat }}</strong>
            dengan keperluan: <em>{{ $pengajuan->keperluan }}</em>.
        </p>
        <p>
            Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    {{-- TANDA TANGAN --}}
    <div class="ttd clearfix">
        <div class="ttd-kanan">
            {{ $desa['nama_desa'] ?? 'Desa Maju' }}, {{ now()->isoFormat('D MMMM Y') }}<br>
            <strong>Kepala Desa {{ $desa['nama_desa'] ?? 'Maju' }}</strong>
            <div class="ttd-nama">{{ $desa['nama_kepala_desa'] ?? '(................................)' }}</div>
        </div>
    </div>
</body>
</html>
