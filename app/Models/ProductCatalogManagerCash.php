<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCatalogManagerCash extends Model
{
    protected $table = 'b0009_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'paid_amount', 'money_state', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
