<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Technician extends Model
{
    protected $fillable = ['name', 'phone', 'email','password'];

    protected $hidden = ['password'];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'technician_id');
    }
}