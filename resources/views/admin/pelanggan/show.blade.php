@extends('admin.layouts.app')
@section('page_title', 'Detail Pelanggan')
@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item "><a class="text-decoration-none text-body"
                        href="{{ route('admin.pelanggan.index') }}">Pelanggan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Pelanggan</li>
            </ol>
        </nav>

        <h2 class="h4 fw-semibold mb-1">Detail Pelanggan</h2>
        <p class="text-secondary mb-0">Informasi akun pelanggan.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card admin-card">
                <div class="card-body text-center p-4">
                    <div class="admin-avatar mx-auto mb-3" style="width: 72px;height:72px;font-size:24px">
                        {{ \Illuminate\Support\Str::of($pelanggan->nama)->explode(' ')->filter()->take(2)->map(fn($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('') }}
                    </div>
                    <h3 class="h5 fw-semibold mb-1">{{ $pelanggan->nama }}</h3>
                    <div class="text-secondary">{{ $pelanggan->email }}</div>
                    <span class="badge text-bg-success mt-3">Pelanggan</span>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card admin-card">
                <div class="card-header py-3 fw-semibold">Informasi Akun</div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-secondary small">Nama</div>
                            <div>{{ $pelanggan->nama }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-secondary small">Username</div>
                            <div>{{ $pelanggan->username }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-secondary small">Email</div>
                            <div>{{ $pelanggan->email }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-secondary small">Nomor telepon</div>
                            <div>{{ $pelanggan->no_hp }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-secondary small">Alamat</div>
                            <div>{{ $pelanggan->alamat ?: 'Belum diisi' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-secondary small">Bergabung</div>
                            <div>{{ $pelanggan->created_at?->format('d M Y, H:i') ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
