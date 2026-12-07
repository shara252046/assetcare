<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    protected $fillable = ['code', 'name', 'category', 'warranty_end', 'warranty_notified_at',
        'service_interval_days', 'last_service_date', 'next_service_date'];

//when warranty alert is needed, this function is added, qr code section;.......
    protected function casts(): array
    {
        return [
            'warranty_end' => 'date',
            'warranty_notified_at' => 'date',
            'last_service_date' => 'date',
            'next_service_date' => 'date',
            'service_interval_days' => 'integer',
        ];
    }


//  qr issue report korar time a aita kora hoise, warrenty asset ba service history section;...... 
    public function tickets(): HasMany // hasMany means asset er onek gulo ticket thakte pare.
    {
        return $this->hasMany(Ticket::class);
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
}