<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryManagement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_image',
        'reg_id',
        'reference',
        'inventory_type',
        'status',
        'state',
        'manufacturer',
        'model',
        'year',
        'color',
        'series',
        'vin',
        'engine_no',
        'drive_type',
        'body_type',
        'tracker_fitted',
        'more_info',
        'state',
        'images',
        'features',
        'latitude',
        'longitude',
        'place_name',
        'name',
        'price'
    ];


    public function scopeWhereLocationLike($query, string $location)
    {
        $location = trim($location);
        return $query->where('place_name', 'LIKE', "%{$location}%");
    }

        public function user()
    {
        return $this->belongsTo(User::class);
    }

    

    
}
