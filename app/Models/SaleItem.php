<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_presentation_id',
        'quantity',
        'unit_price_bs',
        'subtotal_bs',
    ];

    protected $casts = [
        'unit_price_bs' => 'decimal:2',
        'subtotal_bs' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(SaleTransaction::class, 'sale_id');
    }

    public function productPresentation()
    {
        return $this->belongsTo(ProductPresentation::class);
    }
}
