<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produce extends Model
{
    protected $fillable = [
        'name',
        'crop',
        'quantity',
        'variety',
        'unit',
        'price_per_unit',
       
    ];
}
