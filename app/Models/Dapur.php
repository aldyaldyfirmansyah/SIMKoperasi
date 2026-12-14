<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dapur extends Model
{
    use HasFactory;

    protected $table = 'dapurs';

    protected $fillable = [
        'code',
        'sppg_id',
        'name',
        'location',
    ];

    // Relasi ke PreOrder
    public function preOrder()
    {
        return $this->hasMany(PreOrder::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}