<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vclass extends Model
{
    protected $fillable = [
    "name",
    "description"
    ];
    /**
     * Get all of the cars for the Vclass
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class, 'vclass_id', 'id');
    }
    /** @use HasFactory<\Database\Factories\VclassFactory> */
    use HasFactory;
}
