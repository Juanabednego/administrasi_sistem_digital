<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar · {{ config('desa.nama_desa') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; color: #1e293b; font-size: 14px; }

        .register-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            padding: 2rem 0;
            text-align: center;
        }

        .register-header .brand-icon {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #fff;
            margin-bottom: .75rem;
            box-shadow: 0 8px 24px rgba(99,102,241,.4);
        }

        .register-header h4 { color: #fff; font-weight: 800; margin: 0; }
        .register-header p { color: rgba(255,255,255,.5); font-size: .8rem; margin: .25rem 0 0; }

        .register-body { padding: 2rem 0 3rem; }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,.07);
        }

        .section-pill {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            color: #4f46e5;
            font-size: .72rem;
            font-weight: 700;
            padding: .35rem .85rem;
            border-radius: 50px;
            margin-bottom: 1.25rem;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .form-label { font-weight: 600; font-size: .78rem; color: #475569; margin-bottom: .4rem; }
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .825rem;
            padding: .55rem .85rem;
            color: #1e293b;
            transition: all .2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .form-control:focus, .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(99,102,241,.1);
        }
        .form-control.is-invalid, .form-select.is-invalid { border-color: #ef4444; }
        .invalid-feedback { font-size: .75rem; color: #ef4444; }

        .btn-register {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 700;
            font-size: .875rem;
            padding: .75rem 2rem;
            transition: all .2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 4px 16px rgba(79,70,229,.3);
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(79,70,229,.4); color: #fff; }

        .btn-back {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            color: #64748b;
            font-weight: 600;
            font-size: .875rem;
            padding: .75rem 1.5rem;
            transition: all .2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-back:hover { background: #f8fafc; color: #475569; }

        .step-indicator {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }
        .step { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .72rem; font-weight: 700; }
        .step.active { background: #4f46e5; color: #fff; }
        .step.done { background: #10b981; color: #fff; }
        .step.inactive { background: #e2e8f0; color: #94a3b8; }
        .step-line { flex: 1; height: 2px; background: #e2e8f0; border-radius: 2px; }
        .step-line.done { background: #10b981; }
    </style>
</head>
<body>
    <div class="register-header">
        <div class="brand-icon"><i class="bi bi-building-fill"></i></div>
        <h4>Pendaftaran Akun Warga</h4>
        <p>{{ config('desa.nama_desa') }} · {{ config('desa.kecamatan') }}</p>
    </div>

    <div class="register-body">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card p-4">
                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            {{-- IDENTITAS --}}
                            <div class="section-pill"><i class="bi bi-person-vcard-fill"></i> Data Identitas</div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">NIK <span class="text-danger">*</span></label>
                                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                                        value="{{ old('nik') }}" maxlength="16" placeholder="16 digit NIK" required>
                                    @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. Kartu Keluarga <span class="text-danger">*</span></label>
                                    <input type="text" name="no_kk" class="form-control @error('no_kk') is-invalid @enderror"
                                        value="{{ old('no_kk') }}" maxlength="16" placeholder="16 digit No. KK" required>
                                    @error('no_kk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                        value="{{ old('nama') }}" placeholder="Sesuai KTP" required>
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                        <option value="">Pilih</option>
                                        <option value="L" {{ old('jenis_kelamin')=='L'?'selected':'' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin')=='P'?'selected':'' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        value="{{ old('tempat_lahir') }}" required>
                                    @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                        value="{{ old('tanggal_lahir') }}" required>
                                    @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Agama <span class="text-danger">*</span></label>
                                    <select name="agama" class="form-select @error('agama') is-invalid @enderror" required>
                                        <option value="">Pilih</option>
                                        @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                                            <option value="{{ $a }}" {{ old('agama')==$a?'selected':'' }}>{{ $a }}</option>
                                        @endforeach
                                    </select>
                                    @error('agama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Pekerjaan <span class="text-danger">*</span></label>
                                    <input type="text" name="pekerjaan" class="form-control @error('pekerjaan') is-invalid @enderror"
                                        value="{{ old('pekerjaan') }}" required>
                                    @error('pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Status Perkawinan <span class="text-danger">*</span></label>
                                    <select name="status_perkawinan" class="form-select @error('status_perkawinan') is-invalid @enderror" required>
                                        <option value="">Pilih</option>
                                        <option value="belum_kawin" {{ old('status_perkawinan')=='belum_kawin'?'selected':'' }}>Belum Kawin</option>
                                        <option value="kawin" {{ old('status_perkawinan')=='kawin'?'selected':'' }}>Kawin</option>
                                        <option value="cerai_hidup" {{ old('status_perkawinan')=='cerai_hidup'?'selected':'' }}>Cerai Hidup</option>
                                        <option value="cerai_mati" {{ old('status_perkawinan')=='cerai_mati'?'selected':'' }}>Cerai Mati</option>
                                    </select>
                                    @error('status_perkawinan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- ALAMAT --}}
                            <div class="section-pill"><i class="bi bi-geo-alt-fill"></i> Alamat Domisili</div>
                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                        rows="2" placeholder="Nama jalan, nomor rumah" required>{{ old('alamat') }}</textarea>
                                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">RT <span class="text-danger">*</span></label>
                                    <input type="text" name="rt" class="form-control @error('rt') is-invalid @enderror"
                                        value="{{ old('rt') }}" maxlength="3" placeholder="001" required>
                                    @error('rt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">RW <span class="text-danger">*</span></label>
                                    <input type="text" name="rw" class="form-control @error('rw') is-invalid @enderror"
                                        value="{{ old('rw') }}" maxlength="3" placeholder="001" required>
                                    @error('rw')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Dusun / Lingkungan</label>
                                    <input type="text" name="dusun" class="form-control" value="{{ old('dusun') }}" placeholder="Opsional">
                                </div>
                            </div>

                            {{-- AKUN --}}
                            <div class="section-pill"><i class="bi bi-shield-lock-fill"></i> Akun & Kontak</div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">No. HP / WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                        value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
                                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="text-muted fw-normal">(opsional)</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="email@example.com">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimal 6 karakter" required>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                                </div>
                            </div>

                            <div class="d-flex gap-3 align-items-center">
                                <button type="submit" class="btn-register">
                                    <i class="bi bi-person-check-fill me-2"></i>Daftar Sekarang
                                </button>
                                <a href="{{ route('login') }}" class="btn-back">Sudah punya akun?</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
