<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Ticket;

class MaintenanceService
{
    public function generateDueTickets(): int
    {
        $assets = Asset::whereNotNull('next_service_date')
            ->whereDate('next_service_date', '<=', today()->toDateString())
            ->whereNotIn('status', Asset::INACTIVE)
            ->get();

        $created = 0;

        foreach ($assets as $asset) {
            $exists = Ticket::where('asset_id', $asset->id)
                ->where('source', 'Maintenance')
                ->where('status', '!=', 'Resolved')
                ->exists();

            if ($exists) {
                continue;
            }

            Ticket::createNumbered([
                'asset_id' => $asset->id,
                'issue' => 'Scheduled maintenance due (' . $asset->next_service_date->format('d M Y') . ')',
                'reporter' => 'System',
                'priority' => 'Medium',
                'status' => 'Open',
                'source' => 'Maintenance',
            ]);
            $created++;
        }

        return $created;
    }
}