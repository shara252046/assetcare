<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class AssetHistoryController extends Controller
{
    public function show(Asset $asset)
    {
        
        $history = $asset->tickets()
            ->with('technician')
            ->where('status', 'Resolved')
            ->orderByRaw('COALESCE(resolved_at, updated_at) DESC')
            ->get();

        
        $open = $asset->tickets()
            ->with('technician')
            ->where('status', '!=', 'Resolved')
            ->latest()
            ->get();

        return view('asset-history', [
            'asset' => $asset,
            'history' => $history,
            'open' => $open,
            'totalCost' => $history->sum(fn ($t) => (float) $t->cost),
        ]);
    }
}

//ai pura file service history or warrenty er asset histiory dekhar jonno kora hoyeche