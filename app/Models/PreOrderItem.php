<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'pre_order_id',
        'item_id',
        'quantity',
        'unit',
        'merek',
        'supplier_id',
        'penerima',
        'price',
        'total_price',
        'item_name',
    ];

    // Relasi ke PreOrder header
    public function preOrder()
    {
        return $this->belongsTo(PreOrder::class, 'pre_order_id');
    }

    // Relasi ke Item (Bahan Baku)
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function listBelanja()
    {
        return $this->hasMany(ListBelanja::class, 'pre_order_id', 'pre_order_id');
    }
}