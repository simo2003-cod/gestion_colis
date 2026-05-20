@extends('layouts.admin')

@section('title', 'Parcels')
@section('heading', 'Parcels')
@section('subheading', 'Search, filter, and orchestrate every shipment')

@section('content')
    <div class="cc-filter-bar mb-4">
        <form class="row g-3 g-lg-4 align-items-end" method="get" action="{{ route('admin.parcels.index') }}">
            <div class="col-lg-5">
                <label class="form-label small fw-semibold text-uppercase text-muted mb-2" style="letter-spacing:0.06em;">Search</label>
                <div class="input-group cc-search">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control fw-medium" placeholder="Tracking, receiver, city…" autocomplete="off">
                </div>
            </div>
            <div class="col-lg-4">
                <label class="form-label small fw-semibold text-uppercase text-muted mb-2" style="letter-spacing:0.06em;">Status</label>
                <div class="form-floating">
                    <select name="status" id="filter_status" class="form-select fw-semibold">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <label for="filter_status">Parcel status</label>
                </div>
            </div>
            <div class="col-lg-3 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-cc-primary flex-grow-1">
                    <i class="fa-solid fa-sliders me-2"></i>Apply filters
                </button>
                <a href="{{ route('admin.parcels.index') }}" class="btn btn-cc-ghost fw-semibold">Reset</a>
            </div>
        </form>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="text-muted small fw-medium">
            Showing <span class="text-dark fw-bold">{{ $parcels->firstItem() ?? 0 }}</span>–<span class="text-dark fw-bold">{{ $parcels->lastItem() ?? 0 }}</span>
            of <span class="text-dark fw-bold">{{ $parcels->total() }}</span> parcels
        </div>
        <a href="{{ route('admin.parcels.create') }}" class="btn btn-cc-primary">
            <i class="fa-solid fa-plus me-2"></i>New parcel
        </a>
    </div>

    <div class="cc-card overflow-hidden">
        <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 cc-table">
                    <thead>
                        <tr>
                            <th class="ps-4">Tracking</th>
                            <th>Receiver</th>
                            <th>City</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($parcels as $parcel)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('admin.parcels.show', $parcel) }}" class="cc-link">{{ $parcel->tracking_number }}</a>
                                </td>
                                <td class="fw-medium">{{ $parcel->receiver_name }}</td>
                                <td class="text-muted">{{ $parcel->receiver_city }}</td>
                                <td class="text-muted">{{ $parcel->client?->name ?? '—' }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $parcel->status, 'statuses' => $statuses])</td>
                                <td class="text-end pe-4 text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('admin.parcels.show', $parcel) }}" class="cc-btn-icon" title="View">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.parcels.edit', $parcel) }}" class="cc-btn-icon" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <button type="button" class="cc-btn-icon cc-btn-icon--danger" title="Delete"
                                                data-cc-delete="{{ route('admin.parcels.destroy', $parcel) }}">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5 fw-medium">No parcels match your filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @if ($parcels->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $parcels->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
