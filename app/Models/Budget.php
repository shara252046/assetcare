<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['year', 'monthly_amount'];

    protected function casts(): array
    {
        return ['monthly_amount' => 'decimal:2'];
    }
}