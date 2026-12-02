<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCatalogManagerSupply extends Model
{
    protected $table = 'b0009_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'contract_until', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
