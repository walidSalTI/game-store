<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['name', 'discount_percentage', 'price' ,'valid_until'];
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('is_used')
            ->withTimestamps();
    }
}
