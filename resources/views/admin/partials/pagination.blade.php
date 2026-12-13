<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 p-3">
    <span class="text-secondary small">
        Menampilkan {{ $items->firstItem() ?? 0 }}-{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} {{ $label }}
    </span>

    @if ($items->hasPages())
        {{ $items->onEachSide(1)->links('pagination::bootstrap-5') }}
    @endif
</div>
