<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMedicalCash extends Model
{
    protected $table = 'b0304_cash';

    protected $fillable = ['currency_code', 'late_fee', 'issued_on', 'due_on', 'method_name', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'due_on' => 'date', 'receipt_sent' => 'boolean'];
}
