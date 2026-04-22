<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;
    public function appliedCoupon() {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }
}
