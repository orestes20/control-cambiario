<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPresentation extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'presentation_name',
        'unit_weight_grams',
        'unit_volume_ml',
        'stock_quantity'
    ];

    protected $casts = [
        'unit_weight_grams' => 'decimal:2',
        'unit_volume_ml' => 'decimal:2',
        'stock_quantity' => 'integer'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function prices()
    {
        return $this->hasMany(Price::class);
    }

    public function currentPrice()
    {
        return $this->hasOne(Price::class)
                    ->where('effective_date', '<=', now())
                    ->orderBy('effective_date', 'desc')
                    ->latest();
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
