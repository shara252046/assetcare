<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        return view('tech-ticket', ['tech' => $tech, 'ticket' => $ticket->load(['asset', 'checklist'])]);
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
            'before_photo' => 'nullable|image|max:4096',
            'after_photo' => 'nullable|image|max:4096',
            'checklist' => 'sometimes|array',
            'checklist.*' => 'integer',
        ], [
            'technician_note.required_if' => 'কাজ শেষ (Resolved) করতে কাজের Note লিখুন।',
        ]);

        if ($request->boolean('checklist_submitted')) {
            $ticket->applyChecklist($data['checklist'] ?? []);
        }

        if ($data['status'] === 'Resolved' && ! $ticket->checklistComplete()) {
            return back()->withErrors(['status' => 'Resolved করার আগে সব Checklist item complete করুন।'])->withInput();
        }

        unset($data['checklist']);

        foreach (['before_photo', 'after_photo'] as $field) {
            if ($request->hasFile($field)) {
                if ($ticket->{$field}) {
                    Storage::disk('public')->delete($ticket->{$field});
                }
                $data[$field] = $request->file($field)->store('tickets', 'public');
            } else {
                unset($data[$field]);
            }
        }

        $ticket->completeUpdate($data);

        // Maintenance Ticket শেষ হলে Asset-এর পরের Due Date নিজে আপডেট হয়
        // NOTE: ei logic ekhon Ticket::completeUpdate() er bhitore already hoye jay,
        // tai ekhane abar call korle completeService() duibar cholbe. Tai comment kore deya holo.
        // if ($becameResolved
        //     && $ticket->source === 'Maintenance'
        //     && $ticket->asset
        //     && method_exists($ticket->asset, 'completeService')) {
        //     $ticket->asset->completeService();
        // }

        return back()->with('ok', 'Ticket আপডেট হয়েছে।');
    }
}