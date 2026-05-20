<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParcelRequest;
use App\Http\Requests\UpdateParcelRequest;
use App\Models\Client;
use App\Models\Parcel;
use App\Models\ParcelEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParcelController extends Controller
{
    public function index(Request $request): View
    {
        $query = Parcel::with('client')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(function ($w) use ($q) {
                $w->where('tracking_number', 'like', $q)
                    ->orWhere('sender_name', 'like', $q)
                    ->orWhere('receiver_name', 'like', $q)
                    ->orWhere('receiver_city', 'like', $q);
            });
        }

        $parcels = $query->paginate(12)->withQueryString();

        return view('admin.parcels.index', [
            'parcels' => $parcels,
            'statuses' => Parcel::statuses(),
        ]);
    }

    public function create(): View
    {
        return view('admin.parcels.create', [
            'clients' => Client::orderBy('name')->get(),
            'statuses' => Parcel::statuses(),
        ]);
    }

    public function store(StoreParcelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['tracking_number'] = Parcel::generateTrackingNumber();
        $data['delivered_at'] = $data['status'] === Parcel::STATUS_DELIVERED ? now() : null;

        $parcel = Parcel::create($data);

        $this->recordEvent($parcel, 'Parcel registered', 'Shipment created in CashColis.');

        if ($parcel->status === Parcel::STATUS_IN_TRANSIT) {
            $this->recordEvent($parcel, 'Out for delivery', 'Parcel picked up and is in transit.');
        }
        if ($parcel->status === Parcel::STATUS_DELIVERED) {
            $this->recordEvent($parcel, 'Delivered', 'Parcel successfully delivered to the receiver.');
        }
        if ($parcel->status === Parcel::STATUS_RETURNED) {
            $this->recordEvent($parcel, 'Returned', 'Parcel could not be delivered and was returned.');
        }

        return redirect()
            ->route('admin.parcels.show', $parcel)
            ->with('success', 'Parcel created successfully.');
    }

    public function show(Parcel $parcel): View
    {
        $parcel->load(['client', 'events']);

        $steps = [
            ['key' => Parcel::STATUS_PENDING, 'label' => 'Pending', 'icon' => 'fa-box'],
            ['key' => Parcel::STATUS_IN_TRANSIT, 'label' => 'In transit', 'icon' => 'fa-truck-fast'],
            ['key' => Parcel::STATUS_DELIVERED, 'label' => 'Delivered', 'icon' => 'fa-circle-check'],
            ['key' => Parcel::STATUS_RETURNED, 'label' => 'Returned', 'icon' => 'fa-rotate-left'],
        ];

        return view('admin.parcels.show', [
            'parcel' => $parcel,
            'statuses' => Parcel::statuses(),
            'steps' => $steps,
        ]);
    }

    public function edit(Parcel $parcel): View
    {
        return view('admin.parcels.edit', [
            'parcel' => $parcel,
            'clients' => Client::orderBy('name')->get(),
            'statuses' => Parcel::statuses(),
        ]);
    }

    public function update(UpdateParcelRequest $request, Parcel $parcel): RedirectResponse
    {
        $data = $request->validated();
        $previous = $parcel->status;

        if ($data['status'] === Parcel::STATUS_DELIVERED && $previous !== Parcel::STATUS_DELIVERED) {
            $data['delivered_at'] = now();
        } elseif ($data['status'] !== Parcel::STATUS_DELIVERED) {
            $data['delivered_at'] = null;
        }

        $parcel->update($data);

        if ($data['status'] !== $previous) {
            match ($data['status']) {
                Parcel::STATUS_IN_TRANSIT => $this->recordEvent($parcel, 'In transit', 'Status updated to in transit.'),
                Parcel::STATUS_DELIVERED => $this->recordEvent($parcel, 'Delivered', 'Parcel marked as delivered.'),
                Parcel::STATUS_RETURNED => $this->recordEvent($parcel, 'Returned', 'Parcel marked as returned.'),
                Parcel::STATUS_PENDING => $this->recordEvent($parcel, 'Pending', 'Parcel set back to pending.'),
                default => null,
            };
        }

        return redirect()
            ->route('admin.parcels.show', $parcel)
            ->with('success', 'Parcel updated successfully.');
    }

    public function destroy(Parcel $parcel): RedirectResponse
    {
        $parcel->delete();

        return redirect()
            ->route('admin.parcels.index')
            ->with('success', 'Parcel deleted.');
    }

    private function recordEvent(Parcel $parcel, string $title, ?string $description = null): void
    {
        ParcelEvent::create([
            'parcel_id' => $parcel->id,
            'title' => $title,
            'description' => $description,
            'happened_at' => now(),
        ]);
    }
}
