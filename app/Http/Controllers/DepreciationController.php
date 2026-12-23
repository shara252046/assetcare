<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class DepreciationController extends Controller
{
    // Replace (lal) -> Plan replacement (holud) -> Healthy (shobuj) -> data nai
    private function rank(Asset $a): int
    {
        $advice = $a->replacementAdvice();

        return $advice ? ['bg-red' => 0, 'bg-yellow' => 1, 'bg-green' => 2][$advice[1]] : 3;
    }

    public function index()
    {
        $assets = Asset::where('status', '!=', 'Disposed')
            ->withSum(['tickets as repair_cost' => fn ($q) => $q->where('status', 'Resolved')], 'cost')
            ->get()
            ->sortBy([
                fn ($a, $b) => $this->rank($a) <=> $this->rank($b),
                fn ($a, $b) => ($a->lifeLeftYears() ?? 999) <=> ($b->lifeLeftYears() ?? 999),
                fn ($a, $b) => strcmp($a->code, $b->code),
            ])
            ->values();

        $tracked = $assets->filter(fn ($a) => $a->bookValue() !== null);

        return view('depreciation', [
            'assets' => $assets,
            'totalCost' => $tracked->sum(fn ($a) => (float) $a->purchase_price),
            'totalBook' => $tracked->sum(fn ($a) => $a->bookValue()),
            'replaceCount' => $assets->filter(fn ($a) => $this->rank($a) === 0)->count(),
            'missingCount' => $assets->count() - $tracked->count(),
        ]);
    }
}