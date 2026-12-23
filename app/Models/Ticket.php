<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Ticket extends Model
{
    public const PRIORITIES = ['Low', 'Medium', 'High', 'Critical'];

// ticket system make korar time a use hoi
    protected $fillable = [
        'ticket_no', 'asset_id', 'issue', 'reporter', 'priority', 'status', 'source',
        'technician_id', 'technician_note', 'cost', 'resolved_at',
        'photo', 'before_photo', 'after_photo', 'vendor_id', 'due_at',
    ];

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
            'resolved_at' => 'datetime',
            'due_at' => 'datetime',
        ];
    }

    //ai porjonto ticket system.


    //recent ticket section;................
    public function asset(): BelongsTo 
    {
        return $this->belongsTo(Asset::class);
    }


//service history and warrenty asset;...........
public function technician(): BelongsTo // BelongsTo means ticket er ekjon technician assign kora ache.
    {
        return $this->belongsTo(Technician::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function checklist(): HasMany
    {
        return $this->hasMany(TicketChecklistItem::class)->orderBy('id');
    }


        // Urgent age: Open > In Progress > Resolved, tar moddhe Critical > High > Medium > Low,
    // tar moddhe SLA due date jar age shesh hobe se age
    public function scopeWorkOrder($query)
    {
        return $query
            ->orderByRaw("CASE status WHEN 'Open' THEN 0 WHEN 'In Progress' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE priority WHEN 'Critical' THEN 0 WHEN 'High' THEN 1 WHEN 'Medium' THEN 2 ELSE 3 END")
            ->orderByRaw('due_at IS NULL')
            ->orderBy('due_at')
            ->orderByDesc('id');
    }


    // ---------- Creation ----------
    public static function slaHours(string $priority): int
    {
        return (int) config('assetcare.sla_hours.' . $priority, 24);
    }


//Maintenance Schedule + Auto Ticket
// ticket make kore, T-101,T102...number boshai
    public static function createNumbered(array $attributes): self
{
    return DB::transaction(function () use ($attributes) {
        //  Fix: Create korar somoy ekta temporary ticket_no diye dicchi
        $attributes['ticket_no'] = 'TMP-' . uniqid(); 
        $attributes['due_at'] ??= now()->addHours(static::slaHours($attributes['priority'] ?? 'Medium'));
        
        $ticket = static::create($attributes);
        
        // Tarpor original format e update korchi
        $ticket->update(['ticket_no' => 'T-' . (100 + $ticket->id)]);

        if (($attributes['source'] ?? null) === 'Maintenance') {
            $ticket->seedChecklist();
        }

        return $ticket;
    });
}

    // ---------- Checklist ----------
    public function seedChecklist(): void
    {
        $labels = ChecklistTemplate::where('category', $this->asset?->category)
            ->orderBy('sort_order')->pluck('label');

        foreach ($labels as $label) {
            $this->checklist()->create(['label' => $label]);
        }
    }

    public function applyChecklist(array $doneIds): void
    {
        $this->checklist()->update(['is_done' => false]);

        if ($doneIds) {
            $this->checklist()->whereIn('id', $doneIds)->update(['is_done' => true]);
        }

        $this->unsetRelation('checklist');
    }

    public function checklistComplete(): bool
    {
        return ! $this->checklist()->where('is_done', false)->exists();
    }

    // ---------- SLA ----------
    /** @return array{0:string,1:string} */
    public function slaState(): array
    {
        if (! $this->due_at) {
            return ['—', 'bg-gray'];
        }

        if ($this->status === 'Resolved') {
            $met = ($this->resolved_at ?? $this->updated_at)->lte($this->due_at);

            return [$met ? 'SLA met' : 'SLA breached', $met ? 'bg-green' : 'bg-red'];
        }

        $mins = (int) now()->diffInMinutes($this->due_at, false);
        $abs = abs($mins);
        $text = intdiv($abs, 60) . 'h ' . ($abs % 60) . 'm';

        if ($mins < 0) {
            return ['Breached ' . $text . ' ago', 'bg-red'];
        }

        return [$text . ' left', $mins <= 120 ? 'bg-yellow' : 'bg-green'];
    }

    public function downtimeHours(): float
    {
        $end = $this->resolved_at ?? now();

        return round(abs((float) $this->created_at->diffInMinutes($end)) / 60, 1);
    }

    // ---------- Update workflow (admin + technician duijon e use kore) ----------
    public function completeUpdate(array $data): void
    {
        $wasResolved = $this->status === 'Resolved';

        $this->fill($data);

        if ($this->isDirty('priority')) {
            $this->due_at = $this->created_at->copy()->addHours(static::slaHours($this->priority));
        }

        $becameResolved = $this->status === 'Resolved' && ! $wasResolved;
        $this->resolved_at = $this->status === 'Resolved' ? ($this->resolved_at ?? now()) : null;
        $this->save();

        if ($becameResolved && $this->source === 'Maintenance' && $this->asset) {
            $this->asset->completeService();
        }

        $this->syncAssetStatus();
    }

    // In Progress hole asset = "Under Maintenance", kichu na thakle abar "In Use"
    public function syncAssetStatus(): void
    {
        $asset = $this->asset;

        if (! $asset || ! in_array($asset->status, ['In Use', 'Under Maintenance'], true)) {
            return;
        }

        $target = $asset->tickets()->where('status', 'In Progress')->exists() ? 'Under Maintenance' : 'In Use';
        $asset->changeStatus($target, 'Auto: ticket ' . $this->ticket_no, 'System');
    }
}