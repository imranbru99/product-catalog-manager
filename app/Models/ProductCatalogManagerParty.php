<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCatalogManagerParty extends Model
{
    protected $table = 'b0009_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'credit_ok', 'owner_name'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'credit_ok' => 'boolean'];
}
