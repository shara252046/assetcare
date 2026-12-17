<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Technician;
use App\Models\Vendor;
use Illuminate\Http\Request;

class TicketController extends Controller
{


//ticket system er jonno aigula function use kore hoyeche.
    public function show(Ticket $ticket)
{
    // Manual load , recent ticket(action details)section;........
    $ticket->load(['asset', 'technician', 'vendor', 'checklist']);

    return view('ticket', [
        'ticket' => $ticket,
        'technicians' => Technician::orderBy('name')->get(),
        'vendors' => Vendor::orderBy('name')->get(),
    ]);
}


// recent ticket from asset and ticket section;..........
    public function update(Request $request, Ticket $ticket)
    {

        $data = $request->validate([
            'status' => 'required|in:Open,In Progress,Resolved',
            'priority' => 'sometimes|in:' . implode(',', Ticket::PRIORITIES),
            'technician_id' => 'sometimes|nullable|exists:technicians,id',
            'vendor_id' => 'sometimes|nullable|exists:vendors,id',
            'technician_note' => 'sometimes|nullable|string|max:1000',
            'cost' => 'sometimes|nullable|numeric|min:0|max:99999999',
            'checklist' => 'sometimes|array',
            'checklist.*' => 'integer',
        ]);

        if ($request->boolean('checklist_submitted')) {
            $ticket->applyChecklist($data['checklist'] ?? []);
        }

        if ($data['status'] === 'Resolved' && ! $ticket->checklistComplete()) {
            return back()->withErrors(['status' => 'Complete every checklist item before resolving this ticket.']);
        }

        unset($data['checklist']);
        $ticket->completeUpdate($data);
        // ai porjonto ticket system er kaj
        

        // Maintenance Ticket shesh hole Asset-er porer Due Date nije update hoi
        // NOTE: ei logic ekhon Ticket::completeUpdate() er bhitore already hoye jay,
        // tai ekhane abar call korle completeService() duibar cholbe. Tai comment kore deya holo.
        // if ($ticket->source === 'Maintenance' && $ticket->asset) {
        //     $ticket->asset->completeService();
        // }

        return back()->with('ok', 'Ticket updated');
    }
}