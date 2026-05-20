<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Parcel::count(),
            'delivered' => Parcel::where('status', Parcel::STATUS_DELIVERED)->count(),
            'pending' => Parcel::where('status', Parcel::STATUS_PENDING)->count(),
            'returned' => Parcel::where('status', Parcel::STATUS_RETURNED)->count(),
        ];

        $recentParcels = Parcel::with('client')
            ->latest()
            ->limit(8)
            ->get();

        $chart = $this->deliveryAnalytics();

        return view('admin.dashboard', compact('stats', 'recentParcels', 'chart'));
    }

    /**
     * @return array{labels: array<int, string>, delivered: array<int, int>, created: array<int, int>}
     */
    private function deliveryAnalytics(): array
    {
        $start = Carbon::now()->subDays(13)->startOfDay();

        $created = Parcel::query()
            ->select([DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as c')])
            ->where('created_at', '>=', $start)
            ->groupBy('day')
            ->pluck('c', 'day');

        $delivered = Parcel::query()
            ->select([DB::raw('DATE(delivered_at) as day'), DB::raw('COUNT(*) as c')])
            ->where('status', Parcel::STATUS_DELIVERED)
            ->whereNotNull('delivered_at')
            ->where('delivered_at', '>=', $start)
            ->groupBy('day')
            ->pluck('c', 'day');

        $labels = [];
        $deliveredSeries = [];
        $createdSeries = [];

        for ($i = 0; $i < 14; $i++) {
            $d = (clone $start)->addDays($i)->toDateString();
            $labels[] = Carbon::parse($d)->format('M j');
            $createdSeries[] = (int) ($created[$d] ?? 0);
            $deliveredSeries[] = (int) ($delivered[$d] ?? 0);
        }

        return [
            'labels' => $labels,
            'delivered' => $deliveredSeries,
            'created' => $createdSeries,
        ];
    }
}
