<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use App\Services\BudgetService;
use App\Services\InsightService;

class DashboardController extends Controller
{
    public function index(InsightService $insights, BudgetService $budget)
    {
        $today = today()->toDateString();
        $in30 = today()->addDays(30)->toDateString();

        // 30 day er moddhe Warranty shesh hobe amon Asset-er Query 
        $expiring = fn () => Asset::whereDate('warranty_end', '>=', $today)
            ->whereDate('warranty_end', '<=', $in30);

        // 4 Summary Card number count (data fatching (Asset::count() ba Ticket::count() from model))
        $stats = [
            'total' => Asset::count(),
            'open' => Ticket::where('status', '!=', 'Resolved')->count(),
            'overdue' => Asset::whereNotNull('next_service_date')
                ->whereDate('next_service_date', '<', $today)->count(),
            'warranty' => $expiring()->count(),
        ];


        return view('dashboard', [
            'stats' => $stats,


            // Upcoming Maintenance
            'upcoming' => Asset::whereNotNull('next_service_date')
                ->orderBy('next_service_date')->limit(5)->get(),
            // Warranty Expiring (30 Days)
            'expiring' => $expiring()->orderBy('warranty_end')->limit(5)->get(),


            //recent ticket
            'recent' => Ticket::with('asset')->latest()->limit(5)->get(),

            //data processing(asset overview, ticket status)
            'byCategory' => Asset::selectRaw('category, count(*) as n')
                ->groupBy('category')->orderBy('category')->pluck('n', 'category'),
            'ticketCounts' => Ticket::selectRaw('status, count(*) as n')
                ->groupBy('status')->pluck('n', 'status'),

            'insights' => $insights->generate(),
            'budget' => $budget->summary(),
        ]);
    }
}