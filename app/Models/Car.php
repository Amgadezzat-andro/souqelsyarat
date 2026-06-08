<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_model_id', 'trim', 'year', 'mileage', 'fuel_type',
        'transmission', 'color', 'price', 'condition', 'status'
    ];

    public function carModel()
    {
        return $this->belongsTo(CarModel::class);
    }

    public function images()
    {
        return $this->hasMany(CarImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    public function getMainImageAttribute(): ?string
    {
        $primary = $this->primaryImage()->first();
        if ($primary) return $primary->path;
        $first = $this->images()->first();
        return $first?->path;
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        $primary = $this->primaryImage()->first();
        if ($primary) return asset('storage/' . $primary->path);
        $first = $this->images()->first();
        return $first ? asset('storage/' . $first->path) : null;
    }

    public function getImageAltTextAttribute(): string
    {
        $brand = $this->carModel->brand->name;
        $model = $this->carModel->name;
        $year = $this->year;
        $condition = $this->condition;
        
        return "{$brand} {$model} {$year} - {$condition} condition car for sale in Egypt";
    }

    public function getImageTitleAttribute(): string
    {
        $brand = $this->carModel->brand->name;
        $model = $this->carModel->name;
        $year = $this->year;
        $price = number_format($this->price);
        
        return "{$brand} {$model} {$year} - {$price} EGP";
    }
}
