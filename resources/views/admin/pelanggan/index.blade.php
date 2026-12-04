@extends('admin.layouts.app')
@section('page_title', 'Pelanggan')
@section('content')
    <div class="mb-4">
        <h2 class="h4 fw-semibold mb-1">Daftar Pelanggan</h2>
        <p class="text-secondary mb-0">Informasi akun pelanggan yang terdaftar.</p>
    </div>

    <div class="card admin-card">
        <div class="card-body border-bottom">
            <form action="{{ route('admin.pelanggan.index') }}" method="GET" class="row g-2">
                <div class="col-md-9">
                    <label for="cari" class="visually-hidden">Cari pelanggan</label>
                    <input type="search" id="cari" name="cari" class="form-control"
                        value="{{ $cari }}" maxlength="100" placeholder="Cari nama, email, atau nomor telepon...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-search me-2"></i>Cari
                    </button>
                    @if ($cari)
                        <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-light">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Pelanggan</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan as $item)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="admin-avatar">{{ \Illuminate\Support\Str::of($item->nama)->explode(' ')->filter()->take(2)->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('') }}</div>
                                    <span class="fw-semibold">{{ $item->nama }}</span>
                                </div>
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->no_hp }}</td>
                            <td>{{ $item->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.pelanggan.show', ['id' => $item->id]) }}"
                                    class="btn btn-sm btn-light" aria-label="Lihat detail {{ $item->nama }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                {{ $cari ? 'Pelanggan tidak ditemukan.' : 'Belum ada pelanggan terdaftar.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <span class="text-secondary small">
                Menampilkan {{ $pelanggan->firstItem() ?? 0 }}–{{ $pelanggan->lastItem() ?? 0 }} dari {{ $pelanggan->total() }} pelanggan
            </span>
            {{ $pelanggan->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
