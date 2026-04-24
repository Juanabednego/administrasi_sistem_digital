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
    
    <div class="kop">
        <div class="kop-logo">
            <div style="width:70px;height:70px;border:2px solid #000;display:flex;align-items:center;justify-content:center;font-size:8pt;text-align:center">
                LOGO<br>KAB
            </div>
        </div>
        <div class="kop-text">
            <div class="prov">PEMERINTAH <?php echo e(strtoupper($desa['provinsi'] ?? 'PROVINSI JAWA BARAT')); ?></div>
            <div class="kab"><?php echo e(strtoupper($desa['kabupaten'] ?? 'KABUPATEN BANDUNG')); ?></div>
            <div class="kec">KECAMATAN <?php echo e(strtoupper($desa['kecamatan'] ?? 'KECAMATAN SEJAHTERA')); ?></div>
            <div class="desa">DESA <?php echo e(strtoupper($desa['nama_desa'] ?? 'DESA MAJU')); ?></div>
            <div class="alamat"><?php echo e($desa['alamat_kantor'] ?? 'Jl. Desa No. 1'); ?> &nbsp;|&nbsp; Kode Pos <?php echo e($desa['kode_pos'] ?? '40000'); ?> &nbsp;|&nbsp; Telp. <?php echo e($desa['telp'] ?? '-'); ?></div>
        </div>
    </div>

    
    <div class="judul">
        <h2><?php echo e(strtoupper($pengajuan->nama_jenis_surat)); ?></h2>
    </div>
    <div class="nomor">Nomor: <?php echo e($pengajuan->nomor_surat); ?></div>

    
    <div class="pembuka">
        Yang bertanda tangan di bawah ini, Kepala Desa <?php echo e($desa['nama_desa'] ?? 'Maju'); ?>, Kecamatan <?php echo e($desa['kecamatan'] ?? 'Sejahtera'); ?>,
        Kabupaten <?php echo e($desa['kabupaten'] ?? 'Bandung'); ?>, dengan ini menerangkan bahwa:
    </div>

    
    <table class="data">
        <tr><td>Nama Lengkap</td><td>:</td><td><strong><?php echo e($warga->nama); ?></strong></td></tr>
        <tr><td>NIK</td><td>:</td><td><?php echo e($warga->nik); ?></td></tr>
        <tr><td>Tempat / Tgl. Lahir</td><td>:</td><td><?php echo e($warga->tempat_lahir); ?>, <?php echo e($warga->tanggal_lahir?->isoFormat('D MMMM Y')); ?></td></tr>
        <tr><td>Jenis Kelamin</td><td>:</td><td><?php echo e($warga->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></td></tr>
        <tr><td>Agama</td><td>:</td><td><?php echo e($warga->agama); ?></td></tr>
        <tr><td>Pekerjaan</td><td>:</td><td><?php echo e($warga->pekerjaan); ?></td></tr>
        <tr><td>Status Perkawinan</td><td>:</td><td><?php echo e(ucwords(str_replace('_', ' ', $warga->status_perkawinan))); ?></td></tr>
        <tr><td>Alamat</td><td>:</td><td><?php echo e($warga->alamat); ?>, RT <?php echo e($warga->rt); ?>/RW <?php echo e($warga->rw); ?>, Desa <?php echo e($desa['nama_desa'] ?? ''); ?></td></tr>
        <tr><td>No. KK</td><td>:</td><td><?php echo e($warga->no_kk); ?></td></tr>
        <?php if($pengajuan->data_tambahan): ?>
            <?php $__currentLoopData = $pengajuan->data_tambahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e(ucwords(str_replace('_', ' ', $key))); ?></td><td>:</td><td><?php echo e($val); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </table>

    
    <div class="penutup">
        <p>
            Adalah benar warga Desa <?php echo e($desa['nama_desa'] ?? 'Maju'); ?> yang mengajukan <strong><?php echo e($pengajuan->nama_jenis_surat); ?></strong>
            dengan keperluan: <em><?php echo e($pengajuan->keperluan); ?></em>.
        </p>
        <p>
            Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    
    <div class="ttd clearfix">
        <div class="ttd-kanan">
            <?php echo e($desa['nama_desa'] ?? 'Desa Maju'); ?>, <?php echo e(now()->isoFormat('D MMMM Y')); ?><br>
            <strong>Kepala Desa <?php echo e($desa['nama_desa'] ?? 'Maju'); ?></strong>
            <div class="ttd-nama"><?php echo e($desa['nama_kepala_desa'] ?? '(................................)'); ?></div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\sistem-desa\resources\views/surat/default.blade.php ENDPATH**/ ?>