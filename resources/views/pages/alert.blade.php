{{-- File: resources/views/components/alert.blade.php --}}
<div class="alert alert-{{ $type }} alert-dismissible fade show d-flex align-items-center gap-2"
     role="alert">
    @if ($type === 'success') <span>✅</span>
    @elseif ($type === 'danger') <span>❌</span>
    @elseif ($type === 'warning') <span>⚠️</span>
    @else <span>💡</span>
    @endif

    <span>{{ $message }}</span>

    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
