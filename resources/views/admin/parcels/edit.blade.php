@extends('layouts.admin')

@section('title', 'Edit parcel')
@section('heading', 'Edit parcel')
@section('subheading', $parcel->tracking_number)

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
    <form method="post" action="{{ route('admin.parcels.update', $parcel) }}" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        @include('admin.parcels._form', ['parcel' => $parcel, 'clients' => $clients, 'statuses' => $statuses])

        <div class="cc-form-actions d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ route('admin.parcels.show', $parcel) }}" class="btn btn-cc-ghost fw-semibold px-4">
                <i class="fa-solid fa-arrow-left-long me-2"></i>Back
            </a>
            <button type="submit" class="btn btn-cc-primary btn-lg px-5 fw-bold">
                <i class="fa-solid fa-rotate me-2"></i>Update parcel
            </button>
        </div>
    </form>
@endsection
