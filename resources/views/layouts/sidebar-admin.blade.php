<div class="sidebar-section">Utama</div>
<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2-fill"></i> Dashboard
</a>

<div class="sidebar-section">Layanan Surat</div>
<a href="{{ route('admin.surat.index') }}" class="nav-link {{ request()->routeIs('admin.surat.*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text-fill"></i>
    <span>Pengajuan Surat</span>
    @php $ps = \App\Models\PengajuanSurat::where('status','menunggu')->count() @endphp
    @if($ps > 0)
        <span class="ms-auto badge rounded-pill" style="background:rgba(245,158,11,.25);color:#fbbf24;font-size:.65rem">{{ $ps }}</span>
    @endif
</a>

<div class="sidebar-section">Peminjaman</div>
<a href="{{ route('admin.peminjaman.index') }}" class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
    <i class="bi bi-box-seam-fill"></i>
    <span>Peminjaman Alat</span>
    @php $pp = \App\Models\Peminjaman::where('status','menunggu')->count() @endphp
    @if($pp > 0)
        <span class="ms-auto badge rounded-pill" style="background:rgba(245,158,11,.25);color:#fbbf24;font-size:.65rem">{{ $pp }}</span>
    @endif
</a>
<a href="{{ route('admin.aset.index') }}" class="nav-link {{ request()->routeIs('admin.aset.*') ? 'active' : '' }}">
    <i class="bi bi-archive-fill"></i> Inventaris Aset
</a>

<div class="sidebar-section">Informasi</div>
<a href="{{ route('admin.pengumuman.index') }}" class="nav-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
    <i class="bi bi-megaphone-fill"></i> Pengumuman
</a>
<a href="{{ route('home') }}" class="nav-link" target="_blank">
    <i class="bi bi-globe2"></i> Lihat Website
</a>
