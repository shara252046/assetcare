<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Ticket;
use Illuminate\Support\Collection;

class InsightService
{
    public function __construct(private BudgetService $budget)
    {
    }

    public function generate(int $limit = 8): Collection
    {
        $items = collect();

        // 1. SLA breach
        $breached = Ticket::where('status', '!=', 'Resolved')->whereNotNull('due_at')->where('due_at', '<', now())->count();
        if ($breached > 0) {
            $items->push($this->item('danger', "{$breached} open ticket(s) have breached their SLA.", route('admin.home')));
        }

        // 2. Ekta asset e bar bar issue (last 30 din)
        $repeat = Ticket::selectRaw('asset_id, count(*) as n')
            ->where('source', 'Issue Report')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('asset_id')->havingRaw('count(*) >= 3')
            ->with('asset')->get();
        foreach ($repeat as $r) {
            if ($r->asset) {
                $items->push($this->item('warning', "{$r->asset->name} ({$r->asset->code}) had {$r->n} issue reports in the last 30 days.", route('assets.details', $r->asset->code)));
            }
        }

        // 3. 5 diner moddhe maintenance due
        $soon = Asset::whereNotIn('status', Asset::INACTIVE)
            ->whereBetween('next_service_date', [today()->toDateString(), today()->addDays(5)->toDateString()])
            ->orderBy('next_service_date')->limit(3)->get();
        foreach ($soon as $a) {
            $d = $a->serviceDaysLeft();
            $when = $d === 0 ? 'today' : "in {$d} day(s)";
            $items->push($this->item('info', "{$a->name} ({$a->code}) maintenance is due {$when}.", route('maintenance.index')));
        }

        // 4. Overdue maintenance
        $overdue = Asset::whereNotIn('status', Asset::INACTIVE)->whereNotNull('next_service_date')
            ->whereDate('next_service_date', '<', today()->toDateString())->count();
        if ($overdue > 0) {
            $items->push($this->item('warning', "{$overdue} asset(s) have overdue maintenance.", route('maintenance.index')));
        }

        // 5. 30 diner moddhe warranty shesh
        $warranty = Asset::whereBetween('warranty_end', [today()->toDateString(), today()->addDays(30)->toDateString()])
            ->orderBy('warranty_end')->limit(3)->get();
        foreach ($warranty as $a) {
            $items->push($this->item('info', "{$a->name} ({$a->code}) warranty ends in {$a->daysLeft()} day(s).", route('warranty.index')));
        }

        // 6. Cost trend (last 6 mash vs ager 6 mash)
        $recent = $this->costByAsset(now()->subMonths(6), now());
        $prev = $this->costByAsset(now()->subMonths(12), now()->subMonths(6));
        $shown = 0;
        foreach ($recent as $assetId => $total) {
            $p = (float) ($prev[$assetId] ?? 0);
            if ($shown < 2 && $p > 0 && $total >= $p * 1.25 && ($asset = Asset::find($assetId))) {
                $pct = (int) round(($total / $p - 1) * 100);
                $items->push($this->item('warning', "{$asset->name} ({$asset->code}) maintenance cost is up {$pct}% vs the previous 6 months.", route('assets.details', $asset->code)));
                $shown++;
            }
        }

        // 7. Replacement advice
        $advice = Asset::whereNotIn('status', Asset::INACTIVE)
            ->withSum(['tickets as repair_cost' => fn ($q) => $q->where('status', 'Resolved')], 'cost')
            ->get();
        $count = 0;
        foreach ($advice as $a) {
            $r = $a->replacementAdvice();
            if ($count < 3 && $r && $r[1] !== 'bg-green') {
                $items->push($this->item($r[1] === 'bg-red' ? 'warning' : 'info', "{$a->name} ({$a->code}): {$r[0]}.", route('depreciation.index')));
                $count++;
            }
        }

        // 8. Budget usage
        $b = $this->budget->summary();
        if ($b['percentMonth'] !== null && $b['percentMonth'] >= 80) {
            $items->push($this->item($b['percentMonth'] >= 100 ? 'danger' : 'warning', "This month's maintenance budget is {$b['percentMonth']}% used.", route('budget.index')));
        }

        $rank = ['danger' => 0, 'warning' => 1, 'info' => 2];

        return $items->sortBy(fn ($i) => $rank[$i['type']])->take($limit)->values();
    }

    private function costByAsset($from, $to)
    {
        return Ticket::where('status', 'Resolved')->whereBetween('resolved_at', [$from, $to])
            ->groupBy('asset_id')->selectRaw('asset_id, sum(cost) as total')->pluck('total', 'asset_id');
    }

    private function item(string $type, string $text, string $url): array
    {
        return compact('type', 'text', 'url');
    }
}