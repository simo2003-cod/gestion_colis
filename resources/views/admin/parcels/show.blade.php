@extends('layouts.admin')

@section('title', $parcel->tracking_number)
@section('heading', 'Parcel details')
@section('subheading', 'Tracking, contacts, and live delivery timeline')

@push('styles')
    <style>
        .cc-hero-track {
            border-radius: var(--cc-radius);
            border: 1px solid rgba(249, 115, 22, 0.22);
            background:
                radial-gradient(900px 240px at 0% 0%, rgba(249, 115, 22, 0.12), transparent 55%),
                linear-gradient(180deg, #ffffff 0%, #fffdfb 100%);
            box-shadow: var(--cc-shadow-sm);
            padding: 1.5rem 1.5rem 1.35rem;
        }
        .cc-track-code {
            font-size: clamp(1.35rem, 2.4vw, 2rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            word-break: break-all;
        }
        .cc-stepper {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.35rem;
            margin-bottom: 0.75rem;
        }
        .cc-step {
            text-align: center;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--cc-muted-2);
            padding: 0.45rem 0.25rem;
            border-radius: 999px;
            border: 1px solid transparent;
            background: transparent;
            transition: background var(--cc-transition), color var(--cc-transition), border-color var(--cc-transition);
        }
        .cc-step.is-active {
            color: var(--cc-orange-hover);
            background: rgba(249, 115, 22, 0.08);
            border-color: rgba(249, 115, 22, 0.22);
        }
        .cc-step.is-done {
            color: var(--cc-text-soft);
            background: var(--cc-bg);
            border-color: var(--cc-border);
        }
        .cc-progress {
            height: 9px;
            border-radius: 999px;
            background: #eef2f7;
            overflow: hidden;
        }
        .cc-progress-bar {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #fb923c, var(--cc-orange), #ea580c);
            box-shadow: 0 10px 24px rgba(249, 115, 22, 0.25);
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .cc-timeline {
            position: relative;
            padding-left: 0.25rem;
        }
        .cc-timeline::before {
            content: "";
            position: absolute;
            left: 18px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: linear-gradient(180deg, rgba(249, 115, 22, 0.35), rgba(148, 163, 184, 0.25));
            border-radius: 99px;
        }
        .cc-tl-item {
            position: relative;
            padding: 0 0 1.25rem 3rem;
        }
        .cc-tl-item:last-child { padding-bottom: 0; }
        .cc-tl-dot {
            position: absolute;
            left: 10px;
            top: 4px;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #fff;
            border: 2px solid rgba(249, 115, 22, 0.55);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }
        .cc-tl-card {
            border: 1px solid var(--cc-border);
            border-radius: var(--cc-radius-sm);
            background: #fff;
            padding: 0.85rem 1rem;
            transition: border-color var(--cc-transition), box-shadow var(--cc-transition), transform var(--cc-transition);
        }
        .cc-tl-card:hover {
            border-color: #e4e8f0;
            box-shadow: var(--cc-shadow-xs);
            transform: translateY(-1px);
        }
        .cc-dl dt {
            color: var(--cc-muted);
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .cc-dl dd {
            font-weight: 600;
            color: var(--cc-text);
        }
    </style>
@endpush

@section('content')
    @php
        $order = ['pending' => 0, 'in_transit' => 1, 'delivered' => 2, 'returned' => 3];
        $current = $order[$parcel->status] ?? 0;
        $labels = ['Pending', 'In transit', 'Delivered', 'Returned'];
        $pct = $current === 3 ? 100 : ($current / 3) * 100;
    @endphp

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-lg-5">
            <div class="cc-hero-track h-100 d-flex flex-column">
                <div class="text-uppercase fw-bold cc-stat-label mb-2">Tracking number</div>
                <div class="cc-track-code text-dark">{{ $parcel->tracking_number }}</div>
                <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                    @include('admin.partials.status-badge', ['status' => $parcel->status, 'statuses' => $statuses])
                    @if ($parcel->client)
                        <span class="cc-chip-time py-2">
                            <i class="fa-solid fa-briefcase me-2 opacity-75"></i>{{ $parcel->client->name }}
                        </span>
                    @endif
                </div>
                <div class="mt-auto pt-4 row g-2 small fw-medium text-muted">
                    <div class="col-sm-6">
                        <i class="fa-regular fa-calendar me-2 text-warning"></i>Created {{ $parcel->created_at->format('M j, Y') }}
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        @if ($parcel->delivered_at)
                            <i class="fa-solid fa-circle-check me-2 text-success"></i>Delivered {{ $parcel->delivered_at->format('M j, Y') }}
                        @else
                            <i class="fa-solid fa-truck me-2"></i>Not delivered yet
                        @endif
                    </div>
                </div>
                <div class="mt-4 d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.parcels.edit', $parcel) }}" class="btn btn-cc-primary">
                        <i class="fa-solid fa-pen me-2"></i>Edit parcel
                    </a>
                    <button type="button" class="btn btn-outline-danger fw-semibold"
                            data-cc-delete="{{ route('admin.parcels.destroy', $parcel) }}">
                        <i class="fa-regular fa-trash-can me-2"></i>Delete
                    </button>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="cc-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between gap-2">
                    <span class="fw-bold">Shipment progress</span>
                    <span class="cc-chip-time py-2">Live status</span>
                </div>
                <div class="card-body">
                    <div class="cc-stepper">
                        @foreach ($labels as $i => $lab)
                            <div class="cc-step {{ $i < $current ? 'is-done' : '' }} {{ $i === $current ? 'is-active' : '' }}">{{ $lab }}</div>
                        @endforeach
                    </div>
                    <div class="cc-progress mb-3">
                        <div class="cc-progress-bar" style="width: {{ $pct }}%;"></div>
                    </div>
                    <p class="small text-muted mb-0 fw-medium">
                        Current stage: <span class="text-dark">{{ $statuses[$parcel->status] ?? $parcel->status }}</span>.
                        @if ($parcel->status === \App\Models\Parcel::STATUS_RETURNED)
                            This parcel was returned to the sender or hub.
                        @elseif ($parcel->status === \App\Models\Parcel::STATUS_DELIVERED)
                            Delivery completed successfully.
                        @elseif ($parcel->status === \App\Models\Parcel::STATUS_IN_TRANSIT)
                            Parcel is moving through the CashColis network.
                        @else
                            Awaiting pickup or processing.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-md-6">
            <div class="cc-card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </span>
                    <span class="fw-bold">Sender</span>
                </div>
                <div class="card-body">
                    <div class="fw-bold fs-6">{{ $parcel->sender_name }}</div>
                    <div class="text-muted small fw-medium mt-1">{{ $parcel->sender_email }}</div>
                    <div class="text-muted small fw-medium">{{ $parcel->sender_phone }}</div>
                    <hr class="my-3 opacity-10">
                    <div class="small fw-medium">{{ $parcel->sender_address }}</div>
                    <div class="small text-muted fw-medium">{{ $parcel->sender_city }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="cc-card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
                        <i class="fa-solid fa-house-chimney-user"></i>
                    </span>
                    <span class="fw-bold">Receiver</span>
                </div>
                <div class="card-body">
                    <div class="fw-bold fs-6">{{ $parcel->receiver_name }}</div>
                    <div class="text-muted small fw-medium mt-1">{{ $parcel->receiver_email }}</div>
                    <div class="text-muted small fw-medium">{{ $parcel->receiver_phone }}</div>
                    <hr class="my-3 opacity-10">
                    <div class="small fw-medium">{{ $parcel->receiver_address }}</div>
                    <div class="small text-muted fw-medium">{{ $parcel->receiver_city }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-xl-4">
        <div class="col-lg-5">
            <div class="cc-card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
                        <i class="fa-solid fa-box"></i>
                    </span>
                    <span class="fw-bold">Parcel information</span>
                </div>
                <div class="card-body">
                    <dl class="row cc-dl small mb-0 gy-3">
                        <dt class="col-5">Weight</dt>
                        <dd class="col-7 mb-0">{{ number_format((float) $parcel->weight_kg, 2) }} kg</dd>
                        <dt class="col-5">Dimensions</dt>
                        <dd class="col-7 mb-0">{{ $parcel->dimensions ?? '—' }}</dd>
                        <dt class="col-5">Service</dt>
                        <dd class="col-7 mb-0 text-capitalize">{{ str_replace('_', ' ', $parcel->service_type) }}</dd>
                        <dt class="col-5">Description</dt>
                        <dd class="col-7 mb-0 fw-normal text-secondary">{{ $parcel->description ?? '—' }}</dd>
                        <dt class="col-5">Notes</dt>
                        <dd class="col-7 mb-0 fw-normal text-secondary">{{ $parcel->notes ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="cc-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
                            <i class="fa-solid fa-route"></i>
                        </span>
                        <span class="fw-bold">Delivery timeline</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="cc-timeline">
                        @forelse ($parcel->events as $event)
                            <div class="cc-tl-item">
                                <span class="cc-tl-dot"></span>
                                <div class="cc-tl-card">
                                    <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start">
                                        <div class="fw-bold">{{ $event->title }}</div>
                                        <div class="small text-muted fw-semibold">
                                            <i class="fa-regular fa-clock me-1"></i>{{ $event->happened_at->format('M j, Y · H:i') }}
                                        </div>
                                    </div>
                                    @if ($event->description)
                                        <div class="small text-muted fw-medium mt-2 mb-0">{{ $event->description }}</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-muted small fw-medium py-2">No tracking events recorded yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
