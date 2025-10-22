<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_amount_bs',
        'items_count',
        'user_id',
        'sale_date',
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'total_amount_bs' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleTransactionItem::class);
    }
}
