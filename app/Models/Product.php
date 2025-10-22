<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'base_cost_usd',
        'profit_margin',
        'category_id',
        'supplier_id',
        'min_stock',
        'max_stock',
        'is_active'
    ];

    protected $casts = [
        'base_cost_usd' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function presentations()
    {
        return $this->hasMany(ProductPresentation::class);
    }

    public function currentPrices()
    {
        return $this->hasManyThrough(Price::class, ProductPresentation::class)
                    ->where('effective_date', '<=', now())
                    ->orderBy('effective_date', 'desc');
    }
}
