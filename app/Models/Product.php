<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    // Mendaftarkan kolom agar diizinkan diisi data, termasuk image_url yang baru
    protected $fillable = [
        'name', 
        'description', 
        'price',
        'image_url', // ← Selesai ditambahkan!
    ];

    /**
     * Relasi: Satu produk memiliki banyak ulasan
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}