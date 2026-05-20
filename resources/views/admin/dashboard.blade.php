@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Network health, throughput, and live shipment activity')

@push('styles')
    <style>
        .cc-stat-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--cc-border);
            border-radius: var(--cc-radius);
            background: linear-gradient(180deg, #ffffff 0%, #fafbfe 100%);
            box-shadow: var(--cc-shadow-sm);
            padding: 1.25rem 1.35rem;
            transition: transform var(--cc-transition), box-shadow var(--cc-transition), border-color var(--cc-transition);
        }
        .cc-stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, rgba(249, 115, 22, 0.15), rgba(249, 115, 22, 0.85), rgba(251, 146, 60, 0.35));
            opacity: 0.85;
        }
        .cc-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--cc-shadow-md);
            border-color: #e4e8f0;
        }
        .cc-stat-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--cc-muted);
        }
        .cc-stat-value {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--cc-text);
            line-height: 1.1;
            margin-top: 0.35rem;
        }
        .cc-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            border: 1px solid var(--cc-border);
            background: #fff;
            color: var(--cc-orange);
            box-shadow: var(--cc-shadow-xs);
        }
        .cc-chart-wrap {
            position: relative;
            padding: 0.25rem 0.25rem 0.5rem;
        }
        .cc-chart-frame {
            position: relative;
            height: 280px;
        }
        .cc-activity-item {
            display: flex;
            gap: 0.85rem;
            padding: 0.85rem 0;
            border-bottom: 1px solid #f1f3f8;
            transition: background var(--cc-transition);
            border-radius: var(--cc-radius-sm);
            margin: 0 -0.5rem;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        .cc-activity-item:last-child { border-bottom: 0; }
        .cc-activity-item:hover { background: rgba(249, 115, 22, 0.04); }
        .cc-activity-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            margin-top: 0.35rem;
            background: linear-gradient(180deg, #fb923c, var(--cc-orange));
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.12);
            flex-shrink: 0;
        }
        .cc-quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.85rem 1rem;
            border-radius: var(--cc-radius-sm);
            border: 1px solid var(--cc-border);
            background: #fff;
            color: var(--cc-text);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: border-color var(--cc-transition), box-shadow var(--cc-transition), transform var(--cc-transition), background var(--cc-transition);
        }
        .cc-quick-link:hover {
            border-color: rgba(249, 115, 22, 0.35);
            box-shadow: var(--cc-shadow-xs);
            transform: translateY(-1px);
            background: linear-gradient(135deg, #fffdfb, #fff);
        }
        .cc-quick-link i.text-warning { opacity: 0.95; }
    </style>
@endpush

@section('content')
    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card h-100 d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="cc-stat-label">Total parcels</div>
                    <div class="cc-stat-value">{{ number_format($stats['total']) }}</div>
                    <div class="cc-field-hint mt-2 mb-0">All time in your workspace</div>
                </div>
                <div class="cc-stat-icon text-primary" style="color: var(--cc-orange) !important;">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card h-100 d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="cc-stat-label">Delivered</div>
                    <div class="cc-stat-value">{{ number_format($stats['delivered']) }}</div>
                    <div class="cc-field-hint mt-2 mb-0">Successfully completed</div>
                </div>
                <div class="cc-stat-icon" style="color: #16a34a !important; border-color: rgba(34, 197, 94, 0.25); background: rgba(34, 197, 94, 0.06);">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card h-100 d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="cc-stat-label">Pending</div>
                    <div class="cc-stat-value">{{ number_format($stats['pending']) }}</div>
                    <div class="cc-field-hint mt-2 mb-0">Awaiting next action</div>
                </div>
                <div class="cc-stat-icon" style="color: #ca8a04 !important; border-color: rgba(234, 179, 8, 0.28); background: rgba(250, 204, 21, 0.08);">
                    <i class="fa-solid fa-hourglass-start"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card h-100 d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="cc-stat-label">Returned</div>
                    <div class="cc-stat-value">{{ number_format($stats['returned']) }}</div>
                    <div class="cc-field-hint mt-2 mb-0">Rerouted or returned to hub</div>
                </div>
                <div class="cc-stat-icon" style="color: #64748b !important;">
                    <i class="fa-solid fa-rotate-left"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-xl-8">
            <div class="cc-card h-100">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
                            <i class="fa-solid fa-chart-line"></i>
                        </span>
                        <div>
                            <div class="fw-bold">Delivery analytics</div>
                            <div class="small text-muted fw-normal">New intake vs. completed deliveries</div>
                        </div>
                    </div>
                    <span class="cc-chip-time">Last 14 days</span>
                </div>
                <div class="card-body">
                    <div class="cc-chart-wrap">
                        <div class="cc-chart-frame">
                            <canvas id="deliveryChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="cc-card mb-3">
                <div class="card-header">
                    <span class="fw-bold">Quick actions</span>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('admin.parcels.create') }}" class="cc-quick-link">
                        <span><i class="fa-solid fa-plus me-2 text-warning"></i>Create shipment</span>
                        <i class="fa-solid fa-arrow-right-long text-muted small"></i>
                    </a>
                    <a href="{{ route('admin.parcels.index') }}" class="cc-quick-link">
                        <span><i class="fa-solid fa-list-check me-2 text-warning"></i>Review queue</span>
                        <i class="fa-solid fa-arrow-right-long text-muted small"></i>
                    </a>
                    <a href="{{ route('admin.clients.index') }}" class="cc-quick-link">
                        <span><i class="fa-solid fa-users me-2 text-warning"></i>Client directory</span>
                        <i class="fa-solid fa-arrow-right-long text-muted small"></i>
                    </a>
                </div>
            </div>
            <div class="cc-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span class="fw-bold">Activity</span>
                    <span class="badge rounded-pill fw-semibold" style="background: var(--cc-bg); color: var(--cc-muted); border: 1px solid var(--cc-border);">Live</span>
                </div>
                <div class="card-body pt-2 pb-2">
                    @forelse ($recentParcels->take(5) as $p)
                        <div class="cc-activity-item">
                            <span class="cc-activity-dot"></span>
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <a href="{{ route('admin.parcels.show', $p) }}" class="cc-link text-truncate">{{ $p->tracking_number }}</a>
                                    @include('admin.partials.status-badge', ['status' => $p->status])
                                </div>
                                <div class="small text-muted mt-1 text-truncate">To {{ $p->receiver_name }} · {{ $p->receiver_city }}</div>
                                <div class="cc-field-hint mt-1 mb-0">{{ $p->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small py-3">No recent activity yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="cc-card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold">Recent parcels</div>
                <div class="small text-muted fw-normal">Latest updates across your operations</div>
            </div>
            <a href="{{ route('admin.parcels.index') }}" class="btn btn-cc-ghost btn-sm fw-semibold px-3">View all</a>
        </div>
        <div class="cc-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 cc-table">
                    <thead>
                        <tr>
                            <th class="ps-4">Tracking</th>
                            <th>Receiver</th>
                            <th>City</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentParcels as $p)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('admin.parcels.show', $p) }}" class="cc-link">{{ $p->tracking_number }}</a>
                                </td>
                                <td class="fw-medium">{{ $p->receiver_name }}</td>
                                <td class="text-muted">{{ $p->receiver_city }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $p->status])</td>
                                <td class="text-end pe-4 text-muted small fw-medium">{{ $p->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">No parcels yet. Seed the database or add a parcel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('deliveryChart');
        const labels = @json($chart['labels']);
        const gridColor = 'rgba(148, 163, 184, 0.18)';
        const tickColor = '#64748b';
        const font = { family: "'Plus Jakarta Sans', system-ui, sans-serif", size: 11, weight: '600' };

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'New parcels',
                        data: @json($chart['created']),
                        borderColor: '#94a3b8',
                        backgroundColor: 'rgba(148, 163, 184, 0.12)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        pointHoverRadius: 4,
                        borderWidth: 2,
                    },
                    {
                        label: 'Delivered',
                        data: @json($chart['delivered']),
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.14)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        pointHoverRadius: 4,
                        borderWidth: 2.5,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 18,
                            font: { ...font, size: 12 },
                            color: tickColor,
                        },
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.92)',
                        titleFont: { ...font, size: 12 },
                        bodyFont: { ...font, size: 12 },
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: true,
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: tickColor, font },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: gridColor },
                        ticks: { color: tickColor, font, precision: 0 },
                    },
                },
            },
        });
    </script>
@endpush
