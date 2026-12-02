<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCatalogManagerCrew extends Model
{
    protected $table = 'b0009_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'hired_on', 'station_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
