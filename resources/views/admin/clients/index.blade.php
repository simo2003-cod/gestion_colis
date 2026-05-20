@extends('layouts.admin')

@section('title', 'Clients')
@section('heading', 'Clients')
@section('subheading', 'Commercial accounts, contacts, and shipment history')

@section('content')
    <div class="cc-filter-bar mb-4">
        <form class="row g-3 g-lg-4 align-items-end" method="get" action="{{ route('admin.clients.index') }}">
            <div class="col-lg-9">
                <label class="form-label small fw-semibold text-uppercase text-muted mb-2" style="letter-spacing:0.06em;">Search directory</label>
                <div class="input-group cc-search">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control fw-medium" placeholder="Name, email, phone, city, company…" autocomplete="off">
                </div>
            </div>
            <div class="col-lg-3 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-cc-primary flex-grow-1">
                    <i class="fa-solid fa-magnifying-glass me-2"></i>Search
                </button>
                <a href="{{ route('admin.clients.index') }}" class="btn btn-cc-ghost fw-semibold">Reset</a>
            </div>
        </form>
    </div>

    <div class="cc-card overflow-hidden">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold">Client directory</div>
                <div class="small text-muted fw-normal">Linked parcels and contact channels</div>
            </div>
            <span class="cc-chip-time py-2">{{ $clients->total() }} accounts</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 cc-table">
                <thead>
                    <tr>
                        <th class="ps-4">Client</th>
                        <th>Contact</th>
                        <th>City</th>
                        <th>Parcels</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $client->name }}</div>
                                @if ($client->company)
                                    <div class="small text-muted fw-medium">{{ $client->company }}</div>
                                @endif
                            </td>
                            <td class="small">
                                <div class="fw-medium"><i class="fa-solid fa-envelope me-2 text-muted opacity-75"></i>{{ $client->email }}</div>
                                <div class="fw-medium text-muted"><i class="fa-solid fa-phone me-2 opacity-75"></i>{{ $client->phone }}</div>
                            </td>
                            <td class="text-muted fw-medium">{{ $client->city }}</td>
                            <td>
                                <span class="cc-chip-time py-2">{{ $client->parcels_count }} linked</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-cc-primary btn-sm px-3 fw-semibold">
                                    <i class="fa-solid fa-clock-rotate-left me-2"></i>History
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5 fw-medium">No clients found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($clients->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $clients->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
