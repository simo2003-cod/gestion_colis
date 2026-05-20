@php
    $statuses = $statuses ?? \App\Models\Parcel::statuses();
    $map = [
        'pending' => ['bg' => 'rgba(245, 158, 11, 0.14)', 'fg' => '#b45309', 'bd' => 'rgba(245, 158, 11, 0.35)', 'icon' => 'fa-hourglass-half'],
        'in_transit' => ['bg' => 'rgba(14, 165, 233, 0.12)', 'fg' => '#0369a1', 'bd' => 'rgba(14, 165, 233, 0.35)', 'icon' => 'fa-truck-fast'],
        'delivered' => ['bg' => 'rgba(34, 197, 94, 0.12)', 'fg' => '#15803d', 'bd' => 'rgba(34, 197, 94, 0.35)', 'icon' => 'fa-circle-check'],
        'returned' => ['bg' => 'rgba(100, 116, 139, 0.14)', 'fg' => '#475569', 'bd' => 'rgba(100, 116, 139, 0.35)', 'icon' => 'fa-rotate-left'],
    ];
    $cfg = $map[$status] ?? ['bg' => '#f1f5f9', 'fg' => '#475569', 'bd' => '#e2e8f0', 'icon' => 'fa-circle'];
@endphp
<span class="cc-status-badge d-inline-flex align-items-center gap-2 fw-semibold"
      style="font-size:0.78rem;padding:0.35rem 0.75rem;border-radius:999px;background:{{ $cfg['bg'] }};color:{{ $cfg['fg'] }};border:1px solid {{ $cfg['bd'] }};">
    <i class="fa-solid {{ $cfg['icon'] }}" style="font-size:0.85rem;opacity:0.9;"></i>
    <span>{{ $statuses[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
</span>
