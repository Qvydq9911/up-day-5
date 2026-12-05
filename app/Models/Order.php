<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
      'user_id',
      'venue_id',
      'start_date',
      'payment_method',
      'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function venue() {
        return $this->belongsTo(Venue::class);
    }
    public function reviews() {
        return $this->hasMany(Review::class);
    }
}
