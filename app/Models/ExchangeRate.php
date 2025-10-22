<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'rate_bs',
        'source',
        'effective_date'
    ];

    protected $casts = [
        'effective_date' => 'datetime',
        'rate_bs' => 'decimal:2'
    ];

    public function prices()
    {
        return $this->hasMany(Price::class);
    }
}
