<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class AssetHistoryController extends Controller
{
    public function show(Asset $asset)
    {
        $history = $asset->tickets()
            ->with(['technician', 'vendor'])
            ->where('status', 'Resolved')
            ->orderByRaw('COALESCE(resolved_at, updated_at) DESC')
            ->get();

        $open = $asset->tickets()
            ->with('technician')
            ->where('status', '!=', 'Resolved')
            ->workOrder()
            ->get();

        return view('asset-history', [
            'asset' => $asset->load('vendor'),
            'history' => $history,
            'open' => $open,
            'totalCost' => $history->sum(fn ($t) => (float) $t->cost),
        ]);
    }
}