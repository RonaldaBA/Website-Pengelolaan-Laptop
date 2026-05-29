<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'spesifikasi',
        'stok',
        'harga',
        'gambar',
        'kondisi',
    ];

    public function getGambarUrlAttribute()
    {
        if ($this->gambar == 'laptop-placeholder.jpg') {
            return asset('storage/laptops/' . $this->gambar);
        } elseif ($this->gambar !== 'laptop-placeholder.jpg' && $this->gambar !== null) {
            return asset('storage/' . $this->gambar);            
        }
        return asset('img/laptop-placeholder.jpg');

    }
}

