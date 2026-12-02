<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCatalogManagerDiary extends Model
{
    protected $table = 'b0009_diary';

    protected $fillable = ['entry_title', 'happened_on', 'closed_flag', 'entry_body', 'severity', 'witness_name'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean'];
}
