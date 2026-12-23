<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    // % _ \ muche felo, jate LIKE wildcard hishebe kaj na kore
    private function clean(?string $q): string
    {
        return mb_substr(trim((string) preg_replace('/[%_\\\\]/', '', (string) $q)), 0, 60);
    }

    private function assets(string $q)
    {
        $like = '%' . $q . '%';

        return Asset::query()
            ->where(function ($w) use ($like) {
                $w->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('brand', 'like', $like)
                    ->orWhere('serial_number', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('status', 'like', $like);
            })
            // code mile gele sobar age
            ->orderByRaw('CASE WHEN code = ? THEN 0 WHEN code LIKE ? THEN 1 WHEN name LIKE ? THEN 2 ELSE 3 END', [$q, $q . '%', $q . '%'])
            ->orderBy('code');
    }

    private function tickets(string $q)
    {
        $like = '%' . $q . '%';

        return Ticket::with('asset')
            ->where(function ($w) use ($like) {
                $w->where('ticket_no', 'like', $like)
                    ->orWhere('issue', 'like', $like)
                    ->orWhere('reporter', 'like', $like)
                    ->orWhereHas('asset', function ($a) use ($like) {
                        $a->where('name', 'like', $like)->orWhere('code', 'like', $like);
                    });
            })
            ->latest();
    }

    // Full result page
    public function index(Request $request)
    {
        $q = $this->clean($request->query('q'));

        $assets = collect();
        $tickets = collect();

        if (mb_strlen($q) >= 1) {
            $assets = $this->assets($q)
                ->withCount(['tickets as open_tickets' => fn ($t) => $t->where('status', '!=', 'Resolved')])
                ->limit(50)->get();

            $tickets = $this->tickets($q)->limit(30)->get();
        }

        return view('search', ['q' => $q, 'assets' => $assets, 'tickets' => $tickets]);
    }

    // Navbar live dropdown (JSON)
    public function suggest(Request $request)
    {
        $q = $this->clean($request->query('q'));

        if (mb_strlen($q) < 2) {
            return response()->json(['assets' => [], 'tickets' => []]);
        }

        $assets = $this->assets($q)->limit(6)->get()->map(fn ($a) => [
            'code' => $a->code,
            'name' => $a->name,
            'location' => $a->location,
            'status' => $a->status,
            'url' => route('assets.details', $a->code),
        ])->values();

        $tickets = $this->tickets($q)->limit(4)->get()->map(fn ($t) => [
            'ticket_no' => $t->ticket_no,
            'asset' => $t->asset?->name ?? '—',
            'issue' => Str::limit($t->issue, 60),
            'url' => route('tickets.show', $t->id),
        ])->values();

        return response()->json(['assets' => $assets, 'tickets' => $tickets]);
    }
}