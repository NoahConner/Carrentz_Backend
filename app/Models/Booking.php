<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

     protected $fillable = [
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'pickup_return_location',
        'first_name',
        'last_name',
        'email',
        'age',
        'mobile_number',
        'license',
        'choose_pay',
        'inventory_id',
        'user_id',
        'stripe_session_id',
        'amount',
    ];

            public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inventory()
{
    return $this->belongsTo(InventoryManagement::class, 'inventory_id');
}
}
