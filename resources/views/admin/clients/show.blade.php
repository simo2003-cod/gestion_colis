@extends('layouts.admin')

@section('title', $client->name)
@section('heading', $client->name)
@section('subheading', 'Profile, logistics footprint, and parcel history')

@push('styles')
    <style>
        .cc-profile-hero {
            border-radius: var(--cc-radius);
            border: 1px solid var(--cc-border);
            background: linear-gradient(135deg, #ffffff 0%, #fafbfe 55%, #fff7ed 130%);
            box-shadow: var(--cc-shadow-sm);
            padding: 1.5rem;
        }
        .cc-profile-avatar {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, rgba(249, 115, 22, 0.14), rgba(249, 115, 22, 0.05));
            border: 1px solid rgba(249, 115, 22, 0.22);
            color: var(--cc-orange-hover);
            box-shadow: var(--cc-shadow-xs);
        }
    </style>
@endpush

@section('content')
    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-lg-5">
            <div class="cc-profile-hero h-100">
                <div class="d-flex align-items-start gap-3">
                    <div class="cc-profile-avatar flex-shrink-0">
                        <i class="fa-solid fa-building fa-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="fw-bold mb-1 text-break">{{ $client->name }}</h4>
                        @if ($client->company)
                            <div class="text-muted fw-semibold">{{ $client->company }}</div>
                        @endif
                    </div>
                </div>
                <hr class="my-4 opacity-10">
                <dl class="row cc-dl small mb-0 gy-3">
                    <dt class="col-4">Email</dt>
                    <dd class="col-8 mb-0 text-break">{{ $client->email }}</dd>
                    <dt class="col-4">Phone</dt>
                    <dd class="col-8 mb-0">{{ $client->phone }}</dd>
                    <dt class="col-4">Address</dt>
                    <dd class="col-8 mb-0">{{ $client->address_line }}</dd>
                    <dt class="col-4">City</dt>
                    <dd class="col-8 mb-0">{{ $client->city }} @if($client->postal_code) · {{ $client->postal_code }} @endif</dd>
                </dl>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="cc-card h-100 overflow-hidden">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <div class="fw-bold">Parcel history</div>
                        <div class="small text-muted fw-normal">Latest movements for this account</div>
                    </div>
                    <a href="{{ route('admin.parcels.index', ['q' => $client->name]) }}" class="btn btn-cc-ghost btn-sm fw-semibold px-3">
                        <i class="fa-solid fa-filter me-2"></i>Match parcels
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 cc-table">
                        <thead>
                            <tr>
                                <th class="ps-4">Tracking</th>
                                <th>Receiver</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($client->parcels as $p)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('admin.parcels.show', $p) }}" class="cc-link">{{ $p->tracking_number }}</a>
                                    </td>
                                    <td class="fw-medium">{{ $p->receiver_name }}</td>
                                    <td>@include('admin.partials.status-badge', ['status' => $p->status, 'statuses' => $statuses])</td>
                                    <td class="text-end pe-4 text-muted small fw-semibold">{{ $p->updated_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 fw-medium">No parcels linked to this client yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.clients.index') }}" class="btn btn-cc-ghost fw-semibold px-4">
        <i class="fa-solid fa-arrow-left-long me-2"></i>Back to clients
    </a>
@endsection
