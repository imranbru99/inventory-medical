<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMedicalRecord extends Model
{
    protected $table = 'b0304_record';

    protected $fillable = ['sku_code', 'bin_code', 'on_hand', 'location_name', 'balance_due', 'condition_note'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
