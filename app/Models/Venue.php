<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'capacity'
    ];

    public function orders() {
        return $this->hasMany(Order::class);
    }
}
