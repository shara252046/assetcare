<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TechnicianController extends Controller
{
    // Search text porishkar kora (% _ \ bad)
    private function clean(Request $request): string
    {
        return mb_substr(trim((string) preg_replace('/[%_\\\\]/', '', (string) $request->query('q'))), 0, 60);
    }

    // Ticket query te search condition boshay: ticket no, problem, ba asset er details
    private function ticketSearch($query, string $like): void
    {
        $query->where(function ($x) use ($like) {
            $x->where('ticket_no', 'like', $like)
                ->orWhere('issue', 'like', $like)
                ->orWhereHas('asset', function ($a) use ($like) {
                    $a->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('location', 'like', $like)
                        ->orWhere('brand', 'like', $like)
                        ->orWhere('serial_number', 'like', $like);
                });
        });
    }

    public function index(Request $request)
    {
        $q = $this->clean($request);
        $like = '%' . $q . '%';

        $query = Technician::withCount([
            'tickets as open_count' => fn ($t) => $t->where('status', '!=', 'Resolved'),
            'tickets as total_count',
        ])->orderBy('name');

        if ($q !== '') {
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhereHas('tickets', fn ($t) => $this->ticketSearch($t, $like));
            });
        }

        $technicians = $query->get();

        // Search korle: kon technician er kon ticket match korse
        $matches = collect();
        if ($q !== '' && $technicians->isNotEmpty()) {
            $mq = Ticket::with('asset')->whereIn('technician_id', $technicians->pluck('id'));
            $this->ticketSearch($mq, $like);
                        $matches = $mq->workOrder()->limit(200)->get()->groupBy('technician_id');
        }

        return view('technicians', [
            'technicians' => $technicians,
            'q' => $q,
            'matches' => $matches,
        ]);
    }

    public function show(Request $request, Technician $technician)
    {
        $q = $this->clean($request);
        $status = $request->query('status');
        $status = in_array($status, ['Open', 'In Progress', 'Resolved'], true) ? $status : null;

        $query = $technician->tickets()->with('asset');
        if ($q !== '') {
            $this->ticketSearch($query, '%' . $q . '%');
        }
        if ($status) {
            $query->where('status', $status);
        }
                $tickets = $query->workOrder()->get();

        // Upore'r stat gulo filter er upor depend kore na
        $counts = $technician->tickets()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        $resolved = $technician->tickets()->where('status', 'Resolved')->get();
        $totalCost = (float) $resolved->sum(fn ($t) => (float) $t->cost);

        $withTime = $resolved->filter(fn ($t) => $t->resolved_at);
        $avgHours = $withTime->isEmpty()
            ? null
            : round($withTime->avg(fn ($t) => abs((float) $t->created_at->diffInMinutes($t->resolved_at))) / 60, 1);

        $withSla = $resolved->filter(fn ($t) => $t->due_at && $t->resolved_at);
        $slaPct = $withSla->isEmpty()
            ? null
            : (int) round($withSla->filter(fn ($t) => $t->resolved_at->lte($t->due_at))->count() / $withSla->count() * 100);

        // Kon kon asset e kaj korse
        $assets = $tickets->filter(fn ($t) => $t->asset)
            ->groupBy('asset_id')
            ->map(fn ($g) => [
                'asset' => $g->first()->asset,
                'total' => $g->count(),
                'open' => $g->where('status', '!=', 'Resolved')->count(),
                'cost' => $g->sum(fn ($t) => (float) $t->cost),
                'last' => $g->max('created_at'),
            ])
            ->sortByDesc('total')
            ->values();

        return view('technician-show', [
            'tech' => $technician,
            'tickets' => $tickets,
            'assets' => $assets,
            'counts' => $counts,
            'totalCost' => $totalCost,
            'avgHours' => $avgHours,
            'slaPct' => $slaPct,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100|unique:technicians,email|required_with:password',
            'password' => 'nullable|string|min:6|max:100',
        ]);

        $data['password'] = ! empty($data['password']) ? Hash::make($data['password']) : null;

        Technician::create($data);

        return back()->with('ok', 'Technician has been added');
    }

    public function credentials(Request $request, Technician $technician)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:100', Rule::unique('technicians', 'email')->ignore($technician->id)],
            'password' => 'required|string|min:6|max:100',
        ]);

        $technician->update([
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('ok', $technician->name . ' - Login information has been updated');
    }

    public function destroy(Technician $technician)
    {
        Ticket::where('technician_id', $technician->id)->update(['technician_id' => null]);
        $technician->delete();

        return redirect()->route('technicians.index')->with('ok', 'Technician has been deleted');
    }
}