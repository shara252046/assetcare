<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Ticket;
use Illuminate\Support\Carbon;

class BudgetService
{
    public function summary(?int $year = null): array
    {
        $year ??= today()->year;
        $monthly = (float) (Budget::where('year', $year)->value('monthly_amount') ?? 0);

        $tickets = Ticket::with('asset')
            ->where('status', 'Resolved')
            ->whereBetween('resolved_at', [Carbon::create($year, 1, 1)->startOfDay(), Carbon::create($year, 12, 31)->endOfDay()])
            ->get();

        $months = array_fill(1, 12, 0.0);
        foreach ($tickets as $t) {
            $months[$t->resolved_at->month] += (float) $t->cost;
        }

        $spentYear = array_sum($months);
        $yearly = $monthly * 12;
        $isCurrent = $year === today()->year;
        $spentMonth = $isCurrent ? $months[today()->month] : null;

        $withAsset = $tickets->filter(fn ($t) => $t->asset);

        return [
            'year' => $year,
            'isCurrentYear' => $isCurrent,
            'monthly' => $monthly,
            'yearly' => $yearly,
            'months' => $months,
            'spentYear' => $spentYear,
            'remainingYear' => $yearly - $spentYear,
            'spentMonth' => $spentMonth,
            'remainingMonth' => $isCurrent ? $monthly - $spentMonth : null,
            'percentMonth' => ($isCurrent && $monthly > 0) ? (int) round($spentMonth / $monthly * 100) : null,
            'byAsset' => $withAsset->groupBy('asset_id')
                ->map(fn ($g) => ['asset' => $g->first()->asset, 'total' => $g->sum(fn ($t) => (float) $t->cost)])
                ->sortByDesc('total')->take(10)->values(),
            'byCategory' => $withAsset->groupBy(fn ($t) => $t->asset->category)
                ->map(fn ($g) => $g->sum(fn ($t) => (float) $t->cost))->sortDesc(),
        ];
    }
}