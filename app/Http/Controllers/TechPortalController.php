<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TechPortalController extends Controller
{
    private function tech(Request $request): ?Technician
    {
        $id = $request->session()->get('technician_id');

        return $id ? Technician::find($id) : null;
    }

    public function index(Request $request)
    {
        $tech = $this->tech($request);
        if (! $tech) {
            return redirect()->route('tech.login');
        }

        $q = mb_substr(trim((string) preg_replace('/[%_\\\\]/', '', (string) $request->query('q'))), 0, 60);
        $status = $request->query('status');
        $status = in_array($status, ['Open', 'In Progress', 'Resolved'], true) ? $status : null;

        // Shudhu nijer ticket
        $query = Ticket::with('asset')->where('technician_id', $tech->id);

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($w) use ($like) {
                $w->where('ticket_no', 'like', $like)
                    ->orWhere('issue', 'like', $like)
                    ->orWhereHas('asset', function ($a) use ($like) {
                        $a->where('name', 'like', $like)
                            ->orWhere('code', 'like', $like)
                            ->orWhere('location', 'like', $like)
                            ->orWhere('brand', 'like', $like)
                            ->orWhere('serial_number', 'like', $like);
                    });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

                $tickets = $query->workOrder()->get();

        // Stat card gulo filter er upor depend kore na
        $counts = Ticket::where('technician_id', $tech->id)
            ->selectRaw('status, count(*) as n')
            ->groupBy('status')
            ->pluck('n', 'status');

        return view('tech-tickets', [
            'tech' => $tech,
            'tickets' => $tickets,
            'counts' => $counts,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function show(Request $request, Ticket $ticket)
    {
        $tech = $this->tech($request);
        if (! $tech) {
            return redirect()->route('tech.login');
        }

        abort_unless((int) $ticket->technician_id === (int) $tech->id, 403, 'এই Ticket আপনার নয়।');

        return view('tech-ticket', ['tech' => $tech, 'ticket' => $ticket->load(['asset', 'checklist'])]);
    }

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

        return back()->with('ok', 'Ticket আপডেট হয়েছে।');
    }
}