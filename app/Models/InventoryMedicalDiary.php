<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMedicalDiary extends Model
{
    protected $table = 'b0304_diary';

    protected $fillable = ['location_name', 'witness_name', 'minutes_spent', 'cost_impact', 'next_step', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
