@extends('layouts.admin')

@section('title', 'Add parcel')
@section('heading', 'Add parcel')
@section('subheading', 'Capture sender, receiver, and shipment details in one flow')

@push('styles')
    <style>
        .cc-form-actions {
            position: sticky;
            bottom: 0;
            z-index: 20;
            margin-top: 2rem;
            padding: 1rem 0;
            background: linear-gradient(180deg, rgba(246, 247, 251, 0), rgba(246, 247, 251, 0.92) 25%, rgba(246, 247, 251, 1) 45%);
            border-top: 1px solid var(--cc-border);
        }
    </style>
@endpush

@section('content')
    <form method="post" action="{{ route('admin.parcels.store') }}" class="needs-validation" novalidate>
        @csrf
        @include('admin.parcels._form', ['parcel' => null, 'clients' => $clients, 'statuses' => $statuses])

        <div class="cc-form-actions d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ route('admin.parcels.index') }}" class="btn btn-cc-ghost fw-semibold px-4">
                <i class="fa-solid fa-arrow-left-long me-2"></i>Cancel
            </a>
            <button type="submit" class="btn btn-cc-primary btn-lg px-5 fw-bold">
                <i class="fa-solid fa-cloud-arrow-up me-2"></i>Save parcel
            </button>
        </div>
    </form>
@endsection
