<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    // Excel e "=" "+" "-" "@" diye shuru hole formula hishebe chole (CSV injection). Tai agey ' boshai.
    private function safe(?string $v): string
    {
        $v = (string) $v;

        return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
    }

    private function line($out, array $row): void
    {
        fputcsv($out, $row, ',', '"', '');
    }

    private function csv(string $filename, array $header, \Closure $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // Excel e Bangla/UTF-8 thik dekhanor jonno
            $this->line($out, $header);
            $rows($out);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function assets(): StreamedResponse
    {
        $header = [
            'Code', 'Name', 'Category', 'Brand', 'Serial Number', 'Location', 'Status', 'Vendor',
            'Purchase Date', 'Purchase Price', 'Useful Life (years)', 'Salvage Value', 'Book Value',
            'Warranty End', 'Service Interval (days)', 'Last Service', 'Next Service', 'Total Repair Cost',
        ];

        return $this->csv('assets-' . today()->format('Y-m-d') . '.csv', $header, function ($out) {
            Asset::with('vendor')
                ->withSum(['tickets as repair_cost' => fn ($q) => $q->where('status', 'Resolved')], 'cost')
                ->orderBy('code')
                ->chunk(200, function ($chunk) use ($out) {
                    foreach ($chunk as $a) {
                        $this->line($out, [
                            $a->code,
                            $this->safe($a->name),
                            $a->category,
                            $this->safe($a->brand),
                            $this->safe($a->serial_number),
                            $this->safe($a->location),
                            $a->status,
                            $this->safe($a->vendor?->name),
                            $a->purchase_date?->format('Y-m-d'),
                            $a->purchase_price,
                            $a->useful_life_years,
                            $a->salvage_value,
                            $a->bookValue() !== null ? round($a->bookValue(), 2) : '',
                            $a->warranty_end?->format('Y-m-d'),
                            $a->service_interval_days,
                            $a->last_service_date?->format('Y-m-d'),
                            $a->next_service_date?->format('Y-m-d'),
                            (float) $a->repair_cost,
                        ]);
                    }
                });
        });
    }

    // /export/tickets?status=Resolved&from=2026-01-01&to=2026-12-31 (shob optional)
    public function tickets(Request $request): StreamedResponse
    {
        $f = $request->validate([
            'status' => 'nullable|in:Open,In Progress,Resolved',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);

        $header = [
            'Ticket', 'Asset Code', 'Asset', 'Problem', 'Reporter', 'Priority', 'Status', 'Type',
            'Technician', 'Vendor', 'Cost', 'Created', 'SLA Due', 'Resolved', 'SLA Result',
        ];

        return $this->csv('tickets-' . today()->format('Y-m-d') . '.csv', $header, function ($out) use ($f) {
            Ticket::with(['asset', 'technician', 'vendor'])
                ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
                ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
                ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
                ->chunkById(200, function ($chunk) use ($out) {
                    foreach ($chunk as $t) {
                        $this->line($out, [
                            $t->ticket_no,
                            $t->asset?->code,
                            $this->safe($t->asset?->name),
                            $this->safe($t->issue),
                            $this->safe($t->reporter),
                            $t->priority,
                            $t->status,
                            $t->source,
                            $this->safe($t->technician?->name),
                            $this->safe($t->vendor?->name),
                            $t->cost,
                            $t->created_at?->format('Y-m-d H:i'),
                            $t->due_at?->format('Y-m-d H:i'),
                            $t->resolved_at?->format('Y-m-d H:i'),
                            $t->slaState()[0],
                        ]);
                    }
                });
        });
    }
}