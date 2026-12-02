<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCatalogManagerRecord extends Model
{
    protected $table = 'b0009_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'opened_on', 'condition_note'];

    protected $casts = ['opened_on' => 'date'];
}
