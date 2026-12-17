<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Ticket;

class DowntimeService
{
    public function report(int $days = 30): array
    {
        $to = now();
        $from = now()->subDays($days);

        $tickets = Ticket::where('created_at', '<=', $to)
            ->where(fn ($q) => $q->whereNull('resolved_at')->orWhere('resolved_at', '>=', $from))
            ->get();

        $window = $days * 86400;
        $rows = [];

        foreach (Asset::where('status', '!=', 'Disposed')->orderBy('code')->get() as $asset) {
            $own = $tickets->where('asset_id', $asset->id);
            $planned = 0;
            $unplanned = 0;
            $intervals = [];

            foreach ($own as $t) {
                $s = max($t->created_at->getTimestamp(), $from->getTimestamp());
                $e = ($t->resolved_at ?? $to)->getTimestamp();

                if ($e <= $s) {
                    continue;
                }

                if ($t->source === 'Maintenance') {
                    $planned += $e - $s;
                } else {
                    $unplanned += $e - $s;
                }
                $intervals[] = [$s, $e];
            }

            $rows[] = [
                'asset' => $asset,
                'planned' => round($planned / 3600, 1),
                'unplanned' => round($unplanned / 3600, 1),
                'incidents' => $own->count(),
                'availability' => round(max(0, 100 - $this->unionSeconds($intervals) / $window * 100), 1),
            ];
        }

        $rows = collect($rows);

        return [
            'days' => $days,
            'rows' => $rows->sortByDesc(fn ($r) => $r['planned'] + $r['unplanned'])->values(),
            'availability' => $rows->isEmpty() ? 100 : round($rows->avg('availability'), 1),
            'plannedTotal' => round($rows->sum('planned'), 1),
            'unplannedTotal' => round($rows->sum('unplanned'), 1),
            'incidents' => $rows->sum('incidents'),
            'problematic' => $rows->filter(fn ($r) => $r['unplanned'] > 0)->sortByDesc('unplanned')->take(5)->values(),
        ];
    }

    private function unionSeconds(array $intervals): int
    {
        usort($intervals, fn ($a, $b) => $a[0] <=> $b[0]);

        $total = 0;
        $curS = null;
        $curE = null;

        foreach ($intervals as [$s, $e]) {
            if ($curE === null || $s > $curE) {
                if ($curE !== null) {
                    $total += $curE - $curS;
                }
                $curS = $s;
                $curE = $e;
            } else {
                $curE = max($curE, $e);
            }
        }

        return $curE !== null ? $total + ($curE - $curS) : $total;
    }
}