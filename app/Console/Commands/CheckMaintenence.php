<?php

namespace App\Console\Commands;

use App\Services\MaintenanceService;
use Illuminate\Console\Command;

// When an Asset's "next Service Due" date arrives, the system automatically creates a Ticket.
// ai pura file ta Maintenance Schedule + Auto Ticket er kaj korar time a make kora hoyeche


class CheckMaintenance extends Command
{
    protected $signature = 'maintenance:check';

    protected $description = 'Automatically creates a Maintenance Ticket when the Service Due Date has passed';

    public function handle(MaintenanceService $service): int
    {
        $created = $service->generateDueTickets();

        $this->info($created > 0 ? "$created Maintenance Ticket(s) created" : 'No New Maintenance Ticket Needed');

        return self::SUCCESS;
    }
}