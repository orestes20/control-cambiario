<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_presentation_id',
        'sale_price_bs',
        'exchange_rate_id',
        'effective_date'
    ];

    protected $casts = [
        'effective_date' => 'datetime',
        'sale_price_bs' => 'decimal:2'
    ];

    public function productPresentation()
    {
        return $this->belongsTo(ProductPresentation::class);
    }

    public function exchangeRate()
    {
        return $this->belongsTo(ExchangeRate::class);
    }
}
