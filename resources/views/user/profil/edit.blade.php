@extends('user.layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item active" aria-current="page">Profil Saya</li></ol></nav>
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="profile-initial">{{ mb_strtoupper(mb_substr($user->nama, 0, 1)) }}</div>
                <div><h1 class="h3 fw-bold mb-1">Profil Saya</h1><p class="text-secondary mb-0">Halo, {{ explode(' ', trim($user->nama))[0] }}. Kelola informasi akun Anda.</p></div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-semibold mb-4">Informasi Akun</h2>
                    <form action="{{ route('profil.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama lengkap</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" class="form-control @error('nama') is-invalid @enderror" maxlength="255" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" maxlength="255" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">Nomor telepon</label>
                            <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" maxlength="20" required>
                            @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3" maxlength="255" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $user->alamat) }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('riwayat') }}" class="btn btn-light">Riwayat Pesanan</a>
                            <button type="submit" class="btn btn-primary">Simpan Profil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
