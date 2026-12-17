<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    public const STATUSES = ['Purchased', 'Received', 'In Use', 'Under Maintenance', 'Retired', 'Disposed'];
    public const INACTIVE = ['Retired', 'Disposed'];

    protected $fillable = [
        'code', 'name', 'category', 'warranty_end', 'warranty_notified_at',
        'service_interval_days', 'last_service_date', 'next_service_date',
        'brand', 'serial_number', 'location', 'purchase_date', 'purchase_price',
        'status', 'vendor_id', 'useful_life_years', 'salvage_value',
    ];

//when warranty alert is needed, this function is added, qr code section;.......
    protected function casts(): array
    {
        return [
            'warranty_end' => 'date',
            'warranty_notified_at' => 'date',
            'last_service_date' => 'date',
            'next_service_date' => 'date',
            'purchase_date' => 'date',
            'purchase_price' => 'decimal:2',
            'salvage_value' => 'decimal:2',
            'service_interval_days' => 'integer',
            'useful_life_years' => 'integer',
        ];
    }


//  qr issue report korar time a aita kora hoise, warrenty asset ba service history section;...... 
    public function tickets(): HasMany // hasMany means asset er onek gulo ticket thakte pare.
    {
        return $this->hasMany(Ticket::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(AssetStatusLog::class);
    }


    
    public function daysLeft(): ?int
    {
        if (! $this->warranty_end) {
            return null;
        }

        return (int) round(today()->diffInDays($this->warranty_end->copy()->startOfDay(), false));
    }



    //history er jonno serviceDaysLeft(), daysLeft():-"8 din pore" ba "Expired" hishab kore dekhano hoy.

    
    // porer service koto din baki 
    //Upcoming Maintenance, Warranty Expiring (30 Days) section;.....
    public function serviceDaysLeft(): ?int
    {
        if (! $this->next_service_date) {
            return null;
        }

        return (int) round(today()->diffInDays($this->next_service_date->copy()->startOfDay(), false));
    }



// service sehsh hole,porer due date nije update hoi
    public function completeService(): void
    {
        $this->last_service_date = today();
        $this->next_service_date = $this->service_interval_days
            ? today()->addDays($this->service_interval_days)
            : null;
        $this->save();
    }

    // ---------- Lifecycle ----------
    public function isActive(): bool
    {
        return ! in_array($this->status, self::INACTIVE, true);
    }

    public function statusClass(): string
    {
        return [
            'Purchased' => 'bg-blue', 'Received' => 'bg-blue', 'In Use' => 'bg-green',
            'Under Maintenance' => 'bg-yellow', 'Retired' => 'bg-red', 'Disposed' => 'bg-gray',
        ][$this->status] ?? 'bg-gray';
    }

    public function changeStatus(string $to, ?string $note = null, ?string $by = null): void
    {
        if ($to === $this->status) {
            return;
        }

        $from = $this->status;
        $this->status = $to;
        $this->save();

        $this->statusLogs()->create([
            'from_status' => $from, 'to_status' => $to, 'note' => $note, 'changed_by' => $by,
        ]);
    }

    // ---------- Depreciation (straight-line) ----------
    public function ageInYears(): ?float
    {
        if (! $this->purchase_date) {
            return null;
        }

        return round(max(0, (float) $this->purchase_date->diffInYears(today())), 2);
    }

    public function annualDepreciation(): ?float
    {
        if (! $this->purchase_price || ! $this->useful_life_years) {
            return null;
        }

        return max(0, ((float) $this->purchase_price - (float) $this->salvage_value) / $this->useful_life_years);
    }

    public function bookValue(): ?float
    {
        $annual = $this->annualDepreciation();
        $age = $this->ageInYears();

        if ($annual === null || $age === null) {
            return null;
        }

        return max((float) $this->salvage_value, (float) $this->purchase_price - $annual * $age);
    }

    public function lifeLeftYears(): ?float
    {
        $age = $this->ageInYears();

        if (! $this->useful_life_years || $age === null) {
            return null;
        }

        return round($this->useful_life_years - $age, 1);
    }

    public function repairCost(): float
    {
        return (float) ($this->repair_cost
            ?? $this->tickets()->where('status', 'Resolved')->sum('cost'));
    }

    /** @return array{0:string,1:string}|null */
    public function replacementAdvice(): ?array
    {
        if (! $this->isActive()) {
            return null;
        }

        $price = (float) $this->purchase_price;
        $left = $this->lifeLeftYears();

        if ($price > 0 && $this->repairCost() >= 0.5 * $price) {
            return ['Replace – repair cost too high', 'bg-red'];
        }
        if ($left !== null && $left <= 0) {
            return ['Replace – useful life over', 'bg-red'];
        }
        if ($left !== null && $left <= 1) {
            return ['Plan replacement', 'bg-yellow'];
        }
        if ($left !== null) {
            return ['Healthy', 'bg-green'];
        }

        return null;
    }
}