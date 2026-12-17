<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    public const TRADES = ['AC', 'Electrical', 'Plumbing', 'IT / Computer', 'Printer', 'Vehicle', 'Other'];

    protected $fillable = ['name', 'company', 'trade', 'phone', 'email', 'address', 'agreement_note', 'agreement_end'];

    protected function casts(): array
    {
        return ['agreement_end' => 'date'];
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /** @return array{0:string,1:string} */
    public function agreementState(): array
    {
        if (! $this->agreement_end) {
            return ['No agreement', 'bg-gray'];
        }

        $days = (int) round(today()->diffInDays($this->agreement_end->copy()->startOfDay(), false));

        if ($days < 0) {
            return ['Expired', 'bg-red'];
        }

        return $days <= 30 ? ["Ends in {$days}d", 'bg-yellow'] : ['Active', 'bg-green'];
    }
}