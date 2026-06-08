<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_type', 'status', 'type', 'name', 'phone', 'email',
        'car_type_model', 'brand', 'model', 'year', 'condition',
        'target_price', 'budget', 'edition_trim', 'mileage',
        'asking_price', 'amount', 'message', 'photos'
    ];

    protected $casts = [
        'target_price' => 'decimal:2',
        'asking_price' => 'decimal:2',
        'budget' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function notes()
    {
        return $this->hasMany(LeadNote::class)->latest();
    }
}
