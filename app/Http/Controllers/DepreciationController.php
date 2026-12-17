<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class DepreciationController extends Controller
{
    public function index()
    {
        $assets = Asset::where('status', '!=', 'Disposed')
            ->withSum(['tickets as repair_cost' => fn ($q) => $q->where('status', 'Resolved')], 'cost')
            ->orderBy('code')->get();

        $tracked = $assets->filter(fn ($a) => $a->bookValue() !== null);

        return view('depreciation', [
            'assets' => $assets,
            'totalCost' => $tracked->sum(fn ($a) => (float) $a->purchase_price),
            'totalBook' => $tracked->sum(fn ($a) => $a->bookValue()),
            'replaceCount' => $assets->filter(fn ($a) => ($a->replacementAdvice()[1] ?? null) === 'bg-red')->count(),
            'missingCount' => $assets->count() - $tracked->count(),
        ]);
    }
}