<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'dapur_id',
        'order_date',
        'created_by',

    ];

    // Relasi ke Dapur
    public function dapur()
    {
        return $this->belongsTo(Dapur::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Relasi ke User pembuat
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke detail item PreOrder
    public function items()
    {
        return $this->hasMany(PreOrderItem::class);
    }

    // Relasi ke ShoppingList
    public function listBelanja()
    {
        return $this->hasMany(ListBelanja::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}