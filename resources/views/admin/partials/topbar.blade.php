<header class="admin-topbar d-flex justify-content-between align-items-center px-3 px-lg-4 z-1">
    <div>
        <div class="text-secondary small">Panel Admin</div>
        <h1 class="h5 fw-semibold mb-0">@yield('page_title', $title ?? 'Dashboard')</h1>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
            <button type="button" class="btn btn-light position-relative" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi admin">
                <i class="bi bi-bell"></i>
                @if ($adminNotificationsCount > 0)
                    <span class="admin-notification-badge">{{ $adminNotificationsCount > 9 ? '9+' : $adminNotificationsCount }}</span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end admin-notification-menu">
                <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom">
                    <span class="fw-semibold">Perlu ditindaklanjuti</span>
                    <span class="badge text-bg-primary">{{ $adminNotificationsCount }}</span>
                </div>
                @forelse ($adminNotifications as $notifikasi)
                    <a href="{{ $notifikasi['url'] }}" class="dropdown-item admin-notification-item d-flex align-items-center gap-3 px-3 py-3">
                        <span class="admin-notification-icon"><i class="bi {{ $notifikasi['ikon'] }}"></i></span>
                        <span class="min-w-0">
                            <span class="d-block fw-semibold text-body">{{ $notifikasi['judul'] }}</span>
                            <span class="d-block small text-secondary text-truncate">{{ $notifikasi['deskripsi'] }}</span>
                        </span>
                    </a>
                @empty
                    <div class="px-3 py-4 text-center">
                        <i class="bi bi-check2-circle fs-4 text-success"></i>
                        <p class="small text-secondary mb-0 mt-2">Tidak ada hal yang perlu ditindaklanjuti.</p>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="admin-avatar">AD</div>
            <div class="d-none d-md-block">
                <div class="fw-semibold">{{ Auth::user()->username }}</div>
                <div class="text-secondary small">Admin</div>
            </div>
        </div>
    </div>
</header>
