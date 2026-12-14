<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListBelanja extends Model
{
    use HasFactory;

    protected $table = 'list_belanja';

    protected $fillable = [
        'pre_order_id',
        'item_id',
        'plan_quantity',
        'actual_quantity',
        'unit_price',
        'total_price',
        'status',
        'notes',
        'ordered_by',
        'verified_by',
    ];

    // Relasi ke PreOrder
    public function preOrder()
    {
        return $this->belongsTo(PreOrder::class);
    }

    // Relasi ke Item (Bahan Baku)
    public function preOrderItem()
    {
        return $this->belongsTo(PreOrderItem::class);
    }

    // Relasi ke User pemesan (Supplier/Tim Belanja)
    public function orderedBy()
    {
        return $this->belongsTo(User::class, 'ordered_by');
    }

    // Relasi ke User verifikator (Aslap)
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function item()
    {
        return $this->hasOneThrough(
            Item::class,
            PreOrderItem::class,
            'id',             // Foreign key di tabel pre_order_items
            'id',             // Foreign key di tabel items
            'pre_order_item_id', // Local key di tabel list_belanja
            'item_id'         // Local key di tabel pre_order_items
        );
    }
}