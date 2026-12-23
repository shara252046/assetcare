<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class WarrantyController extends Controller
{
    public function index()
    {
        // Expired -> Expiring soon -> OK, tar moddhe date onujayi ascending
        $rank = function (Asset $a): int {
            $d = $a->daysLeft();

            return $d < 0 ? 0 : ($d <= 30 ? 1 : 2);
        };

        $assets = Asset::whereNotNull('warranty_end')->get()
            ->sortBy([
                fn ($a, $b) => $rank($a) <=> $rank($b),
                fn ($a, $b) => $a->warranty_end->getTimestamp() <=> $b->warranty_end->getTimestamp(),
            ])
            ->values();

        return view('warranty', [
            'assets' => $assets,
            'noWarranty' => Asset::whereNull('warranty_end')->orderBy('code')->get(),
        ]);
    }
}