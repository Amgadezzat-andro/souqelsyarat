<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id','path','original_path','reoptimized_at','is_primary','sort_order'
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
