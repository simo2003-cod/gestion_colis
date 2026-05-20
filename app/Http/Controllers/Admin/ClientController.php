<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Client::withCount('parcels')->orderBy('name');

        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', $q)
                    ->orWhere('email', 'like', $q)
                    ->orWhere('phone', 'like', $q)
                    ->orWhere('city', 'like', $q)
                    ->orWhere('company', 'like', $q);
            });
        }

        $clients = $query->paginate(10)->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function show(Client $client): View
    {
        $client->load(['parcels' => fn ($q) => $q->latest()->limit(25)]);

        return view('admin.clients.show', [
            'client' => $client,
            'statuses' => \App\Models\Parcel::statuses(),
        ]);
    }
}
