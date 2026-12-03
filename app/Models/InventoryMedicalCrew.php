<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMedicalCrew extends Model
{
    protected $table = 'b0304_crew';

    protected $fillable = ['phone_no', 'hired_on', 'active_crew', 'skill_name', 'overtime_ok', 'shift_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
