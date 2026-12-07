<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TechPortalController extends Controller
{
    // Session থেকে Login করা Technician; না থাকলে (বা Admin মুছে ফেললে) null
    private function tech(Request $request): ?Technician
    {
        $id = $request->session()->get('technician_id');

        return $id ? Technician::find($id) : null;
    }

    // নিজের Ticket-এর তালিকা
    public function index(Request $request)
    {
        $tech = $this->tech($request);
        if (! $tech) {
            return redirect()->route('tech.login');
        }

        $tickets = Ticket::with('asset')
            ->where('technician_id', $tech->id)
            ->orderByRaw("CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END")
            ->latest()
            ->get();

        return view('tech-tickets', ['tech' => $tech, 'tickets' => $tickets]);
    }

    // একটি Ticket-এর পেজ (শুধু নিজের Ticket)
    public function show(Request $request, Ticket $ticket)
    {
        $tech = $this->tech($request);
        if (! $tech) {
            return redirect()->route('tech.login');
        }

        abort_unless((int) $ticket->technician_id === (int) $tech->id, 403, 'এই Ticket আপনার নয়।');

        return view('tech-ticket', ['tech' => $tech, 'ticket' => $ticket->load('asset')]);
    }

    // Status, Note ও Cost আপডেট
    public function update(Request $request, Ticket $ticket)
    {
        $tech = $this->tech($request);
        if (! $tech) {
            return redirect()->route('tech.login');
        }

        abort_unless((int) $ticket->technician_id === (int) $tech->id, 403, 'এই Ticket আপনার নয়।');

        $data = $request->validate([
            'status' => 'required|in:Open,In Progress,Resolved',
            'technician_note' => 'nullable|required_if:status,Resolved|string|max:1000',
            'cost' => 'nullable|numeric|min:0|max:99999999',
        ], [
            'technician_note.required_if' => 'কাজ শেষ (Resolved) করতে কাজের Note লিখুন।',
        ]);

        $wasResolved = $ticket->status === 'Resolved';

        $ticket->forceFill($data);
        $becameResolved = $ticket->status === 'Resolved' && ! $wasResolved;

        // Resolved হলে সময় বসে; আবার খুললে সময় মুছে যায়
        $ticket->resolved_at = $ticket->status === 'Resolved' ? ($ticket->resolved_at ?? now()) : null;
        $ticket->save();

        // Maintenance Ticket শেষ হলে Asset-এর পরের Due Date নিজে আপডেট হয়
        if ($becameResolved
            && $ticket->source === 'Maintenance'
            && $ticket->asset
            && method_exists($ticket->asset, 'completeService')) {
            $ticket->asset->completeService();
        }

        return back()->with('ok', 'Ticket আপডেট হয়েছে।');
    }
}