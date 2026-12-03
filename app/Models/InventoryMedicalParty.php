<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMedicalParty extends Model
{
    protected $table = 'b0304_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'due_on', 'window_end'];

    protected $casts = ['balance_due' => 'decimal:2', 'due_on' => 'date', 'window_end' => 'datetime'];
}
