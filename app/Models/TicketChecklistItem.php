<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketChecklistItem extends Model
{
    protected $fillable = ['ticket_id', 'label', 'is_done'];

    protected function casts(): array
    {
        return ['is_done' => 'boolean'];
    }
}