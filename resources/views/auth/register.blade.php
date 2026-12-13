@extends('user.layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
    <section class="d-flex justify-content-center align-items-center py-4">
        <div class="login-container">
            <div class="text-center mb-4">
                <div class="auth-brand-icon mx-auto mb-3">
                    <img src="{{ asset('images/bunga_piknik_logo.png') }}" alt="Logo Bunga Piknik" class="img-fluid">
                </div>
                <h1 class="brand-title text-primary">BungaPiknik</h1>
                <p class="text-secondary mb-0">Buat akun pelanggan baru</p>
            </div>

            <div class="card login-card">
                <div class="card-body p-4">
                    <h2 class="text-center fs-5 fw-bold mb-4">Daftar Akun</h2>

                    <form method="POST" action="{{ route('proses.register') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="nama" class="form-label fw-semibold">Nama lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    id="nama" name="nama" value="{{ old('nama') }}"
                                    placeholder="Masukkan nama lengkap" maxlength="255" autocomplete="name" required>
                            </div>
                            @error('nama')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-at"></i></span>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                    id="username" name="username" value="{{ old('username') }}"
                                    placeholder="Buat username" maxlength="255" autocomplete="username" required>
                            </div>
                            @error('username')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}"
                                    placeholder="nama@email.com" maxlength="255" autocomplete="email" required>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="no_hp" class="form-label fw-semibold">Nomor telepon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control @error('no_hp') is-invalid @enderror"
                                    id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                    placeholder="Masukkan nomor telepon" maxlength="20" autocomplete="tel" required>
                            </div>
                            @error('no_hp')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="form-label fw-semibold">
                                Alamat <span class="text-secondary fw-normal">(opsional)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white align-items-start pt-2"><i class="bi bi-geo-alt"></i></span>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                                    rows="3" maxlength="255" placeholder="Masukkan alamat" autocomplete="street-address">{{ old('alamat') }}</textarea>
                            </div>
                            @error('alamat')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="Buat password"
                                    autocomplete="new-password" required>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" placeholder="Ulangi password"
                                    autocomplete="new-password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 login-button">
                            Daftar <i class="bi bi-person-plus ms-1"></i>
                        </button>

                        <p class="text-center text-secondary mt-4 mb-0">
                            Sudah memiliki akun?
                            <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">Masuk di sini</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
