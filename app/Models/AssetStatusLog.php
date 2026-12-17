<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetStatusLog extends Model
{
    protected $fillable = ['asset_id', 'from_status', 'to_status', 'note', 'changed_by'];
}