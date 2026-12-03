<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    protected $fillable = [
        'name',
        'variety',
        'unit',
        'phone',
        'location',
        'quantity',
        'role_id',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
