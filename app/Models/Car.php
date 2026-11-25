<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        "make",
        "model",
        "year",
        "color",
        "image",
        "license_plate",
        "price_per_day",
        "vclass_id"
    ];
    public function Vclass(): BelongsTo
    {
        return $this->belongsTo(Vclass::class, 'vclass_id', 'id');
    }

    public function Rental(): HasMany
    {
        return $this->hasMany(Rental::class, 'car_id', 'id');
    }

    /** @use HasFactory<\Database\Factories\CarFactory> */
    use HasFactory;
}
