<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    // Mengizinkan kolom-kolom ini diisi secara langsung
    protected $fillable = ['category_id', 'name', 'price', 'image'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}