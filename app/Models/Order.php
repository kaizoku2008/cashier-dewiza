<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Mengizinkan kolom-kolom transaksi diisi
    protected $fillable = [
        'customer_name',
        'total_amount',
        'note',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}