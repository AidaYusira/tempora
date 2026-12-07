<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Figure extends Model
{
    use HasFactory;
    
    // Mengizinkan semua kolom diisi
    protected $guarded = [];

    // Fungsi untuk menampilkan gambar
    public function getFotoAttribute()
    {
        // Jika di database ada nama file gambar
        if (!empty($this->image_url)) {
            return asset('images/figures/' . $this->image_url);
        }
        
        // Jika kosong, pakai inisial nama (UI Avatars)
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&background=1b263b&color=fff&size=500&font-size=0.33";
    }
}