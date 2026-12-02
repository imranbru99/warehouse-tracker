<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WareBin extends Model
{
    protected $table = 'ware_bins';

    protected $fillable = ['bin', 'aisle', 'should_hold', 'checked'];

    protected $casts = ['checked' => 'boolean'];
}
