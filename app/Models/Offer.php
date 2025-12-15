<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'discount_percentage',
    ];

    /**
     * Get the products that have this offer.
     *
     * Relación 1:N
     * Una oferta puede aplicarse a múltiples productos.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
